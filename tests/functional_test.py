#!/usr/bin/env python3
"""
Teste funcional completo do OctorLink Tracker (site + painel).

Uso:  python3 tests/functional_test.py http://127.0.0.1:8080 admin@email SenhaDoAdmin
Requer: pip install requests

Atenção: o teste cria, altera e exclui registros. Rode em uma cópia de
testes, nunca no banco de produção.
"""
import urllib.parse
import io, re, sys, struct, zlib, html, json
import requests

BASE = sys.argv[1].rstrip('/') if len(sys.argv) > 1 else 'http://127.0.0.1:8080'
EMAIL = sys.argv[2] if len(sys.argv) > 2 else 'admin@teste.local'
PASSWORD = sys.argv[3] if len(sys.argv) > 3 else 'SenhaForte123'
UA = {'User-Agent': 'Mozilla/5.0 (Windows NT 10.0) Chrome/120 Teste'}

results = []
def check(name, cond, info=''):
    results.append((name, bool(cond)))
    print(('  OK   ' if cond else '  FALHOU ') + name + ('' if cond else f'  -> {info}'))

def new_session():
    s = requests.Session(); s.headers.update(UA); return s

def csrf_of(text):
    m = re.search(r'name="_csrf" value="([a-f0-9]+)"', text)
    return m.group(1) if m else ''

def login(s, email=EMAIL, password=PASSWORD):
    r = s.get(BASE + '/admin/login')
    return s.post(BASE + '/admin/login', data={'_csrf': csrf_of(r.text), 'email': email, 'password': password}, allow_redirects=False)

def token(s, path='/admin'):
    return csrf_of(s.get(BASE + path).text)

def public(path):
    return requests.get(BASE + path, headers=UA, allow_redirects=False)

def png_bytes(w=40, h=30, rgb=(94, 42, 133)):
    raw = b''.join(b'\x00' + bytes(rgb) * w for _ in range(h))
    def chunk(t, d): return struct.pack('>I', len(d)) + t + d + struct.pack('>I', zlib.crc32(t + d) & 0xffffffff)
    return b'\x89PNG\r\n\x1a\n' + chunk(b'IHDR', struct.pack('>IIBBBBB', w, h, 8, 2, 0, 0, 0)) + chunk(b'IDAT', zlib.compress(raw)) + chunk(b'IEND', b'')

def plan_form(t, **kw):
    d = {'_csrf': t, 'id': '', 'name': 'Plano Teste', 'description': 'Descrição de teste', 'vehicle_type': 'todos',
         'image_id': '',
         'benefits[]': ['Benefício A', 'Benefício B'],
         'badge': '', 'status': 'published', 'sort_order': '0', 'whatsapp_message': '',
         'category': 'veiculos', 'icon': '', 'slug': '', 'button_text': '', 'contract_link': '', 'seo_title': '', 'meta_description': '', 'create_redirect': '1'}
    d.update(kw); return d

from html.parser import HTMLParser

class FormFields(HTMLParser):
    """Coleta os campos do formulário como o navegador enviaria."""
    def __init__(self):
        super().__init__(); self.data = {}; self._sel = None; self._ta = None; self._first = {}
    def handle_starttag(self, tag, a):
        a = dict(a); n = a.get('name')
        if tag == 'input' and n:
            if a.get('type') == 'checkbox':
                if 'checked' in a: self.data[n] = a.get('value', '1')
            elif a.get('type') not in ('submit', 'button', 'file'):
                self.data[n] = a.get('value', '')
        elif tag == 'select' and n:
            self._sel = n; self._first[n] = None
        elif tag == 'option' and self._sel:
            if self._first[self._sel] is None: self._first[self._sel] = a.get('value', '')
            if 'selected' in a: self.data[self._sel] = a.get('value', '')
        elif tag == 'textarea' and n:
            self._ta = n; self.data[n] = ''
    def handle_endtag(self, tag):
        if tag == 'select' and self._sel:
            self.data.setdefault(self._sel, self._first[self._sel] or ''); self._sel = None
        if tag == 'textarea': self._ta = None
    def handle_data(self, d):
        if self._ta: self.data[self._ta] += d

def pricing_form(s):
    f = FormFields(); f.feed(s.get(BASE + '/admin/precos').text); return dict(f.data)

def set_prices(s, pid, acao='publicar', cc=None, **fields):
    """Altera valores em Preços e Condições Comerciais e publica (ou salva rascunho)."""
    d = pricing_form(s)
    for k, v in fields.items():
        key = f'plan[{pid}][{k}]'
        if v is None or v is False: d.pop(key, None)
        else: d[key] = '1' if v is True else v
    for k, v in (cc or {}).items():
        key = f'cc[{k}]'
        if v is None or v is False: d.pop(key, None)
        else: d[key] = '1' if v is True else v
    d['acao'] = acao
    return s.post(BASE + '/admin/precos', data=d, allow_redirects=False)

def card(h, name):
    m = re.search(r'<article class="plan-card[^"]*" id="plano-[^"]*">(?:(?!</article>).)*?>' + re.escape(name) + r'</a></h3>.*?</article>', h, re.S)
    return m.group(0) if m else ''

def ld_types(h):
    m = re.search(r'<script type="application/ld\+json">(.*?)</script>', h, re.S)
    return [g['@type'] for g in json.loads(m.group(1))['@graph']] if m else []

def id_from_location(r):
    m = re.search(r'/(\d+)$', r.headers.get('Location', '')); return int(m.group(1)) if m else None

print('\n== 1. Segurança do painel ==')
r = public('/admin/planos'); check('Rota protegida redireciona para login', r.status_code == 302 and '/admin/login' in r.headers.get('Location', ''))
r = requests.post(BASE + '/admin/planos/salvar', data={'name': 'Invasor'}, headers=UA, allow_redirects=False)
check('POST sem login é bloqueado', r.status_code == 302 and '/admin/login' in r.headers.get('Location', ''))
s = new_session()
r = login(s, EMAIL, 'senha-errada')
check('Senha errada não entra', r.status_code == 200 and 'incorretos' in r.text)
s = new_session(); r = login(s)
check('Login correto entra no painel', r.status_code == 302 and r.headers.get('Location', '').endswith('/admin'), r.status_code)
cookie = [c for c in s.cookies if c.name == 'octk_admin']
check('Cookie de sessão é HttpOnly', cookie and cookie[0].has_nonstandard_attr('HttpOnly'))
r = s.post(BASE + '/admin/planos/salvar', data=plan_form('token-falso'), allow_redirects=False)
check('POST com token CSRF inválido é rejeitado (403)', r.status_code == 403 and 'Sessão expirada' in r.text, r.status_code)
r = s.get(BASE + '/admin')
check('Painel envia CSP e X-Frame-Options', 'frame-ancestors' in r.headers.get('Content-Security-Policy', '') and r.headers.get('X-Frame-Options') == 'DENY')
check('Painel não é indexado', 'noindex' in r.headers.get('X-Robots-Tag', ''))

