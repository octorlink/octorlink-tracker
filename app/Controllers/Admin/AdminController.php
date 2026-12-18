<?php
namespace App\Controllers\Admin;

use App\Core\DB;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\View;
use App\Core\Upload;
use App\Core\Settings;
use App\Models\Page;

/**
 * Painel administrativo (/admin). Toda rota, exceto o login, exige sessão
 * autenticada; toda ação POST exige token CSRF válido.
 */
class AdminController
{
    /** Grupos de configurações editáveis (tabela settings). */
    private function settingGroups()
    {
        return [
            'whatsapp' => [
                'title' => 'WhatsApp e links', 'icon' => 'whatsapp',
                'description' => 'Números, mensagens automáticas e links usados em todos os botões do site. Mudou aqui, muda no site inteiro.',
                'sections' => [
                    'WhatsApp' => ['whatsapp_number', 'whatsapp_number_secondary', 'whatsapp_secondary_label', 'whatsapp_float_label'],
                    'Mensagens automáticas' => ['whatsapp_msg_default', 'whatsapp_msg_carro', 'whatsapp_msg_moto', 'whatsapp_msg_frota', 'whatsapp_msg_plan'],
                    'Botões e links' => ['quote_link', 'contact_phone', 'contact_email', 'instagram_url', 'facebook_url', 'octorlink_site_url'],
                    'Aplicativo de rastreamento (rodapé)' => ['app_android_url', 'app_ios_url'],
                ],
                'fields' => [
                    'whatsapp_number' => ['label' => 'WhatsApp principal (com DDD)', 'type' => 'text', 'required' => true, 'help' => 'Ex.: 73 98226-4379. O código do Brasil (55) é adicionado automaticamente. Usado em todos os botões.'],
                    'whatsapp_number_secondary' => ['label' => 'WhatsApp secundário (opcional)', 'type' => 'text', 'help' => 'Aparece no rodapé como segundo contato. Vazio = não aparece.'],
                    'whatsapp_secondary_label' => ['label' => 'Nome do WhatsApp secundário', 'type' => 'text', 'placeholder' => 'Ex.: suporte'],
                    'whatsapp_float_label' => ['label' => 'Texto do botão flutuante', 'type' => 'text'],
                    'whatsapp_msg_default' => ['label' => 'Mensagem automática (geral)', 'type' => 'textarea', 'rows' => 2],
                    'whatsapp_msg_carro' => ['label' => 'Mensagem para carros', 'type' => 'textarea', 'rows' => 2],
                    'whatsapp_msg_moto' => ['label' => 'Mensagem para motos', 'type' => 'textarea', 'rows' => 2],
                    'whatsapp_msg_frota' => ['label' => 'Mensagem para frotas', 'type' => 'textarea', 'rows' => 2],
                    'whatsapp_msg_plan' => ['label' => 'Mensagem padrão dos planos', 'type' => 'textarea', 'rows' => 2, 'help' => '{plano} vira o nome do plano; {preco}, {preco_fibra}, {instalacao}, {instalacao_fibra} e {adesao} viram os valores publicados em Preços e Condições Comerciais (sem valor: "consulte condições"). Cada plano pode ter mensagem e link próprios em Planos > Botão de contratação.'],
                    'quote_link' => ['label' => 'Link do botão "Orçamento" (cabeçalho)', 'type' => 'link', 'help' => 'Vazio = abre o WhatsApp principal. Aceita /pagina/ ou https://'],
                    'contact_phone' => ['label' => 'Telefone', 'type' => 'text', 'help' => 'Vira link de ligação no site.'],
                    'contact_email' => ['label' => 'E-mail', 'type' => 'email'],
                    'instagram_url' => ['label' => 'Instagram (link)', 'type' => 'url'],
                    'facebook_url' => ['label' => 'Facebook (link)', 'type' => 'url'],
                    'octorlink_site_url' => ['label' => 'Site institucional OctorLink', 'type' => 'url'],
                    'app_android_url' => ['label' => 'Link do app no Google Play (Android)', 'type' => 'url', 'help' => 'Vazio = o botão do Android não aparece.'],
                    'app_ios_url' => ['label' => 'Link do app na App Store (iPhone)', 'type' => 'url', 'help' => 'Vazio = o botão do iPhone não aparece.'],
                ],
            ],
            'contato' => [
                'title' => 'Empresa e contato', 'icon' => 'mail',
                'description' => 'Dados da empresa exibidos no rodapé e nos dados estruturados para o Google. Preencha somente informações verdadeiras: o endereço só deve ser informado se houver atendimento no local.',
                'sections' => [
                    'Empresa' => ['company_name', 'company_cnpj', 'company_description'],
                    'Endereço e horário' => ['contact_address', 'contact_city', 'contact_state', 'contact_zip', 'business_hours'],
                    'Menu e rodapé' => ['nav_extra_links'],
                    'Formulário de contato' => ['lead_form_enabled', 'leads_notify_email'],
                ],
                'fields' => [
                    'company_name' => ['label' => 'Nome da empresa', 'type' => 'text'],
                    'company_cnpj' => ['label' => 'CNPJ', 'type' => 'text'],
                    'company_description' => ['label' => 'Descrição institucional', 'type' => 'textarea', 'rows' => 3, 'help' => 'Usada nos dados estruturados (Google). O texto do rodapé fica em Textos > Rodapé.'],
                    'contact_address' => ['label' => 'Endereço (rua, número, bairro)', 'type' => 'text', 'help' => 'Com endereço preenchido, o site passa a se apresentar ao Google como negócio local (LocalBusiness).'],
                    'contact_city' => ['label' => 'Cidade', 'type' => 'text'],
                    'contact_state' => ['label' => 'Estado (UF)', 'type' => 'text'],
                    'contact_zip' => ['label' => 'CEP', 'type' => 'text'],
                    'business_hours' => ['label' => 'Horário de atendimento', 'type' => 'text', 'placeholder' => 'Ex.: Segunda a sexta, 8h às 18h'],
                    'nav_extra_links' => ['label' => 'Links extras do menu', 'type' => 'textarea', 'rows' => 3, 'help' => 'Um por linha, no formato: Texto | /endereco/ (ou https://...). As páginas com "mostrar no menu" entram sozinhas.'],
                    'lead_form_enabled' => ['label' => 'Mostrar formulário "Quero ser contatado" no site', 'type' => 'checkbox', 'default' => '1'],
                    'leads_notify_email' => ['label' => 'Avisar novos contatos neste e-mail (opcional)', 'type' => 'email', 'help' => 'Depende do envio de e-mails da hospedagem. Os contatos sempre ficam salvos em Contatos recebidos.'],
                ],
            ],
            'configuracoes' => [
                'title' => 'Configurações', 'icon' => 'settings', 'admin_only' => true,
                'description' => 'Informações gerais do site, logotipo e ferramentas de análise.',
                'fields' => [
                    'site_name' => ['label' => 'Nome do site', 'type' => 'text', 'required' => true],
                    'site_tagline' => ['label' => 'Slogan', 'type' => 'text'],
                    'logo_id' => ['label' => 'Logotipo (fundo claro)', 'type' => 'image', 'help' => 'Vazio = usa o logotipo oficial padrão.'],
                    'logo_light_id' => ['label' => 'Logotipo (fundo escuro / rodapé)', 'type' => 'image', 'help' => 'Vazio = usa o logotipo oficial branco.'],
                    'favicon_id' => ['label' => 'Ícone do navegador (favicon)', 'type' => 'image', 'help' => 'Imagem quadrada, mínimo 512 × 512 px.'],
                    'plans_show_fiber_price' => ['label' => 'Mostrar preço para cliente fibra nos planos', 'type' => 'checkbox'],
                    'ga_measurement_id' => ['label' => 'Google Analytics 4 (ID de medição)', 'type' => 'text', 'placeholder' => 'G-XXXXXXXXXX'],
                    'gtm_id' => ['label' => 'Google Tag Manager (ID)', 'type' => 'text', 'placeholder' => 'GTM-XXXXXXX', 'help' => 'Se preenchido, substitui o Google Analytics acima.'],
                ],
            ],
            'seo' => [
                'title' => 'SEO geral', 'icon' => 'search',
                'description' => 'Regras de SEO que valem para o site inteiro.',
                'fields' => [
                    'title_suffix' => ['label' => 'Sufixo dos títulos', 'type' => 'text', 'help' => 'Adicionado ao nome da página quando o SEO Title estiver vazio. Ex.: " | OctorLink Tracker"'],
                    'og_default_image_id' => ['label' => 'Imagem padrão ao compartilhar (1200 × 630 px)', 'type' => 'image'],
                    'google_site_verification' => ['label' => 'Código de verificação do Google Search Console', 'type' => 'text', 'help' => 'Só o valor do content="...".'],
                    'robots_allow_indexing' => ['label' => 'Permitir que o Google indexe o site', 'type' => 'checkbox', 'help' => 'Desmarque apenas enquanto o site estiver em testes.'],
                ],
            ],
        ];
    }

