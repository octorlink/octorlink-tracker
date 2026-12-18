<?php
namespace App\Controllers\Admin;

use App\Core\DB;
use App\Core\Auth;
use App\Core\View;
use App\Core\Upload;
use App\Core\Sanitizer;
use App\Models\Plan;
use App\Models\Page;

/**
 * Motor genérico de cadastros do painel.
 * Lê as definições de resources.php e cuida de listar, criar, editar,
 * excluir, ativar/desativar, duplicar e ordenar registros.
 */
class Crud
{
    private $resources;

    public function __construct()
    {
        $this->resources = require __DIR__ . '/resources.php';
    }

    public function has($key)
    {
        return isset($this->resources[$key]);
    }

    public function get($key)
    {
        $r = $this->resources[$key];
        $r['key'] = $key;
        if (!empty($r['admin_only'])) {
            Auth::requireAdmin();
        }
        return $r;
    }

    public function all()
    {
        return $this->resources;
    }

    // -----------------------------------------------------------------
    // Telas
    // -----------------------------------------------------------------

    public function index($key)
    {
        $r = $this->get($key);
        $dir = ($r['order_dir'] ?? 'ASC') === 'DESC' ? 'DESC' : 'ASC';
        $rows = DB::all('SELECT * FROM `' . $r['table'] . '` ORDER BY `' . $r['order'] . '` ' . $dir . ', id ' . $dir);
        $pages = Page::forSelect();
        View::render('admin/crud/index', ['r' => $r, 'rows' => $rows, 'pages' => $pages, 'title' => $r['title']], 'admin/layout');
    }

    public function form($key, $id = null, array $errors = [], array $values = null)
    {
        $r = $this->get($key);
        $row = null;
        if ($id) {
            $row = DB::one('SELECT * FROM `' . $r['table'] . '` WHERE id = ?', [(int) $id]);
            if (!$row) {
                flash('error', 'Registro não encontrado.');
                redirect('/admin/' . $key);
            }
        }
        if ($values === null) {
            $values = [];
            foreach ($r['fields'] as $name => $f) {
                $values[$name] = $row ? ($row[$name] ?? null) : ($f['default'] ?? null);
            }
            if ($key === 'planos') {
                $values['benefits'] = $row ? array_column(DB::all('SELECT text FROM plan_benefits WHERE plan_id = ? ORDER BY sort_order, id', [$row['id']]), 'text') : [];
            }
            if ($key === 'usuarios') {
                $values['password'] = '';
            }
        }
        View::render('admin/crud/form', [
            'r' => $r, 'row' => $row, 'values' => $values, 'errors' => $errors, 'pages' => Page::forSelect(),
            'title' => ($row ? 'Editar ' : 'Novo ') . $r['singular'],
        ], 'admin/layout');
    }

    // -----------------------------------------------------------------
    // Ações
    // -----------------------------------------------------------------

    public function save($key)
    {
        $r = $this->get($key);
        $id = (int) ($_POST['id'] ?? 0);
        $existing = $id ? DB::one('SELECT * FROM `' . $r['table'] . '` WHERE id = ?', [$id]) : null;
        if ($id && !$existing) {
            flash('error', 'Registro não encontrado.');
            redirect('/admin/' . $key);
        }

        $errors = [];
        $data = [];
        $values = [];
        foreach ($r['fields'] as $name => $f) {
            $values[$name] = $this->readField($name, $f, $errors);
            if (empty($f['virtual'])) {
                $data[$name] = $values[$name];
            }
        }

        $this->beforeSave($key, $data, $values, $existing, $errors);

        if ($errors) {
            $this->form($key, $id ?: null, $errors, $values);
            return;
        }

        if ($existing) {
            $data['updated_at'] = date('Y-m-d H:i:s');
            DB::update($r['table'], $data, $id);
            audit('update', $r['table'], $id, $values[array_key_first_compat($r['fields'])] ?? '');
        } else {
            $id = DB::insert($r['table'], $data);
            audit('create', $r['table'], $id, $values[array_key_first_compat($r['fields'])] ?? '');
        }
        $this->afterSave($key, $id, $values, $existing);

        flash('success', ucfirst($r['singular']) . ' salv' . (!empty($r['f']) ? 'a' : 'o') . ' com sucesso.' . ($key === 'planos' || $key === 'banners' || $key === 'paginas' ? ' O site já foi atualizado.' : ''));
        redirect(isset($_POST['save_and_close']) ? '/admin/' . $key : '/admin/' . $key . '/' . $id);
    }