print('\n== 1b. Instalação nova: nenhum valor comercial pré-definido ==')
h0 = public('/').text
names = ['Moto', 'Carro', 'Linha Pesada', 'Bicicleta Elétrica', 'Moto Elétrica', 'Monitoramento de Pessoas', 'Monitoramento Infantil', 'Monitoramento de Pets', 'Monitoramento de Objetos']
check('Todos os planos mostram "Consulte condições" (sem preço cadastrado)', all('Consulte condições' in card(h0, n) for n in names), [n for n in names if 'Consulte condições' not in card(h0, n)])
site_txt = ' '.join(re.sub(r'<script.*?</script>', '', public(u).text, flags=re.S) for u in ['/', '/rastreador-para-carro/', '/rastreador-para-moto/', '/rastreamento-de-frotas/', '/rastreador-veicular-em-eunapolis/', '/como-funciona/', '/planos/rastreador-para-carro/', '/planos/monitoramento-de-pets/', '/blog/rastreador-cliente-fibra-octorlink/'])
check('Nenhum valor em R$ no site sem cadastro no painel', 'R$' not in site_txt, re.findall(r'.{40}R\$.{20}', site_txt)[:3])
check('Sem preço, não há Offer no Schema', 'Offer' not in public('/').text and 'Product' not in ld_types(public('/planos/rastreador-para-carro/').text))
check('Frases que dependem de preço ficam ocultas (sem valor inventado)', 'a partir de /mês' not in site_txt and 'announce-text' not in h0)
bad = re.findall(r'Bloqueio remoto|Cercas? eletr|Telemetria|câmeras|Controle de combustível', site_txt)
check('Nenhum recurso sem confirmação técnica publicado', not bad, bad[:3])
loc0 = public('/whatsapp?origem=plano&plano=2').headers.get('Location', '')
check('WhatsApp do plano abre com mensagem do plano', loc0.startswith('https://wa.me/') and 'plano%20Carro' in loc0, loc0)

print('\n== 1c. Cadastro de preços pelo painel ==')
ed0 = s.get(BASE + '/admin/precos').text
moto_id = int(re.search(r'id="plano-(\d+)"[^>]*data-plan-pricing="rastreador-para-moto"', ed0).group(1))
car_id = int(re.search(r'id="plano-(\d+)"[^>]*data-plan-pricing="rastreador-para-carro"', ed0).group(1))
for pid_ in (moto_id, car_id):
    r = set_prices(s, pid_, price_monthly='60,00', price_fiber_client='50,00', install_fee='100,00', install_fee_fiber='50,00')
check('Cadastrar preço e publicar', r.status_code == 302)
h0 = public('/').text
check('Preço cadastrado aparece no card', 'R$ 60,00' in card(h0, 'Carro') and 'R$ 50,00/mês' in card(h0, 'Carro') and 'Instalação: <strong>R$ 100,00</strong>' in card(h0, 'Carro'))
check('Plano sem preço continua com "Consulte condições"', 'Consulte condições' in card(h0, 'Monitoramento de Pets') and 'R$' not in card(h0, 'Monitoramento de Pets'))
check('Textos e banner passam a usar o valor publicado', 'a partir de R$ 50,00/mês, com instalação de R$ 50,00' in h0 and 'callout-big">R$ 50,00' in h0)
check('Offer no Schema com o valor publicado', '"price":"60.00"' in public('/planos/rastreador-para-carro/').text)

print('\n== 2. Cadastro de planos ==')
t = token(s, '/admin/planos/novo')
r = s.post(BASE + '/admin/planos/salvar', data=plan_form(t, name='Plano Moto Teste', vehicle_type='moto', badge='Mais contratado'), allow_redirects=False)
pid = id_from_location(r)
check('Plano criado', r.status_code == 302 and pid, r.status_code)
check('Plano novo, ainda sem preço, mostra "Consulte condições" (nunca um valor inventado)', 'Consulte condições' in public('/rastreador-para-moto/').text)
set_prices(s, pid, price_monthly='41,30', price_fiber_client='35,00', install_fee='100,00', install_fee_fiber='0', comodato_text='Equipamento em comodato, conforme contrato.')
home = public('/').text
check('Plano novo aparece no site (página inicial)', 'Plano Moto Teste' in home and '41,30' in home and 'Mais contratado' in home)
check('Plano de moto aparece em /rastreador-para-moto/', 'Plano Moto Teste' in public('/rastreador-para-moto/').text)
check('Plano de moto NÃO aparece em /rastreador-para-carro/', 'Plano Moto Teste' not in public('/rastreador-para-carro/').text)
check('Benefícios do plano aparecem', 'Benefício A' in home and 'Benefício B' in home)
r = s.post(BASE + '/admin/planos/salvar', data=plan_form(t, name=''), allow_redirects=False)
check('Validação: nome vazio é recusado', r.status_code == 200 and 'obrigatório' in r.text)
r = set_prices(s, pid, price_monthly='abc')
check('Validação: preço inválido é recusado em Preços e Condições', r.status_code == 422 and 'valor inválido' in r.text and '41,30' in public('/').text)

print('\n== 3. Edição de preços ==')
t = token(s, f'/admin/planos/{pid}')
r = s.post(BASE + '/admin/planos/salvar', data=plan_form(t, id=str(pid), name='Plano Moto Teste', vehicle_type='moto', badge='Melhor custo-benefício'), allow_redirects=False)
set_prices(s, pid, price_monthly='47,30', price_fiber_client='36,70')
home = public('/').text
check('Novo preço aparece no site', '47,30' in home and '36,70' in home and '41,30' not in home)
check('Nova etiqueta aparece no site', 'Melhor custo-benefício' in html.unescape(home))
set_prices(s, pid, price_promo='27,10', promo_label='Oferta', promo_until='2000-01-01')
check('Promoção vencida não aparece', '27,10' not in public('/').text)
set_prices(s, pid, promo_until='2099-12-31')
home = public('/').text
check('Promoção válida aparece com preço antigo riscado', '27,10' in home and '<s>R$ 47,30</s>' in home)
check('Schema.org Offer usa o preço promocional', '"price":"27.10"' in home)

print('\n== 4. Ativação, desativação, ordem e duplicação ==')
t = token(s, '/admin/planos')
s.post(BASE + f'/admin/planos/{pid}/status', data={'_csrf': t}, allow_redirects=False)
check('Plano desativado some do site', 'Plano Moto Teste' not in public('/').text)
s.post(BASE + f'/admin/planos/{pid}/status', data={'_csrf': t}, allow_redirects=False)
check('Plano reativado volta ao site', 'Plano Moto Teste' in public('/').text)
r = s.post(BASE + '/admin/planos/ordenar', data={'_csrf': t, 'ids[]': [str(pid), '1', '2']}, headers={'X-Requested-With': 'XMLHttpRequest'})
home = public('/').text
check('Nova ordem é aplicada no site', r.json().get('ok') and home.find('Plano Moto Teste') < home.find('>Carro</a></h3>'))
r = s.post(BASE + f'/admin/planos/{pid}/duplicar', data={'_csrf': t}, allow_redirects=False)
dup = id_from_location(r)
check('Duplicar cria cópia como rascunho (não aparece no site)', dup and 'Plano Moto Teste (cópia)' not in public('/').text)

print('\n== 5. Exclusão de planos ==')
s.post(BASE + f'/admin/planos/{pid}/excluir', data={'_csrf': t}, allow_redirects=False)
s.post(BASE + f'/admin/planos/{dup}/excluir', data={'_csrf': t}, allow_redirects=False)
check('Plano excluído some do site', 'Plano Moto Teste' not in public('/').text)
check('Plano excluído some do painel', 'Plano Moto Teste' not in s.get(BASE + '/admin/planos').text)