    public function handle($method, $path)
    {
        Auth::startSession();
        header('X-Frame-Options: DENY');
        header('X-Robots-Tag: noindex, nofollow');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header("Content-Security-Policy: default-src 'self'; img-src 'self' data: blob:; style-src 'self'; script-src 'self'; frame-ancestors 'none'; form-action 'self'; base-uri 'self'");

        $path = rtrim($path, '/');
        if ($path === '/admin/login') {
            $this->login();
            return;
        }
        if ($path === '/admin/logout' && $method === 'POST') {
            Csrf::verifyOrFail();
            audit('logout', 'users', Auth::id());
            Auth::logout();
            Auth::startSession();
            flash('success', 'Você saiu do painel.');
            redirect('/admin/login');
        }

        Auth::requireLogin();
        if ($method === 'POST') {
            Csrf::verifyOrFail();
        }

        $seg = explode('/', trim(substr($path, strlen('/admin')), '/'));
        $section = $seg[0] ?? '';
        $a = $seg[1] ?? '';
        $b = $seg[2] ?? '';
        $c = $seg[3] ?? '';
        $crud = new Crud();

        if ($section === '') { $this->dashboard(); return; }

        // Pré-visualização no layout do site (antes de publicar)
        if ($method === 'GET' && ctype_digit($a) && $b === 'visualizar' && in_array($section, ['paginas', 'banners', 'planos', 'blog'], true)) {
            $this->preview($section, (int) $a);
            return;
        }

        // Cadastros genéricos (planos, banners, páginas, perguntas...)
        if ($crud->has($section)) {
            if ($method === 'GET' && $a === '') { $crud->index($section); return; }
            if ($method === 'GET' && $a === 'novo') { $crud->form($section); return; }
            if ($method === 'GET' && ctype_digit($a) && $b === '') { $crud->form($section, (int) $a); return; }
            if ($method === 'POST' && $a === 'salvar') { $crud->save($section); return; }
            if ($method === 'POST' && $a === 'ordenar') { $crud->reorder($section); return; }
            if ($method === 'POST' && ctype_digit($a) && $b === 'excluir') { $crud->delete($section, (int) $a); return; }
            if ($method === 'POST' && ctype_digit($a) && $b === 'status') { $crud->toggle($section, (int) $a); return; }
            if ($method === 'POST' && ctype_digit($a) && $b === 'duplicar') { $crud->duplicate($section, (int) $a); return; }
        }

        $groups = $this->settingGroups();
        if (isset($groups[$section]) && $a === '') {
            $this->settings($section, $groups[$section], $method);
            return;
        }

        switch ($section) {
            case 'precos':  (new PricingController())->handle($method, $a, $b, $c); return;
            case 'textos':  $this->texts($method); return;
            case 'imagens': $this->media($method, $a, $b); return;
            case 'cliques': $this->clicks(); return;
            case 'seo-paginas': $this->seoOverview(); return;
            case 'conta':   $this->account($method); return;
            case 'historico': Auth::requireAdmin(); $this->audit(); return;
            case 'contatos': $this->leads($method, $a, $b); return;
            case 'backup':  Auth::requireAdmin(); $this->backup($method, $a); return;
        }

        http_response_code(404);
        View::render('admin/notfound', ['title' => 'Página não encontrada'], 'admin/layout');
    }