    public function delete($key, $id)
    {
        $r = $this->get($key);
        $row = DB::one('SELECT * FROM `' . $r['table'] . '` WHERE id = ?', [(int) $id]);
        if (!$row) {
            flash('error', 'Registro não encontrado.');
            redirect('/admin/' . $key);
        }
        if ($key === 'paginas' && $row['slug'] === '') {
            flash('error', 'A página inicial não pode ser excluída.');
            redirect('/admin/' . $key);
        }
        if ($key === 'usuarios') {
            if ((int) $row['id'] === Auth::id()) {
                flash('error', 'Você não pode excluir o seu próprio usuário.');
                redirect('/admin/' . $key);
            }
            if ($row['role'] === 'admin' && (int) DB::value("SELECT COUNT(*) FROM users WHERE role = 'admin' AND active = 1") <= 1) {
                flash('error', 'É preciso manter pelo menos um administrador ativo.');
                redirect('/admin/' . $key);
            }
        }
        DB::delete($r['table'], (int) $id);
        if ($key === 'paginas') {
            DB::exec('UPDATE banners SET page_id = NULL, active = 0 WHERE page_id = ?', [(int) $id]);
            DB::exec('UPDATE faqs SET page_id = NULL, active = 0 WHERE page_id = ?', [(int) $id]);
        }
        $label = $row['name'] ?? ($row['title'] ?? ($row['question'] ?? ($row['from_path'] ?? '')));
        audit('delete', $r['table'], (int) $id, $label);
        flash('success', ucfirst($r['singular']) . ' excluíd' . (!empty($r['f']) ? 'a' : 'o') . '.' . ($key === 'planos' ? ' Ele já não aparece no site.' : ''));
        redirect('/admin/' . $key);
    }

    public function toggle($key, $id)
    {
        $r = $this->get($key);
        $t = $r['toggle'];
        $row = DB::one('SELECT * FROM `' . $r['table'] . '` WHERE id = ?', [(int) $id]);
        if (!$row) {
            redirect('/admin/' . $key);
        }
        if ($key === 'usuarios' && (int) $id === Auth::id()) {
            flash('error', 'Você não pode bloquear o seu próprio usuário.');
            redirect('/admin/' . $key);
        }
        $isOn = (string) $row[$t['field']] === (string) $t['on'];
        $new = $isOn ? $t['off'] : $t['on'];
        if ($key === 'usuarios' && $isOn && $row['role'] === 'admin' && (int) DB::value("SELECT COUNT(*) FROM users WHERE role = 'admin' AND active = 1") <= 1) {
            flash('error', 'É preciso manter pelo menos um administrador ativo.');
            redirect('/admin/' . $key);
        }
        if ($key === 'paginas' && $row['slug'] === '' && $isOn) {
            flash('error', 'A página inicial não pode ser despublicada.');
            redirect('/admin/' . $key);
        }
        DB::update($r['table'], [$t['field'] => $new, 'updated_at' => date('Y-m-d H:i:s')], (int) $id);
        audit($isOn ? 'deactivate' : 'activate', $r['table'], (int) $id);
        flash('success', ucfirst($r['singular']) . ' ' . mb_strtolower($isOn ? $t['label_off'] : $t['label_on']) . '. O site já foi atualizado.');
        $back = $_POST['back'] ?? '';
        redirect($back === 'form' ? '/admin/' . $key . '/' . (int) $id : '/admin/' . $key);
    }

    public function duplicate($key, $id)
    {
        $r = $this->get($key);
        $row = DB::one('SELECT * FROM `' . $r['table'] . '` WHERE id = ?', [(int) $id]);
        if (!$row || empty($r['duplicable'])) {
            redirect('/admin/' . $key);
        }
        unset($row['id'], $row['created_at'], $row['updated_at']);
        if ($key === 'planos') {
            $row['name'] = $row['name'] . ' (cópia)';
            $row['slug'] = Plan::uniqueSlug($row['name']);
            $row['status'] = 'draft';
            $row['is_featured'] = 0;
            $row['sort_order'] = (int) DB::value('SELECT COALESCE(MAX(sort_order), 0) + 1 FROM plans');
        }
        $newId = DB::insert($r['table'], $row);
        if ($key === 'planos') {
            DB::exec('INSERT INTO plan_benefits (plan_id, text, sort_order) SELECT ?, text, sort_order FROM plan_benefits WHERE plan_id = ?', [$newId, (int) $id]);
        }
        audit('duplicate', $r['table'], $newId);
        flash('success', 'Cópia criada como rascunho. Revise e publique quando quiser.');
        redirect('/admin/' . $key . '/' . $newId);
    }