print('\n== 6. Páginas e SEO ==')
def page_form(t, **kw):
    d = {'_csrf': t, 'id': '', 'title': 'Rastreador em Porto Seguro', 'slug': 'rastreador-veicular/porto-seguro', 'h1': 'Rastreador veicular em Porto Seguro',
         'intro': 'Introdução da página de teste.', 'body': '<h2>Seção</h2><p>Texto <strong>forte</strong></p><script>alert(1)</script><img src=x onerror="alert(2)">',
         'hero_image_id': '', 'template': 'landing', 'plan_filter': 'todos', 'show_plans': '1', 'show_faq': '1', 'status': 'published',
         'menu_label': '', 'menu_order': '9', 'seo_title': 'Rastreador Veicular em Porto Seguro | Teste', 'meta_description': 'Descrição SEO de teste para Porto Seguro.',
         'canonical_url': '', 'robots_index': '1', 'robots_follow': '1', 'create_redirect': '1', 'focus_keyword': 'rastreador veicular em porto seguro', 'in_sitemap': '1', 'schema_type': 'Service', 'og_title': 'OG Porto Seguro', 'og_description': 'OG desc', 'og_image_id': ''}
    d.update(kw); return d
t = token(s, '/admin/paginas/novo')
r = s.post(BASE + '/admin/paginas/salvar', data=page_form(t), allow_redirects=False)
pg = id_from_location(r)
r = public('/rastreador-veicular/porto-seguro/'); body = r.text
check('Página SEO criada e publicada', r.status_code == 200 and pg)
check('SEO Title aplicado', '<title>Rastreador Veicular em Porto Seguro | Teste</title>' in body)
check('Meta description aplicada', 'content="Descrição SEO de teste para Porto Seguro."' in body)
check('Canonical automático', 'rel="canonical" href="' + BASE + '/rastreador-veicular/porto-seguro/"' in body)
check('H1 aplicado', '<h1 class="hero-title">Rastreador veicular em Porto <span class="hl">Seguro</span></h1>' in body)
check('Open Graph aplicado', 'property="og:title" content="OG Porto Seguro"' in body)
check('Script e onerror removidos do conteúdo', '<script>alert(1)' not in body and 'onerror' not in body and '<strong>forte</strong>' in body)
check('Breadcrumb aponta para a página-mãe', 'Rastreador veicular</a>' in body)
check('Página entra no sitemap.xml', '/rastreador-veicular/porto-seguro/' in public('/sitemap.xml').text)
t = token(s, f'/admin/paginas/{pg}')
s.post(BASE + '/admin/paginas/salvar', data=page_form(t, id=str(pg), robots_index=None), allow_redirects=False)
check('Indexação desligada gera noindex', 'content="noindex, follow"' in public('/rastreador-veicular/porto-seguro/').text)
check('Página sem indexação sai do sitemap', '/porto-seguro/' not in public('/sitemap.xml').text)
s.post(BASE + '/admin/paginas/salvar', data=page_form(t, id=str(pg), slug='rastreador-veicular/porto-seguro-ba'), allow_redirects=False)
r = public('/rastreador-veicular/porto-seguro/')
check('Mudar a URL cria redirecionamento 301 automático', r.status_code == 301 and r.headers['Location'].endswith('/rastreador-veicular/porto-seguro-ba/'))
r = s.post(BASE + '/admin/paginas/salvar', data=page_form(t, slug='admin/x', title='Teste reservado'), allow_redirects=False)
check('URL reservada (admin) é recusada', r.status_code == 200 and 'reservado' in r.text)
s.post(BASE + f'/admin/paginas/{pg}/status', data={'_csrf': t}, allow_redirects=False)
check('Página despublicada retorna 404', public('/rastreador-veicular/porto-seguro-ba/').status_code == 404)
s.post(BASE + f'/admin/paginas/{pg}/excluir', data={'_csrf': t}, allow_redirects=False)

print('\n== 7. Redirecionamentos 301 ==')
t = token(s, '/admin/redirecionamentos/novo')
r = s.post(BASE + '/admin/redirecionamentos/salvar', data={'_csrf': t, 'id': '', 'from_path': '/rastreador-antigo', 'to_url': '/como-funciona/', 'status_code': '301', 'active': '1'}, allow_redirects=False)
rid = id_from_location(r)
r = public('/rastreador-antigo/')
check('Redirecionamento 301 funciona', r.status_code == 301 and r.headers['Location'] == '/como-funciona/', (r.status_code, r.headers.get('Location')))
s.post(BASE + f'/admin/redirecionamentos/{rid}/excluir', data={'_csrf': t}, allow_redirects=False)

print('\n== 8. Banners e imagens ==')
t = token(s, '/admin/banners/novo')
files = {'image_id_file': ('banner-teste.png', png_bytes(), 'image/png')}
r = s.post(BASE + '/admin/banners/salvar', data={'_csrf': t, 'id': '', 'title': 'Banner de teste {preco_fibra}', 'subtitle': 'Sub', 'button_text': 'Ver', 'button_link': '', 'image_id': '', 'image_id_alt': 'Banner de teste', 'page_id': '', 'active': '1', 'sort_order': '0'}, files=files, allow_redirects=False)
bid = id_from_location(r)
home = public('/').text
check('Banner novo aparece no site com preço dinâmico', 'Banner de teste R$ 50,00' in home)
m = re.search(r'src="(/uploads/[^"]+\.webp)" alt="Banner de teste"', home)
check('Imagem enviada foi convertida para WebP e exibida com alt', bool(m))
if m: check('Arquivo da imagem é servido', public(m.group(1)).status_code == 200)
t = token(s, f'/admin/banners/{bid}')
r = s.post(BASE + '/admin/banners/salvar', data={'_csrf': t, 'id': str(bid), 'title': 'Banner editado', 'subtitle': '', 'button_text': 'Ver', 'button_link': '/como-funciona/', 'image_id': '', 'page_id': '', 'active': '1', 'sort_order': '0'}, allow_redirects=False)
home = public('/').text
check('Edição do banner aparece no site', 'Banner editado' in home and 'href="/como-funciona/">Ver' in home)
s.post(BASE + f'/admin/banners/{bid}/status', data={'_csrf': t}, allow_redirects=False)
check('Banner desativado some do site', 'Banner editado' not in public('/').text)
s.post(BASE + f'/admin/banners/{bid}/excluir', data={'_csrf': t}, allow_redirects=False)
t = token(s, '/admin/imagens')
r = s.post(BASE + '/admin/imagens/enviar', data={'_csrf': t, 'alt_text': 'x'}, files={'files[]': ('teste.png', b'<' + b'?php echo "arquivo de teste"; ?' + b'>', 'image/png')}, allow_redirects=True)
check('Upload de arquivo PHP disfarçado de PNG é recusado', 'Formato não permitido' in r.text or 'não é uma imagem' in r.text)
r = s.post(BASE + '/admin/imagens/enviar', data={'_csrf': t, 'alt_text': 'x'}, files={'files[]': ('logo.svg', b'<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"></svg>', 'image/svg+xml')}, allow_redirects=True)
check('SVG com script é recusado', 'código não permitido' in r.text)

