# Manual do painel — OctorLink Tracker

Endereço: `https://octorlinktracker.com/admin`

Tudo o que você salvar no painel aparece no site **na hora**, sem precisar editar arquivos.

## Menu

Menu principal: **Dashboard, Planos, Preços e Condições Comerciais, Banners, Páginas, SEO, WhatsApp e links, Imagens, Perguntas
frequentes, Blog e Configurações**. Em **Mais opções** ficam Contatos recebidos, Cliques no
WhatsApp, Empresa e contato, Textos do site, Benefícios, Depoimentos, SEO geral,
Redirecionamentos 301 e, para administradores, Usuários, Backup e atualização e Histórico.

## Dashboard

Planos (total, publicados e desativados), páginas publicadas e em rascunho, cliques no WhatsApp
(7 e 30 dias), contatos do formulário (30 dias e aguardando retorno), artigos do blog, gráfico
diário, cliques por plano e por página, atalhos e últimas alterações. Avisos em amarelo indicam
algo que precisa de atenção (WhatsApp sem número, nenhum plano publicado, contatos novos,
atualização do banco pendente).

## Visualizar antes de publicar

Planos, banners, páginas e artigos têm o botão **Visualizar** (no formulário e no ícone de olho da
lista). Salve como rascunho/inativo e clique em Visualizar: a página abre exatamente como ficará no
site, com uma faixa amarela de aviso, só para quem está logado e sem indexação no Google.

## Planos

Cada plano publicado ganha uma **página própria** em `/planos/slug-do-plano/` (com SEO Title, Meta
Description, Schema Product/Offer quando há preço e link no nome do card). Aqui você edita nome,
descrição, categoria, ícone, imagem, benefícios, etiqueta, destaque, URL (slug), texto e **link de
contratação** (vazio = WhatsApp com a mensagem do plano) e SEO. Ao mudar a URL do plano, o 301 do
endereço antigo é criado automaticamente.

**Valores e condições não ficam mais aqui**: ficam em **Preços e Condições Comerciais** (abaixo).
Plano novo começa sem preço, e o site mostra "Consulte condições" até você publicar os valores.

| Ação | Como fazer |
|---|---|
| Adicionar | **Adicionar plano** |
| Editar nome, descrição, benefícios, imagem | Clique no nome do plano |
| Ativar / desativar | Botão **Ativar/Desativar** na lista (desativar esconde do site sem apagar) |
| Excluir | Ícone de lixeira (pede confirmação) |
| Ordenar | Arraste as linhas pela alça ⋮⋮. A ordem é salva na hora |
| Duplicar | Ícone de cópia. A cópia nasce como rascunho |
| Destaque | Campo **Plano em destaque** (borda e sombra no card) |
| Etiqueta | Clique em "Mais contratado", "Melhor custo-benefício" ou digite outra |

- **Tipo de veículo**: "Carro e moto" aparece em todas as páginas; "Moto" aparece só na página de
  motos e na página inicial, e assim por diante.
- **Mensagem do WhatsApp deste plano**: use `{plano}`, `{preco}`, `{preco_fibra}` e `{instalacao}`.
  Os valores vêm do que estiver publicado em Preços e Condições Comerciais.

Status: **Publicado** (aparece no site), **Rascunho** (preparando) e **Inativo** (pausado).

Na instalação, os 9 planos vêm publicados **sem preço** (o site mostra "Consulte condições").
Os valores são cadastrados em Preços e Condições Comerciais. Não inclua nos benefícios recursos sem confirmação técnica (bloqueio
remoto, cerca eletrônica, telemetria, câmeras, controle de combustível).

## Preços e Condições Comerciais

É a **única fonte** de valores e condições do site. Cards dos planos, página inicial, banners,
barra de aviso, páginas internas, artigos, mensagens do WhatsApp e dados estruturados (Offer)
leem daqui. Nenhum preço fica no código.

**Como funciona:**

1. Altere os valores. **Salvar rascunho** guarda sem mudar o site (o painel mostra a lista do que
   vai mudar).
2. Escolha a página em **Página da prévia** e clique em **Salvar e ver prévia**: abre o site com
   os valores do rascunho, só para quem está logado.
3. **Publicar no site** (só administradores): o site é atualizado na hora e a versão vai para o
   **Histórico**, com data, nome de quem publicou e o que mudou.
4. **Descartar rascunho** volta o editor aos valores publicados.
5. Em **Histórico e restauração**, **Restaurar** carrega qualquer versão anterior como rascunho;
   confira e publique. A primeira linha do histórico é a versão que já estava no site quando o
   módulo foi instalado.

**Passo a passo para cadastrar ou editar um preço:**

1. Menu **Preços e Condições Comerciais**.
2. Clique no nome do plano (ex.: Carro) para abrir os campos.
3. Preencha **Mensalidade (cliente sem fibra OctorLink)** e **Mensalidade (cliente com fibra
   OctorLink)**, a instalação e, se houver, a taxa de adesão. Use vírgula: `60,00`.
4. Para um valor que não tem campo próprio, use **Outros valores**: nome (ex.: Taxa de
   reativação), valor sem fibra, valor com fibra e a chave **Ativo**.