    /** Recebe a nova ordem (ids na ordem desejada) via arrastar e soltar. */
    public function reorder($key)
    {
        $r = $this->get($key);
        header('Content-Type: application/json');
        if (empty($r['sortable'])) {
            http_response_code(400);
            echo json_encode(['ok' => false]);
            return;
        }
        $ids = array_map('intval', (array) ($_POST['ids'] ?? []));
        DB::transaction(function () use ($ids, $r) {
            foreach ($ids as $pos => $id) {
                DB::exec('UPDATE `' . $r['table'] . '` SET `' . $r['order'] . '` = ? WHERE id = ?', [$pos, $id]);
            }
        });
        audit('reorder', $r['table'], null, count($ids) . ' itens');
        echo json_encode(['ok' => true]);
    }

    // -----------------------------------------------------------------
    // Leitura e validação dos campos
    // -----------------------------------------------------------------

    private function readField($name, array $f, array &$errors)
    {
        $type = $f['type'];
        $label = $f['label'];
        $raw = $_POST[$name] ?? null;

        switch ($type) {
            case 'checkbox':
                return isset($_POST[$name]) ? 1 : 0;

            case 'money':
                $v = parse_money($raw);
                if ($raw !== null && trim((string) $raw) !== '' && $v === null) {
                    $errors[$name] = $label . ': valor inválido.';
                } elseif ($v !== null && $v < 0) {
                    $errors[$name] = $label . ': não pode ser negativo.';
                } elseif ($v === null && !empty($f['required'])) {
                    $errors[$name] = $label . ' é obrigatório.';
                }
                return $v;

            case 'number':
                return (int) $raw;

            case 'date':
                $raw = trim((string) $raw);
                if ($raw === '') {
                    return null;
                }
                $d = \DateTime::createFromFormat('Y-m-d', $raw);
                if (!$d || $d->format('Y-m-d') !== $raw) {
                    $errors[$name] = $label . ': data inválida.';
                    return null;
                }
                return $raw;

            case 'select':
            case 'icon':
                $raw = (string) $raw;
                return array_key_exists($raw, $f['options']) ? $raw : (string) ($f['default'] ?? array_key_first_compat($f['options']));

            case 'page':
                $pid = (int) $raw;
                return $pid > 0 && DB::value('SELECT id FROM pages WHERE id = ?', [$pid]) ? $pid : null;

            case 'image':
                return $this->readImage($name, $f, $errors);

            case 'html':
                return Sanitizer::html((string) $raw);

            case 'list':
                $items = array_values(array_filter(array_map(function ($v) { return mb_substr(trim((string) $v), 0, 255); }, (array) $raw), 'strlen'));
                return $items;

            case 'password':
                return (string) $raw;

            case 'seo_preview':
                return null;

            default: // text, textarea, url, email, slug
                $v = trim((string) $raw);
                if (!empty($f['required']) && $v === '') {
                    $errors[$name] = $label . ' é obrigatório.';
                }
                if (!empty($f['max']) && mb_strlen($v) > $f['max']) {
                    $errors[$name] = $label . ': máximo de ' . $f['max'] . ' caracteres.';
                }
                if ($type === 'email' && $v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
                    $errors[$name] = $label . ': e-mail inválido.';
                }
                if ($type === 'url' && $v !== '' && !Sanitizer::safeUrl($v)) {
                    $errors[$name] = $label . ': use um endereço começando com / ou https://';
                }
                return $v;
        }
    }

    /** Campo de imagem: escolhe da biblioteca ou envia um arquivo novo. */
    private function readImage($name, array $f, array &$errors)
    {
        $file = $_FILES[$name . '_file'] ?? null;
        if ($file && isset($file['error']) && $file['error'] !== UPLOAD_ERR_NO_FILE) {
            try {
                $info = Upload::image($file);
                $alt = trim((string) ($_POST[$name . '_alt'] ?? ''));
                if ($alt === '') {
                    $alt = trim((string) ($_POST['name'] ?? ($_POST['title'] ?? '')));
                }
                $info['alt_text'] = mb_substr($alt, 0, 255);
                return DB::insert('media', $info);
            } catch (\RuntimeException $e) {
                $errors[$name] = $f['label'] . ': ' . $e->getMessage();
                return null;
            }
        }
        $id = (int) ($_POST[$name] ?? 0);
        return $id > 0 && media($id) ? $id : null;
    }