print('\n== 9. WhatsApp ==')
t = token(s, '/admin/whatsapp')
r = s.post(BASE + '/admin/whatsapp', data={'_csrf': t, 'whatsapp_number': '(73) 99999-0000', 'whatsapp_msg_default': 'Mensagem geral teste', 'whatsapp_msg_carro': 'Msg carro teste', 'whatsapp_msg_moto': 'Msg moto teste', 'whatsapp_msg_frota': 'Msg frota teste', 'whatsapp_msg_plan': 'Quero o plano {plano} por {preco}', 'whatsapp_float_label': 'Fale conosco'}, allow_redirects=False)
check('Configuração do WhatsApp salva', r.status_code == 302)
before = s.get(BASE + '/admin/cliques').text.count('<tr>')
r = public('/whatsapp?origem=flutuante&pagina=/')
check('Link geral usa novo número e mensagem', r.status_code == 302 and r.headers['Location'] == 'https://wa.me/5573999990000?text=Mensagem%20geral%20teste', r.headers.get('Location'))
r = public('/whatsapp?origem=veiculos&veiculo=moto&pagina=/')
check('Mensagem específica para motos', r.headers['Location'].endswith('text=Msg%20moto%20teste'))
r = public('/whatsapp?origem=veiculos&veiculo=carro&pagina=/')
check('Mensagem específica para carros', r.headers['Location'].endswith('text=Msg%20carro%20teste'))
r = public('/whatsapp?origem=plano&plano=2&pagina=/')
check('Mensagem específica do plano com nome e preço', 'Quero%20o%20plano%20Carro%20por%20R%24%2060%2C00' in r.headers['Location'], r.headers.get('Location'))
check('Botão flutuante usa novo texto', 'Fale conosco' in public('/').text)
requests.get(BASE + '/whatsapp?origem=x', headers={'User-Agent': 'Googlebot/2.1'}, allow_redirects=False)
page = s.get(BASE + '/admin/cliques').text
check('Cliques registrados no relatório (robôs ignorados)', page.count('<tr>') >= before + 4 and '>Carro<' in page)
csv = s.get(BASE + '/admin/cliques?exportar=csv')
check('Exportação CSV dos cliques', csv.headers.get('Content-Type', '').startswith('text/csv') and 'Página' in csv.text)
s.post(BASE + '/admin/whatsapp', data={'_csrf': t, 'whatsapp_number': '5573982264379', 'whatsapp_msg_default': 'Olá! Vim pelo site do OctorLink Tracker e quero saber mais sobre o rastreador veicular.', 'whatsapp_msg_carro': 'Olá! Quero contratar o rastreador OctorLink Tracker para o meu carro.', 'whatsapp_msg_moto': 'Olá! Quero contratar o rastreador OctorLink Tracker para a minha moto.', 'whatsapp_msg_frota': 'Olá! Quero uma proposta do OctorLink Tracker para a minha frota.', 'whatsapp_msg_plan': 'Olá! Tenho interesse no plano {plano} do OctorLink Tracker.', 'whatsapp_float_label': 'Fale no WhatsApp'})

print('\n== 10. Textos, FAQ e depoimentos ==')
tx = s.get(BASE + '/admin/textos').text
bidx = re.search(r'name="(b\d+)"[^>]*>[^<]*?', tx[tx.find('Início do texto em negrito'):]).group(1)
t = csrf_of(tx)
s.post(BASE + '/admin/textos', data={'_csrf': t, bidx: 'Título editado pelo painel'}, allow_redirects=False)
check('Texto editado aparece no site', 'Título editado pelo painel' in public('/').text)
s.post(BASE + '/admin/textos', data={'_csrf': t, bidx: 'Saiba onde seu veículo está, direto do celular'}, allow_redirects=False)
t = token(s, '/admin/perguntas/novo')
r = s.post(BASE + '/admin/perguntas/salvar', data={'_csrf': t, 'id': '', 'question': 'Pergunta de teste?', 'answer': 'Resposta de teste.', 'page_id': '', 'active': '1', 'sort_order': '99'}, allow_redirects=False)
fid = id_from_location(r)
home = public('/').text
check('Pergunta nova aparece no site e no Schema FAQPage', 'Pergunta de teste?' in home and '"FAQPage"' in home)
s.post(BASE + f'/admin/perguntas/{fid}/excluir', data={'_csrf': t}, allow_redirects=False)
check('Pergunta excluída some do site', 'Pergunta de teste?' not in public('/').text)
check('Sem depoimentos, a seção fica oculta', 'id="depoimentos"' not in public('/').text)
t = token(s, '/admin/depoimentos/novo')
r = s.post(BASE + '/admin/depoimentos/salvar', data={'_csrf': t, 'id': '', 'name': 'Cliente <b>X</b>', 'city': 'Eunápolis', 'text': 'Ótimo<script>x</script>', 'rating': '5', 'active': '1'}, allow_redirects=False)
check('Depoimento sem autorização não pode ser publicado', r.status_code == 200 and 'autorizou' in r.text)
r = s.post(BASE + '/admin/depoimentos/salvar', data={'_csrf': t, 'id': '', 'name': 'Cliente <b>X</b>', 'city': 'Eunápolis', 'text': 'Ótimo<script>x</script>', 'rating': '5', 'authorized': '1', 'active': '1'}, allow_redirects=False)
did = id_from_location(r); home = public('/').text
check('Depoimento autorizado aparece, com HTML escapado', 'id="depoimentos"' in home and '&lt;script&gt;' in home and '<script>x' not in home)
s.post(BASE + f'/admin/depoimentos/{did}/excluir', data={'_csrf': t}, allow_redirects=False)

print('\n== 11. Permissões e sessão ==')
t = token(s, '/admin/usuarios/novo')
r = s.post(BASE + '/admin/usuarios/salvar', data={'_csrf': t, 'id': '', 'name': 'Editor', 'email': 'editor@teste.local', 'role': 'editor', 'password': 'fraca', 'active': '1'}, allow_redirects=False)
check('Senha fraca é recusada', r.status_code == 200 and '10 caracteres' in r.text)
r = s.post(BASE + '/admin/usuarios/salvar', data={'_csrf': t, 'id': '', 'name': 'Editor', 'email': 'editor@teste.local', 'role': 'editor', 'password': 'EditorSenha123', 'active': '1'}, allow_redirects=False)
uid = id_from_location(r)
e = new_session(); login(e, 'editor@teste.local', 'EditorSenha123')
check('Editor acessa planos', e.get(BASE + '/admin/planos').status_code == 200)
check('Editor NÃO acessa usuários (403)', e.get(BASE + '/admin/usuarios').status_code == 403)
check('Editor NÃO acessa configurações (403)', e.get(BASE + '/admin/configuracoes').status_code == 403)
s.post(BASE + f'/admin/usuarios/{uid}/status', data={'_csrf': t}, allow_redirects=False)
r = e.get(BASE + '/admin/planos', allow_redirects=False)
check('Usuário bloqueado perde o acesso na hora', r.status_code == 302)
s.post(BASE + f'/admin/usuarios/{uid}/excluir', data={'_csrf': t}, allow_redirects=False)
t = token(s)
s.post(BASE + '/admin/logout', data={'_csrf': t}, allow_redirects=False)
r = s.get(BASE + '/admin', allow_redirects=False)
check('Logout encerra a sessão', r.status_code == 302 and '/admin/login' in r.headers['Location'])
b = new_session()
for i in range(5): login(b, 'brute@teste.local', 'errada' + str(i))
r = login(b, 'brute@teste.local', 'qualquer')
check('Bloqueio após 5 tentativas erradas', 'Muitas tentativas' in r.text)