    // -----------------------------------------------------------------
    private function login()
    {
        if (Auth::check()) {
            redirect('/admin');
        }
        $error = null;
        $email = '';
        if (is_post()) {
            if (!Csrf::check()) {
                $error = 'Sessão expirada. Tente novamente.';
            } else {
                $email = mb_strtolower(input('email'));
                $result = Auth::attempt($email, (string) ($_POST['password'] ?? ''));
                if ($result === true) {
                    audit('login', 'users', Auth::id());
                    redirect('/admin');
                }
                $error = $result === 'locked'
                    ? 'Muitas tentativas erradas. Aguarde ' . Auth::LOCK_MINUTES . ' minutos e tente novamente.'
                    : 'E-mail ou senha incorretos.';
                usleep(300000);
            }
        }
        View::render('admin/login', ['error' => $error, 'email' => $email]);
    }

    // -----------------------------------------------------------------
    private function dashboard()
    {
        $since7 = date('Y-m-d 00:00:00', strtotime('-6 days'));
        $since30 = date('Y-m-d 00:00:00', strtotime('-29 days'));
        $stats = [
            'plans_active' => (int) DB::value("SELECT COUNT(*) FROM plans WHERE status = 'published'"),
            'plans_total' => (int) DB::value('SELECT COUNT(*) FROM plans'),
            'pages' => (int) DB::value("SELECT COUNT(*) FROM pages WHERE status = 'published'"),
            'clicks7' => (int) DB::value('SELECT COUNT(*) FROM whatsapp_clicks WHERE clicked_at >= ?', [$since7]),
            'clicks30' => (int) DB::value('SELECT COUNT(*) FROM whatsapp_clicks WHERE clicked_at >= ?', [$since30]),
            'banners' => (int) DB::value('SELECT COUNT(*) FROM banners WHERE active = 1'),
            'plans_off' => (int) DB::value("SELECT COUNT(*) FROM plans WHERE status <> 'published'"),
            'pages_draft' => (int) DB::value("SELECT COUNT(*) FROM pages WHERE status <> 'published'"),
            'posts' => (int) DB::value("SELECT COUNT(*) FROM posts WHERE status = 'published'"),
            'leads30' => (int) DB::value('SELECT COUNT(*) FROM leads WHERE created_at >= ?', [$since30]),
            'leads_new' => (int) DB::value("SELECT COUNT(*) FROM leads WHERE status = 'novo'"),
        ];
        $byDay = DB::all('SELECT DATE(clicked_at) d, COUNT(*) n FROM whatsapp_clicks WHERE clicked_at >= ? GROUP BY DATE(clicked_at)', [$since30]);
        $days = [];
        for ($i = 29; $i >= 0; $i--) {
            $days[date('Y-m-d', strtotime("-{$i} days"))] = 0;
        }
        foreach ($byDay as $r) {
            $days[$r['d']] = (int) $r['n'];
        }
        $byPlan = DB::all('SELECT COALESCE(p.name, \'Sem plano\') label, COUNT(*) n FROM whatsapp_clicks c LEFT JOIN plans p ON p.id = c.plan_id WHERE c.clicked_at >= ? GROUP BY label ORDER BY n DESC LIMIT 6', [$since30]);
        $byPage = DB::all('SELECT page_path label, COUNT(*) n FROM whatsapp_clicks WHERE clicked_at >= ? GROUP BY page_path ORDER BY n DESC LIMIT 6', [$since30]);

        $warnings = [];
        if (whatsapp_number() === '') { $warnings[] = ['O número de WhatsApp não está configurado. Os botões do site não vão funcionar.', '/admin/whatsapp']; }
        if ($stats['plans_active'] === 0) { $warnings[] = ['Nenhum plano publicado. A seção de planos do site está vazia.', '/admin/planos']; }
        if (setting('robots_allow_indexing', '1') !== '1') { $warnings[] = ['A indexação no Google está desligada.', '/admin/seo']; }
        if ($stats['leads_new'] > 0) { $warnings[] = [$stats['leads_new'] . ' contato(s) novo(s) pelo formulário do site aguardando retorno.', '/admin/contatos?status=novo']; }
        if (Auth::isAdmin() && \App\Core\Migrator::pending()) { $warnings[] = ['Há atualização do banco de dados pendente.', '/admin/backup']; }
        if (is_file(PUBLIC_PATH . '/instalar.php')) { $warnings[] = ['Remova o arquivo de instalação do servidor.', null]; }

        $recent = DB::all('SELECT a.*, u.name user_name FROM audit_log a LEFT JOIN users u ON u.id = a.user_id ORDER BY a.id DESC LIMIT 8');
        View::render('admin/dashboard', compact('stats', 'days', 'byPlan', 'byPage', 'warnings', 'recent') + ['title' => 'Início'], 'admin/layout');
    }