    // -----------------------------------------------------------------
    // Regras específicas por seção
    // -----------------------------------------------------------------

    private function beforeSave($key, array &$data, array &$values, $existing, array &$errors)
    {
        $id = $existing ? (int) $existing['id'] : 0;

        // Preços só vêm de Preços e Condições Comerciais (nunca digitados em textos)
        $priceFields = ['planos' => ['name', 'description', 'badge', 'button_text', 'whatsapp_message', 'seo_title', 'meta_description'],
            'banners' => ['title', 'subtitle', 'button_text'], 'perguntas' => ['question', 'answer'], 'beneficios' => ['title', 'description'],
            'paginas' => ['title', 'h1', 'intro', 'body', 'seo_title', 'meta_description', 'og_title', 'og_description'],
            'blog' => ['title', 'excerpt', 'body', 'seo_title', 'meta_description', 'og_title', 'og_description']];
        foreach ($priceFields[$key] ?? [] as $pf) {
            if (isset($data[$pf]) && has_typed_price($data[$pf])) {
                $errors[$pf] = 'Não digite preços aqui. Use {menor_preco}, {preco_fibra}, {instalacao} ou {instalacao_fibra}: os valores vêm de Preços e Condições Comerciais.';
            }
        }

        if ($key === 'planos') {
            $wanted = str_replace('/', '-', slugify($data['slug'] !== '' ? $data['slug'] : $data['name']));
            $data['slug'] = $values['slug'] = Plan::uniqueSlug($wanted !== '' ? $wanted : $data['name'], $id);
        }

        if ($key === 'paginas') {
            $slug = Page::normalizeSlug($data['slug']);
            $isHome = $existing && $existing['slug'] === '';
            if ($isHome) {
                $slug = ''; // a página inicial sempre fica em "/"
            } elseif ($slug === '') {
                $errors['slug'] = 'Informe a URL amigável da página.';
            } elseif (Page::isReserved($slug)) {
                $errors['slug'] = 'Este endereço é reservado pelo sistema. Escolha outro.';
            } elseif (DB::value('SELECT id FROM pages WHERE slug = ? AND id <> ?', [$slug, $id])) {
                $errors['slug'] = 'Já existe uma página com este endereço.';
            }
            $data['slug'] = $slug;
            $values['slug'] = $slug;
            if ($isHome) {
                $data['status'] = 'published';
            }
            if ($data['canonical_url'] !== '' && !preg_match('~^https?://~i', $data['canonical_url'])) {
                $errors['canonical_url'] = 'A URL canonical deve ser completa, começando com https://';
            }
        }

        if ($key === 'blog') {
            $wanted = str_replace('/', '-', slugify($data['slug'] !== '' ? $data['slug'] : $data['title'])) ?: 'artigo';
            $slug = $wanted;
            $n = 2;
            while (DB::value('SELECT id FROM posts WHERE slug = ? AND id <> ?', [$slug, $id])) {
                $slug = $wanted . '-' . $n++;
            }
            $data['slug'] = $values['slug'] = $slug;
            if ($data['status'] === 'published' && empty($data['published_at'])) {
                $data['published_at'] = $values['published_at'] = date('Y-m-d H:i:s');
            } elseif (!empty($data['published_at']) && strlen($data['published_at']) === 10) {
                // mantém o horário original se a data não mudou
                $old = $existing['published_at'] ?? '';
                $data['published_at'] = $values['published_at'] = ($old && substr($old, 0, 10) === $data['published_at']) ? $old : $data['published_at'] . ' 09:00:00';
            }
            if ($data['canonical_url'] !== '' && !preg_match('~^https?://~i', $data['canonical_url'])) {
                $errors['canonical_url'] = 'A URL canonical deve ser completa, começando com https://';
            }
        }

        if ($key === 'redirecionamentos') {
            $from = '/' . ltrim(preg_replace('~^https?://[^/]+~i', '', $data['from_path']), '/');
            $from = strtok($from, '?#');
            $to = trim($data['to_url']);
            if (!Sanitizer::safeUrl($to)) {
                $errors['to_url'] = 'O novo endereço deve começar com / ou https://';
            }
            if (rtrim($from, '/') === rtrim($to, '/')) {
                $errors['to_url'] = 'O endereço antigo e o novo não podem ser iguais.';
            }
            if ($from === '/' || strpos($from, '/admin') === 0) {
                $errors['from_path'] = 'Este endereço não pode ser redirecionado.';
            }
            if (DB::value('SELECT id FROM redirects WHERE from_path = ? AND id <> ?', [$from, $id])) {
                $errors['from_path'] = 'Já existe um redirecionamento para este endereço.';
            }
            $data['from_path'] = $values['from_path'] = $from;
            $data['status_code'] = (int) $data['status_code'];
        }

        if ($key === 'usuarios') {
            $data['email'] = $values['email'] = mb_strtolower($data['email']);
            if (DB::value('SELECT id FROM users WHERE email = ? AND id <> ?', [$data['email'], $id])) {
                $errors['email'] = 'Já existe um usuário com este e-mail.';
            }
            $pass = $values['password'];
            if (!$existing && $pass === '') {
                $errors['password'] = 'Defina uma senha para o novo usuário.';
            }
            if ($pass !== '' && ($msg = Auth::validatePassword($pass))) {
                $errors['password'] = $msg;
            }
            if ($pass !== '' && empty($errors['password'])) {
                $data['password_hash'] = Auth::hash($pass);
            }
            $values['password'] = '';
            if ($existing && (int) $existing['id'] === Auth::id()) {
                $data['active'] = 1;          // não pode se bloquear
                $data['role'] = $existing['role']; // nem mudar o próprio perfil
            }
            if ($existing && $existing['role'] === 'admin' && ($data['role'] !== 'admin' || !$data['active'])
                && (int) DB::value("SELECT COUNT(*) FROM users WHERE role = 'admin' AND active = 1 AND id <> ?", [$id]) === 0) {
                $errors['role'] = 'É preciso manter pelo menos um administrador ativo.';
            }
        }

        if ($key === 'depoimentos') {
            $data['rating'] = max(1, min(5, (int) $data['rating']));
            if ($data['active'] && !$data['authorized']) {
                $errors['authorized'] = 'Para publicar, confirme que o cliente autorizou o uso do depoimento.';
            }
        }
    }