print('\n== 12. SEO técnico ==')
robots = public('/robots.txt').text
check('robots.txt bloqueia /admin/ e aponta sitemap', 'Disallow: /admin/' in robots and 'Sitemap:' in robots)
sm = public('/sitemap.xml').text
check('sitemap.xml lista as páginas obrigatórias', all(p in sm for p in ['/rastreador-veicular/', '/rastreador-veicular-em-eunapolis/', '/rastreador-para-carro/', '/rastreador-para-moto/', '/rastreamento-de-frotas/', '/como-funciona/']))
check('Política de privacidade fora do sitemap', 'politica-de-privacidade' not in sm)
h = public('/rastreador-veicular-em-eunapolis/').text
ld = json.loads(re.search(r'<script type="application/ld\+json">(.*?)</script>', h, re.S).group(1))
types = [g['@type'] for g in ld['@graph']]
check('Schema.org: Organization (sem endereço cadastrado), Service, FAQPage e Breadcrumb', all(x in types for x in ['Organization', 'Service', 'FAQPage', 'BreadcrumbList']) and 'LocalBusiness' not in types, types)
titles = set()
for p in ['/', '/rastreador-veicular/', '/rastreador-veicular-em-eunapolis/', '/rastreador-para-carro/', '/rastreador-para-moto/', '/rastreamento-de-frotas/', '/como-funciona/']:
    titles.add(re.search(r'<title>(.*?)</title>', public(p).text).group(1))
check('Cada página tem SEO Title próprio', len(titles) == 7)
check('URL sem barra final redireciona (301)', public('/como-funciona').status_code == 301)
check('Página inexistente retorna 404 com noindex', public('/nao-existe/').status_code == 404 and 'noindex' in public('/nao-existe/').text)

# ======================================================================
# Segunda etapa
# ======================================================================
s = new_session(); login(s)

print('\n== 13. Página de cada plano ==')
t = token(s, '/admin/planos/novo')
r = s.post(BASE + '/admin/planos/salvar', data=plan_form(t, name='Plano Página Teste', vehicle_type='carro', button_text='Assinar agora', contract_link='https://octorlink.com/assinar', seo_title='Plano Página Teste | SEO', meta_description='Descrição do plano de teste.'), allow_redirects=False)
pp = id_from_location(r)
set_prices(s, pp, price_monthly='55,00', install_fee='100,00')
r = public('/planos/plano-pagina-teste/'); h = r.text
check('Plano ganha página própria em /planos/slug/', r.status_code == 200 and pp)
check('Página do plano: SEO Title e meta description do cadastro', '<title>Plano Página Teste | SEO</title>' in h and 'content="Descrição do plano de teste."' in h)
check('Página do plano: H1 único e Schema Product com Offer', h.count('<h1') == 1 and 'Product' in ld_types(h) and '"price":"55.00"' in h, ld_types(h))
check('Botão do plano usa texto e link de contratação próprios', 'href="https://octorlink.com/assinar"' in h and 'Assinar agora' in h)
home = public('/').text
check('Card do plano na home leva para a página do plano', 'href="/planos/plano-pagina-teste/">Plano Página Teste</a>' in home)
check('Página do plano entra no sitemap', '/planos/plano-pagina-teste/' in public('/sitemap.xml').text)
t = token(s, f'/admin/planos/{pp}')
s.post(BASE + '/admin/planos/salvar', data=plan_form(t, id=str(pp), name='Plano Página Teste', slug='plano-pagina-nova', vehicle_type='carro'), allow_redirects=False)
set_prices(s, pp, price_monthly='', price_fiber_client='', install_fee='')
r = public('/planos/plano-pagina-teste/')
check('Mudar a URL do plano cria 301', r.status_code == 301 and r.headers['Location'].endswith('/planos/plano-pagina-nova/'), (r.status_code, r.headers.get('Location')))
h = public('/planos/plano-pagina-nova/').text
check('Plano sem preço mostra "Consulte condições" e não publica Product sem oferta', 'Consulte condições' in h and 'Product' not in ld_types(h))
check('Sem link próprio, o botão do plano abre o WhatsApp', f'/whatsapp?origem=plano&amp;plano={pp}' in h)
s.post(BASE + f'/admin/planos/{pp}/status', data={'_csrf': t}, allow_redirects=False)
check('Plano desativado: página do plano retorna 404', public('/planos/plano-pagina-nova/').status_code == 404)
r = s.get(BASE + f'/admin/planos/{pp}/visualizar')
check('Pré-visualização do plano inativo (logado) com noindex', r.status_code == 200 and 'Pré-visualização' in r.text and 'noindex' in r.text)
check('Pré-visualização exige login', public(f'/admin/planos/{pp}/visualizar').status_code == 302)
s.post(BASE + f'/admin/planos/{pp}/excluir', data={'_csrf': t}, allow_redirects=False)

print('\n== 14. Blog ==')
def post_form(t, **kw):
    d = {'_csrf': t, 'id': '', 'title': 'Como funciona o rastreador GPS', 'slug': '', 'category': 'Tecnologia GPS',
         'excerpt': 'Entenda como o rastreador GPS mostra a localização do veículo.', 'body': '<h2>O que é</h2><p>Texto do artigo.</p><script>x()</script>',
         'cover_id': '', 'author_name': 'Equipe OctorLink', 'status': 'draft', 'published_at': '', 'seo_preview': '', 'focus_keyword': 'rastreador gps',
         'seo_title': '', 'meta_description': '', 'canonical_url': '', 'robots_index': '1', 'robots_follow': '1', 'create_redirect': '1',
         'og_title': '', 'og_description': '', 'og_image_id': ''}
    d.update(kw); return d
h = public('/blog/').text
check('Artigos iniciais publicados aparecem no blog e no menu', h.count('class="post-card"') >= 6 and 'href="/blog/"' in public('/').text)
h = public('/blog/como-funciona-rastreador-veicular-gps/').text
check('Artigo inicial: H1, SEO Title, BlogPosting e links internos', h.count('<h1') == 1 and '<title>Como funciona um rastreador veicular com GPS | OctorLink Tracker</title>' in h and 'BlogPosting' in ld_types(h) and 'href="/como-funciona/"' in h)
t = token(s, '/admin/blog/novo')
r = s.post(BASE + '/admin/blog/salvar', data=post_form(t), allow_redirects=False)
bid = id_from_location(r)
check('Artigo criado como rascunho', r.status_code == 302 and bid)
check('Rascunho não aparece no site (404)', public('/blog/como-funciona-o-rastreador-gps/').status_code == 404)
r = s.get(BASE + f'/admin/blog/{bid}/visualizar')
check('Pré-visualização do rascunho funciona', r.status_code == 200 and 'Como funciona o rastreador GPS' in r.text and 'noindex' in r.text)
s.post(BASE + '/admin/blog/salvar', data=post_form(t, id=str(bid), status='published'), allow_redirects=False)
r = public('/blog/como-funciona-o-rastreador-gps/'); h = r.text
check('Artigo publicado aparece com H1, BlogPosting e breadcrumb', r.status_code == 200 and '<h1 class="hero-title">Como funciona o rastreador GPS</h1>' in h and 'BlogPosting' in ld_types(h) and 'BreadcrumbList' in ld_types(h), ld_types(h))
check('Conteúdo do artigo é higienizado', '<script>x()' not in h and '<h2>O que é</h2>' in h)
check('Artigo aparece na lista do blog e no menu', 'Como funciona o rastreador GPS' in public('/blog/').text and 'href="/blog/"' in public('/').text)
sm = public('/sitemap.xml').text
check('Blog e artigo entram no sitemap', '/blog/como-funciona-o-rastreador-gps/' in sm and '/blog/</loc>' in sm)
s.post(BASE + '/admin/blog/salvar', data=post_form(t, id=str(bid), status='published', slug='rastreador-gps', robots_follow=None, seo_title='Rastreador GPS: como funciona'), allow_redirects=False)
r = public('/blog/como-funciona-o-rastreador-gps/')
check('Mudar a URL do artigo cria 301', r.status_code == 301 and r.headers['Location'].endswith('/blog/rastreador-gps/'))
h = public('/blog/rastreador-gps/').text
check('SEO Title e nofollow do artigo aplicados', '<title>Rastreador GPS: como funciona</title>' in h and 'content="index, nofollow' in h)
s.post(BASE + f'/admin/blog/{bid}/excluir', data={'_csrf': t}, allow_redirects=False)
check('Artigo excluído some do site', public('/blog/rastreador-gps/').status_code == 404)