5. **Salvar e ver prévia** para conferir no site; depois **Publicar no site**.
6. Para tirar um valor do site: apague o campo (vira "Consulte condições"), desligue *Publicar
   preços e condições deste plano*, marque *Valor sob consulta* ou desligue a chave **Ativo** do
   valor extra.

**Por plano:**

- **Publicação**: *Publicar preços e condições deste plano* (desligado = o site não mostra valores
  do plano), *Valor sob consulta* e a regra para quando o plano estiver sem preço.
- **Mensalidade**: cliente sem fibra, cliente com fibra OctorLink, mensalidade promocional (com
  texto e data final: depois da data o site volta ao preço normal sozinho), desconto especial,
  observação para cliente fibra e condições especiais de contratação.
- **Instalação e adesão**: instalação sem fibra e com fibra (`0` = grátis), *Instalação gratuita
  para todos*, instalação promocional (com texto e data final), **taxa de adesão** sem e com fibra
  (vazio = não há adesão), taxas adicionais, condições de isenção e o texto de comodato do plano.
- **Outros valores**: qualquer valor comercial novo, com nome, valor sem fibra, valor com fibra e
  ativar/desativar. Aparecem no card e na página do plano.

**Regras gerais:** quando um plano não tem preço (vazio, despublicado ou sob consulta), o site
**nunca inventa um valor**: mostra o texto configurado (padrão "Consulte condições") ou oculta o
plano das listas, conforme a regra escolhida (geral ou do próprio plano). Frases curtas que usam
um preço sem valor publicado (barra de aviso, banner, destaque) ficam ocultas.

**Condições comerciais gerais:** comodato, descontos para clientes de fibra, condições para quem
não tem internet OctorLink, elegibilidade,
fidelidade, prazo de contrato, multas e cancelamento, pagamento, condições especiais, taxas
adicionais, isenção da instalação e observações. Cada uma tem um texto e a chave **Publicar no
site**. Só publique condições reais, aprovadas pela administração. As publicadas aparecem no quadro
"Condições comerciais" abaixo dos planos e nas páginas dos planos. Vêm publicadas apenas as que o
site já informava (comodato e desconto para cliente fibra); as demais começam vazias.

**Valores automáticos nos textos** (Textos do site, banners, perguntas, páginas, artigos e
condições): `{menor_preco}`, `{preco_fibra}`, `{instalacao}`, `{instalacao_fibra}` ("grátis" ou "de R$ 50,00", conforme o
valor), `{instalacao_fibra_valor}` (sempre em R$), `{desconto_fibra}` e `{comodato_curto}`. Eles
usam os planos de carro e moto publicados. Assim, nenhum texto precisa ter preço digitado.

## Banners

Conteúdo do topo da página inicial (ou de outra página, no campo **Exibir em**). O **Selo** é o
texto curto acima do título principal (o título grande é o H1 da página, editado em Páginas), e o
**Texto abaixo do título** aparece logo depois dele. Com mais de um banner ativo, eles alternam
sozinhos. Permite agendar com **Exibir a partir de / até**. A imagem é opcional e aparece ao lado
do texto; sem imagem, aparece a ilustração do celular. Sem link no botão, o botão abre o WhatsApp.
No texto, `{preco_fibra}` e `{menor_preco}` mostram o preço atual dos planos.

## Textos

Todos os títulos, descrições e chamadas das seções do site, agrupados por seção (barra de aviso,
topo, destaque cliente fibra, faixa de destaques, planos, como funciona, diferenciais, chamada,
cobertura, perguntas e contato). Cada grupo tem seu botão **Salvar**.
- Nos títulos, coloque um trecho entre `*asteriscos*` para pintá-lo com o degradê da marca.
  Ex.: `Planos para *Eunápolis*`.
- Valores automáticos: `{preco_fibra}`, `{menor_preco}`, `{instalacao}` e `{instalacao_fibra}`.
- Deixe a barra de aviso sem selo e sem texto para escondê-la.
- A captura de tela do aplicativo (grupo "Topo das páginas") substitui a ilustração do celular.

## Benefícios

Cards do quadro de destaque, ao lado da oferta para cliente fibra. Ative só o que o serviço
oferece de fato. Os cards da seção "Diferenciais" são editados em **Textos**.

## Imagens

Biblioteca de imagens. Envie várias de uma vez; elas são otimizadas (WebP, até 2000 px).
- **Texto alternativo**: descreva a imagem (ajuda no Google e na acessibilidade).
- **Substituir**: troca o arquivo e atualiza todos os lugares que usam a imagem.
- **Excluir**: bloqueado enquanto a imagem estiver em uso.

## Perguntas frequentes

Perguntas "Gerais" aparecem em todas as páginas. Escolhendo uma página, a pergunta aparece só nela
(e a página deixa de mostrar as gerais). As perguntas também geram o dado estruturado FAQPage
para o Google.

## Depoimentos

Só aparecem no site se estiverem **Publicados** e com **O cliente autorizou a publicação** marcado.
Sem depoimentos, a seção fica oculta.