    private function afterSave($key, $id, array $values, $existing)
    {
        if ($key === 'planos') {
            DB::exec('DELETE FROM plan_benefits WHERE plan_id = ?', [$id]);
            foreach ($values['benefits'] as $i => $text) {
                DB::insert('plan_benefits', ['plan_id' => $id, 'text' => $text, 'sort_order' => $i]);
            }
        }
        // Uma página publicada tem prioridade: remove redirecionamento que usaria o mesmo endereço
        if ($key === 'paginas') {
            DB::exec('DELETE FROM redirects WHERE from_path IN (?, ?)', [page_url($values['slug']), rtrim(page_url($values['slug']), '/')]);
        }
        // Mudou o endereço de algo publicado: cria (se marcado) redirecionamento 301 do endereço antigo
        $prefixes = ['paginas' => '', 'planos' => 'planos/', 'blog' => 'blog/'];
        if (isset($prefixes[$key]) && $existing && $existing['slug'] !== $values['slug'] && $existing['status'] === 'published'
            && !($key === 'paginas' && $existing['slug'] === '')) {
            $from = page_url($prefixes[$key] . $existing['slug']);
            $to = page_url($prefixes[$key] . $values['slug']);
            if (!empty($values['create_redirect'])) {
                if (!DB::value('SELECT id FROM redirects WHERE from_path = ?', [$from])) {
                    DB::insert('redirects', ['from_path' => $from, 'to_url' => $to, 'status_code' => 301, 'active' => 1]);
                } else {
                    DB::exec('UPDATE redirects SET to_url = ?, active = 1 WHERE from_path = ?', [$to, $from]);
                }
                // redirecionamentos que apontavam para o endereço antigo passam a apontar para o novo
                DB::exec('UPDATE redirects SET to_url = ? WHERE to_url = ?', [$to, $from]);
                flash('info', 'O endereço mudou: criamos um redirecionamento 301 de ' . $from . ' para ' . $to . '.');
            } else {
                flash('info', 'O endereço mudou de ' . $from . ' para ' . $to . ' sem redirecionamento. Links antigos vão dar erro 404.');
            }
        }
        if ($key === 'planos' || $key === 'blog') {
            $p = $key === 'planos' ? 'planos/' : 'blog/';
            DB::exec('DELETE FROM redirects WHERE from_path IN (?, ?)', [page_url($p . $values['slug']), rtrim(page_url($p . $values['slug']), '/')]);
        }
    }
}

/** array_key_first para PHP 7.4+ sem depender do polyfill. */
function array_key_first_compat(array $arr)
{
    foreach ($arr as $k => $_) {
        return $k;
    }
    return null;
}