print('\n== 15. Formulário de contato ==')
check('Formulário fica fora do site por padrão', 'action="/contato/enviar"' not in public('/').text)
t = token(s, '/admin/contato')
s.post(BASE + '/admin/contato', data={'_csrf': t, 'company_name': 'OctorLink', 'lead_form_enabled': '1', 'contact_city': 'Eunápolis', 'contact_state': 'BA'}, allow_redirects=False)
import time
def lead(**kw):
    d = {'nome': 'Cliente Teste', 'telefone': '(73) 98888-7777', 'email': '', 'interesse': 'moto', 'mensagem': 'Quero saber mais',
         'consentimento': '1', 't': str(int(time.time()) - 10), 'pagina': '/rastreador-para-moto/', 'website': ''}
    d.update(kw); return requests.post(BASE + '/contato/enviar', data=d, headers=UA, allow_redirects=False)
check('Formulário aparece nas páginas', 'action="/contato/enviar"' in public('/rastreador-para-moto/').text)
r = lead()
check('Envio válido volta para a página com confirmação', r.status_code == 303 and r.headers['Location'].endswith('/rastreador-para-moto/?contato=enviado#contato'))
check('Confirmação aparece na página', 'Recebemos o seu contato' in public('/rastreador-para-moto/?contato=enviado').text)
r = lead(nome='Sem consentimento', consentimento=None)
check('Sem autorização de contato é recusado', 'contato=invalido' in r.headers['Location'])
r = lead(nome='Robô', website='http://spam')
r2 = lead(nome='Rápido demais', t=str(int(time.time())))
leads = s.get(BASE + '/admin/contatos').text
check('Contato salvo aparece no painel; spam e envio-relâmpago descartados', 'Cliente Teste' in leads and 'Robô' not in leads and 'Rápido demais' not in leads and 'Sem consentimento' not in leads)
csv = s.get(BASE + '/admin/contatos?exportar=csv')
check('Exportação CSV dos contatos', csv.headers.get('Content-Type', '').startswith('text/csv') and 'Cliente Teste' in csv.text)
lid = int(re.search(r'/admin/contatos/(\d+)/status', leads).group(1))
t = csrf_of(leads)
s.post(BASE + f'/admin/contatos/{lid}/status', data={'_csrf': t}, allow_redirects=False)
check('Marcar contato como atendido', 'Cliente Teste' in s.get(BASE + '/admin/contatos?status=atendido').text)
for i in range(6): lead(nome=f'Limite {i}')
check('Limite de envios por hora (anti-spam)', 'contato=limite' in lead(nome='Limite final').headers['Location'])
for m in set(re.findall(r'/admin/contatos/(\d+)/excluir', s.get(BASE + '/admin/contatos').text)):
    s.post(BASE + f'/admin/contatos/{m}/excluir', data={'_csrf': t}, allow_redirects=False)
check('Contatos excluídos', 'Cliente Teste' not in s.get(BASE + '/admin/contatos').text)

print('\n== 16. WhatsApp e links / empresa ==')
wa = s.get(BASE + '/admin/whatsapp').text; t = csrf_of(wa)
def val(name):
    m = re.search(r'name="' + name + r'"[^>]*value="([^"]*)"', wa) or re.search(r'name="' + name + r'"[^>]*>([^<]*)</textarea>', wa)
    return html.unescape(m.group(1)) if m else ''
base_wa = {k: val(k) for k in ['whatsapp_number', 'whatsapp_float_label', 'whatsapp_msg_default', 'whatsapp_msg_carro', 'whatsapp_msg_moto', 'whatsapp_msg_frota', 'whatsapp_msg_plan', 'contact_phone', 'contact_email', 'instagram_url', 'facebook_url', 'octorlink_site_url', 'quote_link', 'whatsapp_number_secondary', 'whatsapp_secondary_label']}
r = s.post(BASE + '/admin/whatsapp', data=dict(base_wa, _csrf=t, quote_link='javascript:alert(1)'), allow_redirects=False)
check('Link inseguro no botão de orçamento é recusado', r.status_code == 200 and 'começando com /' in r.text)
s.post(BASE + '/admin/whatsapp', data=dict(base_wa, _csrf=t, whatsapp_number_secondary='73 3281-0000', whatsapp_secondary_label='suporte', quote_link='/rastreamento-de-frotas/', contact_phone='(73) 98226-4379'), allow_redirects=False)
home = public('/').text
check('Botão "Orçamento" usa o link configurado', 'class="btn btn-primary btn-sm" href="/rastreamento-de-frotas/"' in home)
check('WhatsApp secundário aparece no rodapé', 'WhatsApp (suporte)' in home)
r = public('/whatsapp?origem=rodape-secundario&numero=2&pagina=/')
check('Link do WhatsApp secundário usa o segundo número', r.headers['Location'].startswith('https://wa.me/557332810000'), r.headers.get('Location'))
check('Telefone vira link de ligação (tel:)', 'href="tel:+5573982264379"' in home)
s.post(BASE + '/admin/whatsapp', data=dict(base_wa, _csrf=t), allow_redirects=False)
ct = s.get(BASE + '/admin/contato').text; t = csrf_of(ct)
s.post(BASE + '/admin/contato', data={'_csrf': t, 'company_name': 'OctorLink', 'nav_extra_links': 'Internet fibra | https://octorlink.com\nRuim | javascript:alert(1)', 'lead_form_enabled': '1', 'contact_city': 'Eunápolis', 'contact_state': 'BA'}, allow_redirects=False)
home = public('/').text
check('Link extra do menu aparece (e link inseguro é ignorado)', 'href="https://octorlink.com" target="_blank" rel="noopener">Internet fibra</a>' in home and 'javascript:alert' not in home)
s.post(BASE + '/admin/contato', data={'_csrf': t, 'company_name': 'OctorLink', 'nav_extra_links': '', 'contact_address': 'Rua Teste, 100', 'contact_city': 'Eunápolis', 'contact_state': 'BA'}, allow_redirects=False)
h = public('/').text
check('Com endereço cadastrado, Schema vira LocalBusiness; formulário pode ser desligado', 'LocalBusiness' in ld_types(h) and 'action="/contato/enviar"' not in h)
s.post(BASE + '/admin/contato', data={'_csrf': t, 'company_name': 'OctorLink', 'contact_city': 'Eunápolis', 'contact_state': 'BA'}, allow_redirects=False)