    // -----------------------------------------------------------------
    private function settings($key, array $group, $method)
    {
        if (!empty($group['admin_only'])) {
            Auth::requireAdmin();
        }
        $errors = [];
        $values = [];
        foreach ($group['fields'] as $name => $f) {
            $values[$name] = Settings::get($name, $f['default'] ?? '');
        }
        if ($method === 'POST') {
            foreach ($group['fields'] as $name => $f) {
                $type = $f['type'];
                if ($type === 'checkbox') {
                    $v = isset($_POST[$name]) ? '1' : '0';
                } elseif ($type === 'image') {
                    $file = $_FILES[$name . '_file'] ?? null;
                    $v = (int) ($_POST[$name] ?? 0);
                    $v = $v > 0 && media($v) ? (string) $v : '';
                    if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
                        try {
                            $info = Upload::image($file);
                            $info['alt_text'] = trim((string) ($_POST[$name . '_alt'] ?? '')) ?: setting('site_name', 'OctorLink Tracker');
                            $v = (string) DB::insert('media', $info);
                        } catch (\RuntimeException $e) {
                            $errors[$name] = $f['label'] . ': ' . $e->getMessage();
                        }
                    }
                } else {
                    $v = trim((string) ($_POST[$name] ?? ''));
                    if (!empty($f['required']) && $v === '') {
                        $errors[$name] = $f['label'] . ' é obrigatório.';
                    }
                    if ($type === 'email' && $v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
                        $errors[$name] = $f['label'] . ': e-mail inválido.';
                    }
                    if ($type === 'url' && $v !== '' && !preg_match('~^https?://~i', $v)) {
                        $errors[$name] = $f['label'] . ': use um link completo começando com https://';
                    }
                    if ($type === 'link' && $v !== '' && !(preg_match('~^https?://~i', $v) || ($v[0] === '/' && strpos($v, '//') !== 0))) {
                        $errors[$name] = $f['label'] . ': use um endereço começando com / ou https://';
                    }
                }
                if (in_array($name, ['whatsapp_number', 'whatsapp_number_secondary'], true) && $v !== '') {
                    $digits = preg_replace('/\D+/', '', $v);
                    if (strlen($digits) < 10 || strlen($digits) > 13) {
                        $errors[$name] = 'Número de WhatsApp inválido. Informe DDD + número.';
                    }
                    $v = $digits;
                }
                $values[$name] = $v;
            }
            if (!$errors) {
                foreach ($values as $k => $v) {
                    Settings::set($k, $v);
                }
                audit('update', 'settings', null, $group['title']);
                flash('success', 'Alterações salvas. O site já foi atualizado.');
                redirect('/admin/' . $key);
            }
        }
        $extra = [];
        if ($key === 'whatsapp') {
            $extra['preview'] = whatsapp_number();
        }
        View::render('admin/settings', ['key' => $key, 'group' => $group, 'values' => $values, 'errors' => $errors, 'title' => $group['title']] + $extra, 'admin/layout');
    }

    // -----------------------------------------------------------------
    private function texts($method)
    {
        if ($method === 'POST') {
            $blocks = DB::all('SELECT * FROM content_blocks');
            $n = 0;
            $errors = [];
            foreach ($blocks as $b) {
                $field = 'b' . $b['id'];
                if ($b['type'] === 'image') {
                    $file = $_FILES[$field . '_file'] ?? null;
                    $v = (int) ($_POST[$field] ?? 0);
                    $v = $v > 0 && media($v) ? (string) $v : '';
                    if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
                        try {
                            $info = Upload::image($file);
                            $info['alt_text'] = trim((string) ($_POST[$field . '_alt'] ?? '')) ?: $b['label'];
                            $v = (string) DB::insert('media', $info);
                        } catch (\RuntimeException $e) {
                            $errors[] = $b['label'] . ': ' . $e->getMessage();
                            continue;
                        }
                    }
                } else {
                    if (!array_key_exists($field, $_POST)) {
                        continue;
                    }
                    $v = trim(str_replace("\r\n", "\n", (string) $_POST[$field]));
                    if ($v !== (string) $b['value'] && has_typed_price($v)) {
                        $errors[] = $b['label'] . ': não digite preços nos textos. Use {menor_preco}, {preco_fibra}, {instalacao} ou {instalacao_fibra}; os valores vêm de Preços e Condições Comerciais. Este texto não foi salvo.';
                        continue;
                    }
                }
                if ($v !== (string) $b['value']) {
                    DB::update('content_blocks', ['value' => $v, 'updated_at' => date('Y-m-d H:i:s')], $b['id']);
                    $n++;
                }
            }
            foreach ($errors as $e) { flash('error', $e); }
            audit('update', 'content_blocks', null, $n . ' textos');
            flash('success', $n ? "{$n} texto(s) atualizado(s). O site já foi atualizado." : 'Nenhuma alteração.');
            $g = preg_replace('/[^a-z0-9\-]/', '', (string) ($_POST['_group'] ?? ''));
            redirect('/admin/textos' . ($g ? '#' . $g : ''));
        }
        $blocks = DB::all('SELECT * FROM content_blocks ORDER BY sort_order, id');
        $groups = [];
        foreach ($blocks as $b) {
            $groups[$b['group_name']][] = $b;
        }
        View::render('admin/texts', ['groups' => $groups, 'title' => 'Textos do site'], 'admin/layout');
    }

    // -----------------------------------------------------------------
    private function media($method, $a, $b)
    {
        if ($method === 'GET' && $a === 'json') {
            header('Content-Type: application/json');
            $rows = DB::all('SELECT id, file, alt_text, width, height FROM media ORDER BY id DESC LIMIT 500');
            foreach ($rows as &$r) { $r['url'] = '/uploads/' . $r['file']; }
            echo json_encode($rows);
            return;
        }
        if ($method === 'POST' && $a === 'enviar') {
            $files = $_FILES['files'] ?? null;
            $ok = 0;
            if ($files && is_array($files['name'])) {
                foreach ($files['name'] as $i => $n) {
                    $one = ['name' => $n, 'type' => $files['type'][$i], 'tmp_name' => $files['tmp_name'][$i], 'error' => $files['error'][$i], 'size' => $files['size'][$i]];
                    if ($one['error'] === UPLOAD_ERR_NO_FILE) { continue; }
                    try {
                        $info = Upload::image($one);
                        $info['alt_text'] = mb_substr(trim((string) ($_POST['alt_text'] ?? '')), 0, 255);
                        DB::insert('media', $info);
                        $ok++;
                    } catch (\RuntimeException $e) {
                        flash('error', $n . ': ' . $e->getMessage());
                    }
                }
            }
            if ($ok) { flash('success', "{$ok} imagem(ns) enviada(s)."); audit('upload', 'media', null, "{$ok} imagens"); }
            redirect('/admin/imagens');
        }
        if ($method === 'POST' && ctype_digit($a)) {
            $m = media((int) $a);
            if (!$m) { redirect('/admin/imagens'); }
            if ($b === 'salvar') {
                DB::update('media', ['alt_text' => mb_substr(trim((string) ($_POST['alt_text'] ?? '')), 0, 255), 'title' => mb_substr(trim((string) ($_POST['title'] ?? '')), 0, 190), 'updated_at' => date('Y-m-d H:i:s')], $m['id']);
                flash('success', 'Texto alternativo salvo.');
            } elseif ($b === 'substituir') {
                try {
                    $info = Upload::image($_FILES['file'] ?? []);
                    DB::update('media', ['file' => $info['file'], 'mime' => $info['mime'], 'width' => $info['width'], 'height' => $info['height'], 'size_bytes' => $info['size_bytes'], 'original' => $info['original'], 'updated_at' => date('Y-m-d H:i:s')], $m['id']);
                    Upload::deleteFile($m['file']);
                    audit('replace', 'media', $m['id']);
                    flash('success', 'Imagem substituída. Todos os lugares que usam esta imagem já mostram a nova versão.');
                } catch (\RuntimeException $e) {
                    flash('error', $e->getMessage());
                }
            } elseif ($b === 'excluir') {
                $used = $this->mediaUsage($m['id']);
                if ($used && empty($_POST['force'])) {
                    flash('error', 'Esta imagem está em uso em: ' . implode(', ', $used) . '. Troque a imagem nesses lugares antes de excluir.');
                } else {
                    DB::delete('media', $m['id']);
                    Upload::deleteFile($m['file']);
                    audit('delete', 'media', $m['id'], $m['file']);
                    flash('success', 'Imagem excluída.');
                }
            }
            redirect('/admin/imagens');
        }
        $rows = DB::all('SELECT * FROM media ORDER BY id DESC');
        View::render('admin/media', ['rows' => $rows, 'title' => 'Imagens'], 'admin/layout');
    }

    /** Lista onde uma imagem está sendo usada. */
    private function mediaUsage($id)
    {
        $id = (int) $id;
        $used = [];
        $checks = [
            'Planos' => 'SELECT COUNT(*) FROM plans WHERE image_id = ?',
            'Banners' => 'SELECT COUNT(*) FROM banners WHERE image_id = ? OR image_mobile_id = ?',
            'Páginas' => 'SELECT COUNT(*) FROM pages WHERE hero_image_id = ? OR og_image_id = ?',
            'Depoimentos' => 'SELECT COUNT(*) FROM testimonials WHERE photo_id = ?',
        ];
        foreach ($checks as $label => $sql) {
            $params = array_fill(0, substr_count($sql, '?'), $id);
            if ((int) DB::value($sql, $params) > 0) { $used[] = $label; }
        }
        if ((int) DB::value("SELECT COUNT(*) FROM content_blocks WHERE type = 'image' AND value = ?", [(string) $id]) > 0) { $used[] = 'Textos'; }
        if ((int) DB::value("SELECT COUNT(*) FROM settings WHERE setting_key LIKE '%\\_id' AND setting_value = ?", [(string) $id]) > 0) { $used[] = 'Configurações'; }
        return $used;
    }

    // -----------------------------------------------------------------
    private function clicks()
    {
        $from = $_GET['de'] ?? date('Y-m-d', strtotime('-29 days'));
        $to = $_GET['ate'] ?? date('Y-m-d');
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) { $from = date('Y-m-d', strtotime('-29 days')); }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) { $to = date('Y-m-d'); }
        $params = [$from . ' 00:00:00', $to . ' 23:59:59'];
        $where = 'c.clicked_at BETWEEN ? AND ?';

        if (($_GET['exportar'] ?? '') === 'csv') {
            $rows = DB::all("SELECT c.clicked_at, c.page_path, c.location, COALESCE(p.name, '') plano, c.vehicle_type, c.device, c.utm_source, c.utm_medium, c.utm_campaign, c.referrer FROM whatsapp_clicks c LEFT JOIN plans p ON p.id = c.plan_id WHERE {$where} ORDER BY c.clicked_at DESC", $params);
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="cliques-whatsapp-' . $from . '-a-' . $to . '.csv"');
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Data', 'Página', 'Botão', 'Plano', 'Veículo', 'Dispositivo', 'utm_source', 'utm_medium', 'utm_campaign', 'Origem'], ';');
            foreach ($rows as $r) {
                $r = array_map(function ($v) { return preg_match('/^[=+\-@]/', (string) $v) ? "'" . $v : $v; }, $r);
                fputcsv($out, array_values($r), ';');
            }
            fclose($out);
            return;
        }

        $total = (int) DB::value("SELECT COUNT(*) FROM whatsapp_clicks c WHERE {$where}", $params);
        $group = function ($expr) use ($where, $params) {
            return DB::all("SELECT {$expr} label, COUNT(*) n FROM whatsapp_clicks c LEFT JOIN plans p ON p.id = c.plan_id WHERE {$where} GROUP BY label ORDER BY n DESC LIMIT 15", $params);
        };
        $data = [
            'byPage' => $group("c.page_path"),
            'byLocation' => $group("c.location"),
            'byPlan' => $group("COALESCE(p.name, '(sem plano)')"),
            'byVehicle' => $group("COALESCE(NULLIF(c.vehicle_type, ''), '(não informado)')"),
            'byDevice' => $group("c.device"),
            'bySource' => $group("COALESCE(NULLIF(c.utm_source, ''), NULLIF(c.referrer, ''), '(direto)')"),
        ];
        $recent = DB::all("SELECT c.*, p.name plan_name FROM whatsapp_clicks c LEFT JOIN plans p ON p.id = c.plan_id WHERE {$where} ORDER BY c.id DESC LIMIT 50", $params);
        View::render('admin/clicks', $data + compact('from', 'to', 'total', 'recent') + ['title' => 'Cliques no WhatsApp'], 'admin/layout');
    }

    // -----------------------------------------------------------------
    private function seoOverview()
    {
        $allow = setting('robots_allow_indexing', '1') === '1';
        $suffix = setting('title_suffix', ' | OctorLink Tracker');
        $rows = [];
        foreach (DB::all('SELECT * FROM pages ORDER BY menu_order, id') as $p) {
            $rows[] = ['type' => 'Página', 'name' => $p['title'], 'url' => page_url($p['slug']), 'seo_title' => $p['seo_title'], 'auto_title' => $p['title'] . $suffix,
                'meta' => $p['meta_description'], 'h1' => $p['h1'], 'keyword' => $p['focus_keyword'], 'published' => $p['status'] === 'published',
                'index' => (int) $p['robots_index'] === 1 && $allow, 'follow' => (int) $p['robots_follow'] === 1, 'edit' => '/admin/paginas/' . $p['id'] . '#seo'];
        }
        foreach (DB::all('SELECT * FROM plans ORDER BY sort_order, id') as $p) {
            $rows[] = ['type' => 'Plano', 'name' => $p['name'], 'url' => \App\Models\Plan::url($p), 'seo_title' => $p['seo_title'], 'auto_title' => 'Página do plano (automático)',
                'meta' => $p['meta_description'], 'h1' => '(automático)', 'keyword' => '', 'published' => $p['status'] === 'published',
                'index' => $allow, 'follow' => true, 'edit' => '/admin/planos/' . $p['id']];
        }
        foreach (DB::all('SELECT * FROM posts ORDER BY published_at DESC, id DESC') as $p) {
            $rows[] = ['type' => 'Blog', 'name' => $p['title'], 'url' => page_url('blog/' . $p['slug']), 'seo_title' => $p['seo_title'], 'auto_title' => $p['title'] . $suffix,
                'meta' => $p['meta_description'], 'h1' => $p['title'], 'keyword' => $p['focus_keyword'], 'published' => $p['status'] === 'published',
                'index' => (int) $p['robots_index'] === 1 && $allow, 'follow' => (int) $p['robots_follow'] === 1, 'edit' => '/admin/blog/' . $p['id']];
        }
        View::render('admin/seo', ['rows' => $rows, 'title' => 'SEO'], 'admin/layout');
    }

    // -----------------------------------------------------------------
    private function account($method)
    {
        $errors = [];
        if ($method === 'POST') {
            $user = DB::one('SELECT * FROM users WHERE id = ?', [Auth::id()]);
            $current = (string) ($_POST['current_password'] ?? '');
            $new = (string) ($_POST['new_password'] ?? '');
            if (!password_verify($current, $user['password_hash'])) {
                $errors[] = 'A senha atual está incorreta.';
            }
            if ($msg = Auth::validatePassword($new)) {
                $errors[] = $msg;
            }
            if ($new !== (string) ($_POST['confirm_password'] ?? '')) {
                $errors[] = 'A confirmação não confere com a nova senha.';
            }
            if (!$errors) {
                DB::update('users', ['password_hash' => Auth::hash($new), 'updated_at' => date('Y-m-d H:i:s')], $user['id']);
                session_regenerate_id(true);
                audit('password', 'users', $user['id']);
                flash('success', 'Senha alterada com sucesso.');
                redirect('/admin/conta');
            }
        }
        View::render('admin/account', ['errors' => $errors, 'title' => 'Minha conta'], 'admin/layout');
    }

    // -----------------------------------------------------------------
    // Pré-visualização: mostra o conteúdo salvo (mesmo em rascunho/inativo)
    // exatamente como ficará no site, com aviso e sem indexação.
    // -----------------------------------------------------------------
    private function preview($section, $id)
    {
        header_remove('Content-Security-Policy');
        header('Content-Security-Policy: frame-ancestors \'none\'');
        $site = new \App\Controllers\Site\SiteController();
        $statusLabel = function ($st) { return $st === 'published' ? 'publicado' : ($st === 'inactive' ? 'inativo' : 'rascunho'); };

        if ($section === 'paginas') {
            $page = DB::one('SELECT * FROM pages WHERE id = ?', [$id]);
            if (!$page) { $this->notFoundAdmin(); return; }
            $page['robots_index'] = 0;
            $site->render($page, ['preview' => 'Página "' . $page['title'] . '" (' . $statusLabel($page['status']) . ')']);
            return;
        }
        if ($section === 'banners') {
            $banner = DB::one('SELECT * FROM banners WHERE id = ?', [$id]);
            if (!$banner) { $this->notFoundAdmin(); return; }
            $page = $banner['page_id'] ? DB::one('SELECT * FROM pages WHERE id = ?', [$banner['page_id']]) : null;
            $page = $page ?: DB::one("SELECT * FROM pages WHERE slug = ''");
            $page['robots_index'] = 0;
            $site->render($page, ['banners' => [$banner], 'preview' => 'Banner "' . ($banner['title'] ?: '#' . $banner['id']) . '" (' . ((int) $banner['active'] ? 'ativo' : 'inativo') . ')']);
            return;
        }
        if ($section === 'planos') {
            $plan = \App\Models\Plan::find($id);
            if (!$plan) { $this->notFoundAdmin(); return; }
            list($page, $opt) = $site->planPageData($plan, 'Plano "' . $plan['name'] . '" (' . $statusLabel($plan['status']) . ')');
            $page['robots_index'] = 0;
            $site->render($page, $opt);
            return;
        }
        $post = DB::one('SELECT * FROM posts WHERE id = ?', [$id]);
        if (!$post) { $this->notFoundAdmin(); return; }
        $site->renderPost($post, 'Artigo "' . $post['title'] . '" (' . $statusLabel($post['status']) . ')');
    }

    private function notFoundAdmin()
    {
        http_response_code(404);
        View::render('admin/notfound', ['title' => 'Página não encontrada'], 'admin/layout');
    }

    // -----------------------------------------------------------------
    // Contatos recebidos pelo formulário do site
    // -----------------------------------------------------------------
    private function leads($method, $a, $b)
    {
        if ($method === 'POST' && ctype_digit($a) && $b === 'status') {
            $lead = DB::one('SELECT id, status FROM leads WHERE id = ?', [(int) $a]);
            if ($lead) {
                $new = $lead['status'] === 'novo' ? 'atendido' : 'novo';
                DB::exec('UPDATE leads SET status = ? WHERE id = ?', [$new, $lead['id']]);
                audit('update', 'leads', $lead['id'], 'Contato marcado como ' . $new);
            }
            redirect('/admin/contatos' . (isset($_POST['filtro']) && $_POST['filtro'] !== '' ? '?status=' . rawurlencode($_POST['filtro']) : ''));
        }
        if ($method === 'POST' && ctype_digit($a) && $b === 'excluir') {
            DB::delete('leads', (int) $a);
            audit('delete', 'leads', (int) $a, 'Contato excluído');
            flash('success', 'Contato excluído.');
            redirect('/admin/contatos');
        }
        $status = in_array($_GET['status'] ?? '', ['novo', 'atendido'], true) ? $_GET['status'] : '';
        $where = $status !== '' ? 'WHERE status = ?' : '';
        $params = $status !== '' ? [$status] : [];
        $interests = \App\Controllers\Site\SiteController::leadInterests();

        if (($_GET['exportar'] ?? '') === 'csv') {
            $rows = DB::all("SELECT created_at, name, phone, email, interest, message, page_path, utm_source, utm_medium, utm_campaign, status FROM leads {$where} ORDER BY id DESC", $params);
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="contatos-site-' . date('Y-m-d') . '.csv"');
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Data', 'Nome', 'Telefone', 'E-mail', 'Interesse', 'Mensagem', 'Página', 'utm_source', 'utm_medium', 'utm_campaign', 'Status'], ';');
            foreach ($rows as $r) {
                $r['interest'] = $interests[$r['interest']] ?? $r['interest'];
                $r = array_map(function ($v) { return preg_match('/^[=+\-@]/', (string) $v) ? "'" . $v : $v; }, $r);
                fputcsv($out, array_values($r), ';');
            }
            fclose($out);
            audit('export', 'leads', null, 'Exportou contatos (CSV)');
            return;
        }
        $rows = DB::all("SELECT * FROM leads {$where} ORDER BY id DESC LIMIT 300", $params);
        $counts = ['novo' => (int) DB::value("SELECT COUNT(*) FROM leads WHERE status = 'novo'"), 'atendido' => (int) DB::value("SELECT COUNT(*) FROM leads WHERE status = 'atendido'")];
        View::render('admin/leads', compact('rows', 'status', 'counts', 'interests') + ['title' => 'Contatos recebidos'], 'admin/layout');
    }

    // -----------------------------------------------------------------
    // Backup, restauração e atualização do banco
    // -----------------------------------------------------------------
    private function backup($method, $a)
    {
        @set_time_limit(300);
        if ($method === 'POST' && $a === 'baixar') {
            $file = \App\Core\Backup::createZip();
            audit('export', 'backup', null, 'Baixou backup completo');
            header('Content-Type: ' . (substr($file, -4) === '.zip' ? 'application/zip' : 'application/sql'));
            header('Content-Disposition: attachment; filename="' . basename($file) . '"');
            header('Content-Length: ' . filesize($file));
            readfile($file);
            @unlink($file);
            return;
        }
        if ($method === 'POST' && $a === 'salvar') {
            $file = \App\Core\Backup::createZip(\App\Core\Backup::DIR, 'manual');
            \App\Core\Backup::prune();
            audit('create', 'backup', null, 'Backup salvo no servidor: ' . basename($file));
            flash('success', 'Backup salvo no servidor: ' . basename($file));
            redirect('/admin/backup');
        }
        if ($method === 'POST' && $a === 'migrar') {
            try {
                $safety = \App\Core\Backup::createZip(\App\Core\Backup::DIR, 'antes-da-atualizacao');
                $applied = \App\Core\Migrator::run();
                audit('update', 'backup', null, 'Atualizações aplicadas: ' . implode(', ', $applied));
                flash('success', $applied ? 'Banco atualizado (' . implode(', ', $applied) . '). Backup de segurança: ' . basename($safety) : 'Nenhuma atualização pendente.');
            } catch (\Throwable $e) {
                error_log('migrate: ' . $e->getMessage());
                flash('error', 'A atualização falhou: ' . $e->getMessage() . ' Restaure o backup de segurança se necessário.');
            }
            redirect('/admin/backup');
        }
        if ($method === 'POST' && $a === 'restaurar') {
            $user = DB::one('SELECT * FROM users WHERE id = ?', [Auth::id()]);
            if (!password_verify((string) ($_POST['password'] ?? ''), $user['password_hash'])) {
                flash('error', 'Senha incorreta. Nada foi alterado.');
                redirect('/admin/backup');
            }
            if (empty($_POST['confirmar'])) {
                flash('error', 'Marque a confirmação para restaurar.');
                redirect('/admin/backup');
            }
            $f = $_FILES['arquivo'] ?? null;
            if (!$f || $f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) {
                flash('error', 'Envie o arquivo de backup (.zip ou .sql).');
                redirect('/admin/backup');
            }
            try {
                $safety = \App\Core\Backup::createZip(\App\Core\Backup::DIR, 'antes-da-restauracao');
                \App\Core\Backup::prune();
                list($n, $imgs) = \App\Core\Backup::restore($f['tmp_name'], $f['name']);
                // O backup pode ser de uma versão anterior: aplica as atualizações pendentes
                $applied = \App\Core\Migrator::run();
                \App\Core\Settings::set('_restored_at', date('Y-m-d H:i:s'));
                audit('update', 'backup', null, 'Backup restaurado (' . $n . ' comandos, ' . $imgs . ' imagens)');
                flash('success', "Backup restaurado: {$n} comandos e {$imgs} imagens." . ($applied ? ' Atualizações aplicadas: ' . implode(', ', $applied) . '.' : '') . ' Backup de segurança do estado anterior: ' . basename($safety));
            } catch (\Throwable $e) {
                error_log('restore: ' . $e->getMessage());
                flash('error', 'Não foi possível restaurar: ' . $e->getMessage() . ' Se algo ficou diferente, restaure o backup de segurança listado abaixo.');
            }
            redirect('/admin/backup');
        }
        if ($method === 'GET' && $a === 'arquivo') {
            $name = basename((string) ($_GET['nome'] ?? ''));
            $path = \App\Core\Backup::DIR . '/' . $name;
            if (!preg_match('/^[a-z0-9\-]+\.(zip|sql)$/', $name) || !is_file($path)) {
                $this->notFoundAdmin();
                return;
            }
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . $name . '"');
            header('Content-Length: ' . filesize($path));
            readfile($path);
            return;
        }
        View::render('admin/backup', [
            'pending' => \App\Core\Migrator::pending(), 'stored' => \App\Core\Backup::stored(),
            'hasZip' => class_exists('ZipArchive'), 'title' => 'Backup e atualização',
        ], 'admin/layout');
    }

    private function audit()
    {
        $rows = DB::all('SELECT a.*, u.name user_name FROM audit_log a LEFT JOIN users u ON u.id = a.user_id ORDER BY a.id DESC LIMIT 300');
        View::render('admin/audit', ['rows' => $rows, 'title' => 'Histórico de alterações'], 'admin/layout');
    }
}