## Páginas

Criar, editar, publicar e despublicar páginas.
- **URL amigável**: ex.: `rastreador-veicular/porto-seguro`. Ao mudar a URL de uma página publicada,
  o sistema cria um redirecionamento 301 automático do endereço antigo.
- **Seções exibidas**: escolha o modelo e quais blocos aparecem (planos, benefícios/diferenciais,
  como funciona, perguntas, cobertura, depoimentos) e quais planos mostrar.
- **Menu**: marque "Mostrar no menu" e defina o texto e a ordem.
- **Conteúdo**: use os botões H2, H3, lista, negrito e link. Scripts e códigos perigosos são
  removidos automaticamente ao salvar.

## SEO

A tela **SEO** lista páginas, planos e artigos com título, descrição, H1, palavra-chave e
index/follow. Guia completo do Google (Search Console, GA4, eventos e Tag Manager) em
`docs/SEO-E-GOOGLE.md`.

- **SEO das páginas**: tabela com título, descrição, H1 e indexação de cada página, com alertas
  de tamanho. "Editar SEO" abre a página no bloco de SEO, com prévia de como aparece no Google.
- Campos por página: SEO Title, Meta Description, URL, canonical, H1, descrição, indexação,
  sitemap, tipo de Schema.org e Open Graph (título, descrição, imagem).
- **SEO geral**: sufixo dos títulos, imagem padrão de compartilhamento, verificação do Google e
  chave geral de indexação (desligue só em testes).
- **Redirecionamentos 301**: endereço antigo → novo endereço.
- `sitemap.xml` e `robots.txt` são gerados automaticamente.

## WhatsApp e links

Central de contatos usada por **todos** os botões do site:
- WhatsApp principal (todos os botões), WhatsApp secundário opcional (aparece no rodapé, com nome
  como "suporte") e texto do botão flutuante;
- mensagens automáticas: geral, carros, motos, frotas e padrão dos planos (cada plano pode ter
  mensagem e link de contratação próprios em Planos);
- link do botão **Orçamento** do cabeçalho (vazio = WhatsApp), telefone (vira link de ligação),
  e-mail, Instagram, Facebook e site institucional da OctorLink.
Os links de teste abrem o WhatsApp com cada mensagem.

### Cliques no WhatsApp

Todo botão de WhatsApp passa por `/whatsapp`, que registra o clique (sem dados pessoais) e abre a
conversa. O relatório mostra cliques por página, botão, plano, veículo, dispositivo e origem
(campanha UTM ou site de origem), com filtro de datas e exportação CSV.

## Empresa e contato

Nome da empresa, CNPJ, descrição institucional, endereço, cidade/UF, CEP, horário, links extras do
menu (um por linha: `Texto | /endereco/`) e o formulário de contato (ligar/desligar e e-mail para
aviso). **Endereço**: preencha só se houver atendimento no local; com endereço, o site passa a se
apresentar ao Google como negócio local (LocalBusiness). O texto do rodapé fica em Textos do site.

## Contatos recebidos

Pedidos enviados pelo formulário "Quero ser contatado" (nome, telefone, e-mail, interesse,
mensagem, página e campanha de origem). Marque como atendido, exclua ou exporte em CSV. O telefone
abre direto no WhatsApp. O formulário tem proteção contra spam (campo oculto, tempo mínimo e limite
de 5 envios por hora por conexão) e exige a autorização de contato (LGPD).

## Blog

Artigos com título (H1), URL, categoria, resumo, conteúdo com H2/H3, capa com ALT, autor, data de
publicação e SEO próprio (title, description, palavra-chave, canonical, index/follow, Open Graph).
Publicados aparecem em `/blog/`, entram no sitemap e o link "Blog" aparece no menu quando houver
pelo menos um artigo. Mudar a URL cria 301. Temas sugeridos nas categorias: rastreamento veicular,
segurança de veículos, motos, carros, frotas e GPS.

## Backup e atualização (administradores)

- **Baixar backup agora**: `.zip` com o banco completo e as imagens.
- **Salvar cópia no servidor**: guarda em `storage/backups/` (fora da área pública; 10 mais recentes).
- **Restaurar backup**: envia o `.zip`/`.sql`, pede sua senha e salva um backup de segurança antes.
- **Atualização do banco**: depois de enviar uma versão nova do site, aplique aqui (ver
  `docs/ATUALIZACAO.md`).

## Configurações (administradores)

Nome do site, logotipos, favicon, exibição do preço para cliente fibra, Google Analytics/Tag Manager.

## Usuários (administradores)

- **Administrador**: acesso total.
- **Editor**: edita conteúdo, mas não acessa usuários, configurações nem histórico.
Ninguém consegue bloquear ou excluir o próprio usuário, e sempre fica pelo menos um administrador.

## Minha conta e segurança

- Troca de senha em **Minha conta** (clique no seu nome no topo).
- A sessão expira após 60 minutos sem uso.
- Após 5 senhas erradas, o login fica bloqueado por 15 minutos.
- **Histórico** registra quem alterou o quê e quando.