print('\n== 17. Backup, restauração e atualização ==')
bk = s.get(BASE + '/admin/backup').text; t = csrf_of(bk)
check('Banco sem atualização pendente', 'Banco atualizado' in bk)
r = s.post(BASE + '/admin/backup/baixar', data={'_csrf': t})
import zipfile
z = zipfile.ZipFile(io.BytesIO(r.content)) if r.headers.get('Content-Type') == 'application/zip' else None
check('Backup .zip contém database.sql e imagens', z is not None and 'database.sql' in z.namelist() and any(n.startswith('uploads/') for n in z.namelist()))
backup_bytes = r.content
# Altera algo depois do backup, para conferir que a restauração volta ao estado salvo
t2 = token(s, '/admin/perguntas/novo')
s.post(BASE + '/admin/perguntas/salvar', data={'_csrf': t2, 'id': '', 'question': 'Pergunta depois do backup?', 'answer': 'x', 'page_id': '', 'active': '1', 'sort_order': '99'}, allow_redirects=False)
r = s.post(BASE + '/admin/backup/restaurar', data={'_csrf': t, 'password': 'errada', 'confirmar': '1'}, files={'arquivo': ('b.zip', backup_bytes, 'application/zip')}, allow_redirects=True)
check('Restauração com senha errada é recusada', 'Senha incorreta' in r.text and 'Pergunta depois do backup?' in public('/').text)
r = s.post(BASE + '/admin/backup/restaurar', data={'_csrf': t, 'password': 'qualquer', 'confirmar': '1'}, files={'arquivo': ('x.zip', b'nao e zip', 'application/zip')}, allow_redirects=True)
r = s.post(BASE + '/admin/backup/restaurar', data={'_csrf': csrf_of(r.text) or t, 'password': PASSWORD, 'confirmar': '1'}, files={'arquivo': ('b.zip', backup_bytes, 'application/zip')}, allow_redirects=True)
check('Restauração com senha correta volta ao estado do backup', 'Backup restaurado' in r.text and 'Pergunta depois do backup?' not in public('/').text, re.findall(r'alert-\w+"[^>]*>([^<]+)', r.text))
check('Backup de segurança automático salvo antes de restaurar', 'antes-da-restauracao' in s.get(BASE + '/admin/backup').text)
check('Backup exige login', requests.post(BASE + '/admin/backup/baixar', headers=UA, allow_redirects=False).status_code == 302)

print('\n== 18. Preços e Condições Comerciais ==')
ed = s.get(BASE + '/admin/precos').text
check('Seção "Preços e Condições Comerciais" no menu do painel', 'href="/admin/precos"' in ed and 'Preços e Condições Comerciais' in ed)
m = re.search(r'id="plano-(\d+)"[^>]*data-plan-pricing="rastreador-para-carro"', ed)
car = int(m.group(1)) if m else 0
check('Editor lista os planos com seus valores', car > 0 and 'Condições comerciais gerais' in ed)
check('Formulário de Planos não tem mais campos de preço (fonte única)', 'name="price_monthly"' not in s.get(BASE + f'/admin/planos/{car}').text)
before = public('/').text
r = set_prices(s, car, acao='salvar', price_monthly='54,90')
check('Salvar rascunho não muda o site', r.status_code == 302 and 'R$ 54,90' not in public('/').text and 'R$ 60,00' in public('/').text)
check('Painel avisa que há rascunho não publicado', 'Rascunho não publicado' in s.get(BASE + '/admin/precos').text)
pv = s.get(BASE + '/admin/precos/previa')
check('Prévia mostra o rascunho (logado, noindex)', pv.status_code == 200 and 'R$ 54,90' in pv.text and 'noindex' in pv.text and 'Prévia de preços' in pv.text)
check('Prévia exige login', public('/admin/precos/previa').status_code == 302)
pvp = s.get(BASE + '/admin/precos/previa?pagina=planos/rastreador-para-carro')
check('Prévia da página do plano', 'R$ 54,90' in pvp.text and '"price":"54.90"' in pvp.text)
r = set_prices(s, car, acao='publicar', price_monthly='54,90')
home = public('/').text
check('Publicar atualiza o card do plano no site', 'R$ 54,90' in card(home, 'Carro') and 'R$ 60,00' not in card(home, 'Carro'))
check('Publicar atualiza os dados estruturados (Offer)', '"price":"54.90"' in public('/planos/rastreador-para-carro/').text)
wt = token(s, '/admin/whatsapp')
s.post(BASE + '/admin/whatsapp', data=dict(base_wa, whatsapp_msg_plan='Quero o plano {plano} de {preco}', _csrf=wt), allow_redirects=False)
loc = public('/whatsapp?origem=plano&plano=%d' % car).headers.get('Location', '')
check('Mensagem do WhatsApp do plano usa o preço publicado', 'R%24%2054%2C90' in loc or 'R%24+54%2C90' in loc, loc)
hist = s.get(BASE + '/admin/precos/historico').text
check('Histórico registra quem publicou e o que mudou', 'Admin Teste' in hist and 'R$ 60,00 → R$ 54,90' in html.unescape(hist))
check('Histórico guarda a versão inicial', 'Versão inicial' in hist)
ids = [int(x) for x in re.findall(r'/admin/precos/historico/(\d+)/restaurar', hist)]
r = s.post(BASE + f'/admin/precos/historico/{max(ids)}/restaurar', data={'_csrf': csrf_of(hist)}, allow_redirects=True)
check('Restaurar carrega a versão anterior como rascunho (site ainda não muda)', 'carregados como rascunho' in r.text and 'R$ 54,90' in public('/').text)
set_prices(s, car, acao='publicar')
check('Publicar a versão restaurada volta o valor anterior', 'R$ 60,00' in card(public('/').text, 'Carro') and 'R$ 54,90' not in public('/').text)

# Fiber discount, installation and tokens
set_prices(s, car, install_fee_fiber='30,00')
set_prices(s, car, install_fee_fiber='50,00')
r = set_prices(s, car, pricing_published=False)
home = public('/').text
check('Despublicar condições do plano: card mostra "Consulte condições"', 'R$' not in card(home, 'Carro') and 'Consulte condições' in card(home, 'Carro'))
check('Despublicado: página do plano sem Offer', 'Product' not in ld_types(public('/planos/rastreador-para-carro/').text))
set_prices(s, car, cc={'cc_missing_mode': 'ocultar'})
check('Regra "ocultar": plano sem preço some das listas', '>Carro</a></h3>' not in public('/').text)
set_prices(s, car, pricing_published=True, cc={'cc_missing_mode': 'consulte'})
check('Republicar volta o plano com o preço', '>Carro</a></h3>' in public('/').text and 'R$ 60,00' in public('/').text)
set_prices(s, car, price_on_request=True)
hc = card(public('/rastreador-para-carro/').text, 'Carro')
check('"Sob consulta" mostra o texto configurado', 'Consulte condições' in hc and 'R$' not in hc)
set_prices(s, car, price_on_request=False, install_fee_promo='50,00', install_promo_label='Instalação promocional', special_discount_text='Desconto de teste para empresas')
h = public('/rastreador-para-carro/').text
check('Instalação promocional e desconto especial aparecem no card', 'Instalação promocional' in h and 'R$ 50,00' in h and 'Desconto de teste para empresas' in h)
set_prices(s, car, install_fee_promo='', install_promo_label='', special_discount_text='', install_free=True)
check('Instalação gratuita para todos', 'Instalação: <strong>grátis</strong>' in public('/rastreador-para-carro/').text)
set_prices(s, car, install_free=False)

# Condições gerais
r = set_prices(s, car, cc={'cc_fidelidade': '', 'cc_fidelidade_on': True})
check('Condição publicada sem texto é recusada', r.status_code == 422 and 'preencha o texto' in r.text)
set_prices(s, car, cc={'cc_fidelidade': 'Texto de fidelidade aprovado no teste.', 'cc_fidelidade_on': True})
home = public('/').text
check('Condição publicada aparece no quadro de condições', 'Fidelidade contratual:' in home and 'Texto de fidelidade aprovado no teste.' in home)
check('Condição aparece na página do plano', 'Texto de fidelidade aprovado no teste.' in public('/planos/rastreador-para-carro/').text)
set_prices(s, car, cc={'cc_fidelidade_on': False})
check('Condição despublicada some do site', 'Texto de fidelidade aprovado no teste.' not in public('/').text)
set_prices(s, car, cc={'cc_comodato_on': False})
home = public('/').text
check('Comodato despublicado some do selo do topo sem deixar separador sobrando', 'Equipamento em comodato ·' not in home and '·  ·' not in home and 'Instalação pela equipe OctorLink · Atendimento local' in home)
set_prices(s, car, cc={'cc_comodato_on': True})

# Sem preço publicado em nenhum plano de carro/moto: frases com preço somem
d = pricing_form(s)
for k in list(d):
    if k.endswith('[pricing_published]'): d.pop(k)
d['acao'] = 'publicar'; s.post(BASE + '/admin/precos', data=d, allow_redirects=False)
home = public('/').text
check('Sem preços publicados, nenhuma frase mostra valor inventado', 'R$ ' not in re.sub(r'<script.*?</script>', '', home, flags=re.S) and 'a partir de /mês' not in home)
hist = s.get(BASE + '/admin/precos/historico').text
ids = [int(x) for x in re.findall(r'/admin/precos/historico/(\d+)/restaurar', hist)]
s.post(BASE + f'/admin/precos/historico/{max(ids)}/restaurar', data={'_csrf': csrf_of(hist)})
set_prices(s, car, acao='publicar')
h = public('/').text
check('Restaurar a versão anterior devolve todos os preços', 'R$ 60,00' in card(h, 'Carro') and 'R$ 60,00' in card(h, 'Moto'))

# Taxa de adesão e outros valores cadastrados pelo painel
d = pricing_form(s)
d[f'plan[{car}][adhesion_fee]'] = '30,00'
d[f'plan[{car}][items][0][label]'] = 'Taxa de reativação'; d[f'plan[{car}][items][0][price]'] = '40,00'; d[f'plan[{car}][items][0][price_fiber]'] = '20,00'; d[f'plan[{car}][items][0][active]'] = '1'
d['acao'] = 'publicar'; s.post(BASE + '/admin/precos', data=d, allow_redirects=False)
c = card(public('/').text, 'Carro')
check('Cadastrar novo valor (adesão e valor extra) aparece no card', 'Adesão: <strong>R$ 30,00</strong>' in c and 'Taxa de reativação: <strong>R$ 40,00</strong>' in c and 'R$ 20,00' in c)
check('Valor extra aparece na página do plano', 'Taxa de reativação:' in public('/planos/rastreador-para-carro/').text)
d = pricing_form(s); d.pop(f'plan[{car}][items][0][active]', None); d['acao'] = 'publicar'
s.post(BASE + '/admin/precos', data=d, allow_redirects=False)
check('Desativar um valor extra tira do site (continua salvo no painel)', 'Taxa de reativação' not in public('/').text and pricing_form(s).get(f'plan[{car}][items][0][label]') == 'Taxa de reativação')
d = pricing_form(s); d[f'plan[{car}][items][0][label]'] = ''; d[f'plan[{car}][adhesion_fee]'] = ''; d['acao'] = 'publicar'
s.post(BASE + '/admin/precos', data=d, allow_redirects=False)
check('Apagar o nome remove o valor extra; adesão vazia some do site', pricing_form(s).get(f'plan[{car}][items][0][label]') == '' and 'Adesão:' not in public('/').text)

# WhatsApp contextualizado por plano
wt = token(s, '/admin/whatsapp')
s.post(BASE + '/admin/whatsapp', data=dict(base_wa, whatsapp_msg_plan='Quero o plano {plano}: {preco}, fibra {preco_fibra}, instalação {instalacao}', _csrf=wt), allow_redirects=False)
loc = urllib.parse.unquote(public('/whatsapp?origem=plano&plano=%d' % car).headers.get('Location', ''))
check('WhatsApp do plano com preço publicado', 'Quero o plano Carro: R$ 60,00, fibra R$ 50,00, instalação R$ 100,00' in loc, loc)
pets = int(re.search(r'id="plano-(\d+)"[^>]*data-plan-pricing="monitoramento-de-pets"', s.get(BASE + '/admin/precos').text).group(1))
loc = urllib.parse.unquote(public('/whatsapp?origem=plano&plano=%d' % pets).headers.get('Location', ''))
check('WhatsApp de plano sem preço diz "consulte condições" (sem valor inventado)', 'Quero o plano Monitoramento de Pets: consulte condições' in loc, loc)

# Persistência: sair e entrar de novo no painel
set_prices(s, car, price_monthly='61,00')
s.post(BASE + '/admin/logout', data={'_csrf': csrf_of(s.get(BASE + '/admin').text)}, allow_redirects=False)
s2 = new_session(); login(s2)
f2 = pricing_form(s2)
check('Depois de sair e entrar, o painel mostra o valor salvo', f2.get(f'plan[{car}][price_monthly]') == '61,00', f2.get(f'plan[{car}][price_monthly]'))
check('Site continua com o valor salvo', 'R$ 61,00' in card(public('/').text, 'Carro'))
s = s2
set_prices(s, car, price_monthly='60,00')
tx = s.get(BASE + '/admin/textos').text
bid = re.search(r'name="(b\d+)"[^>]*>[^<]*\{instalacao_fibra_valor\}', tx) or re.search(r'name="(b\d+)" value="\{instalacao_fibra_valor\}"', tx)
if bid:
    r = s.post(BASE + '/admin/textos', data={'_csrf': csrf_of(tx), bid.group(1): 'R$ 0'}, allow_redirects=True)
check('Textos do site recusam preço digitado à mão', bid and 'não digite preços' in r.text and 'callout-big">R$ 50,00' in public('/').text)
t2 = token(s, '/admin/banners/1')
r = s.post(BASE + '/admin/perguntas/salvar', data={'_csrf': t2, 'id': '', 'question': 'Quanto custa?', 'answer': 'Custa R$ 10,00 por mês.', 'page_id': '', 'active': '1', 'sort_order': '99'}, allow_redirects=False)
check('Perguntas frequentes recusam preço digitado à mão', r.status_code == 200 and 'Não digite preços aqui' in r.text)
r = s.post(BASE + '/admin/precos', data={'_csrf': 'falso', 'acao': 'publicar'}, allow_redirects=False)
check('Publicar exige token CSRF', r.status_code == 403)

print('\n== 19. Desempenho e cabeçalhos ==')
r = public('/assets/css/site.css')
check('CSS servido', r.status_code == 200)
check('Imagens com lazy loading e dimensões', 'loading="lazy"' in public('/').text)

ok = sum(1 for _, c in results if c)
print(f'\nResultado: {ok}/{len(results)} verificações passaram.')
sys.exit(0 if ok == len(results) else 1)
