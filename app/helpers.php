<?php
/**
 * Funções auxiliares usadas no site e no painel.
 */

use App\Core\DB;
use App\Core\Settings;
use App\Core\Content;

// ---------------------------------------------------------------------
// Polyfills para PHP 7.4
// ---------------------------------------------------------------------
if (!function_exists('str_starts_with')) {
    function str_starts_with($haystack, $needle) { return $needle === '' || strpos($haystack, $needle) === 0; }
}
if (!function_exists('str_ends_with')) {
    function str_ends_with($haystack, $needle) { return $needle === '' || substr($haystack, -strlen($needle)) === $needle; }
}
if (!function_exists('str_contains')) {
    function str_contains($haystack, $needle) { return $needle === '' || strpos($haystack, $needle) !== false; }
}

// ---------------------------------------------------------------------
// Configuração e saída
// ---------------------------------------------------------------------

/** Lê um valor do config.php usando notação de ponto (ex.: db.host). */
function config($key, $default = null)
{
    $cfg = $GLOBALS['__config'] ?? null;
    if (!is_array($cfg)) {
        return $default;
    }
    foreach (explode('.', $key) as $part) {
        if (!is_array($cfg) || !array_key_exists($part, $cfg)) {
            return $default;
        }
        $cfg = $cfg[$part];
    }
    return $cfg;
}

/** Escapa texto para HTML (proteção contra XSS). */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** URL absoluta do site. */
function base_url()
{
    $base = rtrim((string) config('base_url', ''), '/');
    if ($base === '') {
        $scheme = is_https() ? 'https' : 'http';
        $base = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
    }
    return $base;
}

/** URL relativa interna. Ex.: url('admin/planos') -> /admin/planos */
function url($path = '')
{
    $path = ltrim((string) $path, '/');
    return '/' . $path;
}

/** URL pública de uma página a partir do slug ('' = home). */
function page_url($slug, $absolute = false)
{
    $slug = trim((string) $slug, '/');
    $path = $slug === '' ? '/' : '/' . $slug . '/';
    return $absolute ? base_url() . $path : $path;
}

/** Caminho de um arquivo estático com controle de versão (cache). */
function asset($path)
{
    $file = PUBLIC_PATH . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? filemtime($file) : APP_VERSION;
    return '/assets/' . ltrim($path, '/') . '?v=' . $v;
}

function is_https()
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }
    if (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') {
        return true;
    }
    return ((int) ($_SERVER['SERVER_PORT'] ?? 0)) === 443;
}

function redirect($to, $code = 302)
{
    header('Location: ' . $to, true, $code);
    exit;
}

/** Caminho da URL pedida, decodificado, sempre começando com "/". */
function request_path()
{
    $path = '/' . ltrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    return rawurldecode($path);
}

function request_method()
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
}

function is_post()
{
    return request_method() === 'POST';
}

/** Valor de POST já com trim. */
function input($key, $default = '')
{
    $v = $_POST[$key] ?? $default;
    return is_string($v) ? trim($v) : $v;
}

/** Converte "1.234,56" ou "1234.56" em float. Vazio => null. */
function parse_money($value)
{
    $value = trim((string) $value);
    if ($value === '') {
        return null;
    }
    $value = str_replace(['R$', ' '], '', $value);
    if (strpos($value, ',') !== false) {
        $value = str_replace('.', '', $value);
        $value = str_replace(',', '.', $value);
    }
    return is_numeric($value) ? round((float) $value, 2) : null;
}

/** Formata valor em reais: 60 -> "R$ 60,00". */
function money($value)
{
    return 'R$ ' . number_format((float) $value, 2, ',', '.');
}

/** Formata só o número: 60 -> "60,00". */
function money_number($value)
{
    return number_format((float) $value, 2, ',', '.');
}

/** Gera slug amigável para URLs. */
function slugify($text)
{
    $text = (string) $text;
    if (function_exists('transliterator_transliterate')) {
        $text = transliterator_transliterate('Any-Latin; Latin-ASCII', $text);
    } else {
        $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text);
    }
    $text = strtolower((string) $text);
    $text = preg_replace('~[^a-z0-9/]+~', '-', $text);
    $text = preg_replace('~-+~', '-', $text);
    $text = preg_replace('~/+~', '/', $text);
    return trim($text, '-/');
}

function date_br($date, $withTime = false)
{
    if (!$date) {
        return '';
    }
    $ts = strtotime((string) $date);
    return $ts ? date($withTime ? 'd/m/Y H:i' : 'd/m/Y', $ts) : '';
}

function truncate($text, $len = 80)
{
    $text = trim(strip_tags((string) $text));
    return mb_strlen($text) > $len ? mb_substr($text, 0, $len - 1) . '…' : $text;
}

// ---------------------------------------------------------------------
// Dados do site
// ---------------------------------------------------------------------

/** Configuração salva no painel (tabela settings). */
function setting($key, $default = '')
{
    return Settings::get($key, $default);
}

/** Texto editável no painel (tabela content_blocks). */
function t($key, $default = '')
{
    return Content::get($key, $default);
}

/** URL pública de uma imagem da biblioteca. */
function media_url($id, $absolute = false)
{
    $m = media($id);
    if (!$m) {
        return '';
    }
    $u = '/uploads/' . $m['file'];
    return $absolute ? base_url() . $u : $u;
}

/** Registro de uma imagem da biblioteca (com cache por requisição). */
function media($id)
{
    static $cache = [];
    $id = (int) $id;
    if ($id <= 0) {
        return null;
    }
    if (!array_key_exists($id, $cache)) {
        $cache[$id] = DB::one('SELECT * FROM media WHERE id = ?', [$id]);
    }
    return $cache[$id] ?: null;
}

/** Tag <img> pronta, com alt, largura e altura (bom para SEO e desempenho). */
function media_img($id, $class = '', $lazy = true, $altOverride = null)
{
    $m = media($id);
    if (!$m) {
        return '';
    }
    $alt = $altOverride !== null ? $altOverride : $m['alt_text'];
    $attrs = 'src="' . e('/uploads/' . $m['file']) . '" alt="' . e($alt) . '"';
    if ($m['width'] && $m['height']) {
        $attrs .= ' width="' . (int) $m['width'] . '" height="' . (int) $m['height'] . '"';
    }
    if ($class) {
        $attrs .= ' class="' . e($class) . '"';
    }
    $attrs .= $lazy ? ' loading="lazy" decoding="async"' : ' fetchpriority="high"';
    return '<img ' . $attrs . '>';
}

/** Número do WhatsApp só com dígitos e com DDI 55. */
function whatsapp_number($secondary = false)
{
    $n = preg_replace('/\D+/', '', (string) setting($secondary ? 'whatsapp_number_secondary' : 'whatsapp_number', ''));
    if ($n !== '' && strlen($n) <= 11) {
        $n = '55' . $n;
    }
    return $n;
}

/**
 * Link interno de WhatsApp. Passa pelo /whatsapp para registrar o clique
 * e então redireciona para o wa.me com a mensagem correta.
 */
function wa_href($location, $planId = null, $vehicle = '')
{
    $q = ['origem' => $location];
    if ($planId) {
        $q['plano'] = (int) $planId;
    }
    if ($vehicle) {
        $q['veiculo'] = $vehicle;
    }
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $q['pagina'] = $path;
    return '/whatsapp?' . http_build_query($q);
}

/** Label do tipo de veículo. */
function vehicle_label($type)
{
    return App\Models\Plan::VEHICLE_TYPES[$type] ?? ucfirst((string) $type);
}

// ---------------------------------------------------------------------
// Sessão / painel
// ---------------------------------------------------------------------

function csrf_field()
{
    return '<input type="hidden" name="_csrf" value="' . e(App\Core\Csrf::token()) . '">';
}

function flash($type = null, $message = null)
{
    if ($type !== null && $message !== null) {
        $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
        return null;
    }
    $msgs = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $msgs;
}

function audit($action, $entity, $entityId = null, $summary = '')
{
    try {
        DB::insert('audit_log', [
            'user_id'   => App\Core\Auth::id(),
            'action'    => $action,
            'entity'    => $entity,
            'entity_id' => $entityId,
            'summary'   => mb_substr((string) $summary, 0, 255),
        ]);
    } catch (\Throwable $e) {
        error_log('audit: ' . $e->getMessage());
    }
}

/** Ícones SVG simples usados no site e no painel. */
function icon($name, $class = 'icon')
{
    static $icons = null;
    if ($icons === null) {
        $icons = require APP_PATH . '/Views/icons.php';
    }
    $path = $icons[$name] ?? $icons['check'];
    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
}

/** Logotipo: imagem enviada no painel ou a versão oficial padrão. */
function logo_url($absolute = false, $variant = 'color')
{
    $id = $variant === 'light' ? setting('logo_light_id') : setting('logo_id');
    $u = media_url($id, $absolute);
    if ($u === '') {
        $u = ($absolute ? base_url() : '') . ($variant === 'light' ? '/assets/img/logo-tracker-branco.webp' : '/assets/img/logo-tracker-cor.webp');
    }
    return $u;
}

/**
 * Substitui {preco_fibra}, {menor_preco}, {instalacao_fibra}... pelos valores
 * cadastrados em Preços e Condições Comerciais.
 * Se um preço usado no texto não estiver cadastrado/publicado:
 *  - $hideIfMissing = true (frases curtas): o texto inteiro é ocultado;
 *  - $hideIfMissing = false (títulos, artigos, páginas): o valor vira o texto
 *    de "sem preço" (ex.: Consulte condições).
 * $html = true escapa os valores (para conteúdo em HTML).
 */
function fill($text, $hideIfMissing = true, $html = false)
{
    $text = (string) $text;
    if (strpos($text, '{') === false) {
        return $text;
    }
    $tokens = App\Models\Pricing::tokens();
    foreach (App\Models\Pricing::priceTokenNames() as $tk) {
        if (strpos($text, $tk) !== false && $tokens[$tk] === '') {
            if ($hideIfMissing) {
                return '';
            }
            // Em frases de instalação, "consulte condições" não encaixa: usa um texto neutro
            $tokens[$tk] = in_array($tk, ['{instalacao}', '{instalacao_fibra}'], true)
                ? 'com condições informadas no atendimento'
                : mb_strtolower(App\Models\Pricing::missingText());
        }
    }
    if ($html) {
        $tokens = array_map('e', $tokens);
    }
    $out = strtr($text, $tokens);
    // Opcional vazio (ex.: {comodato_curto} despublicado): limpa separadores que sobraram
    $out = preg_replace(['/\s*·\s*·\s*/u', '/^\s*·\s*|\s*·\s*$/u'], [' · ', ''], $out);
    return $out;
}

/**
 * Preço digitado à mão (ex.: "R$ 49,90") em texto do site. Preços só podem vir de
 * Preços e Condições Comerciais, pelos valores automáticos ({preco_fibra}...).
 */
function has_typed_price($text)
{
    return (bool) preg_match('/R\$\s*\d/u', strip_tags((string) $text));
}

/** Texto com parágrafos a partir de quebras de linha (já escapado). */
function paragraphs($text)
{
    $parts = preg_split("/\n\s*\n/", trim((string) $text));
    $out = '';
    foreach ($parts as $p) {
        if (trim($p) !== '') {
            $out .= '<p>' . nl2br(e(trim($p))) . '</p>';
        }
    }
    return $out;
}

/** Lista a partir de um texto com um item por linha. */
function lines($text)
{
    return array_values(array_filter(array_map('trim', explode("\n", (string) $text)), 'strlen'));
}

/** Descrição legível de um registro do histórico. */
function audit_label(array $a)
{
    $actions = ['create' => 'criou', 'update' => 'alterou', 'delete' => 'excluiu', 'activate' => 'ativou', 'deactivate' => 'desativou',
        'duplicate' => 'duplicou', 'reorder' => 'reordenou', 'upload' => 'enviou', 'replace' => 'substituiu', 'login' => 'entrou no painel',
        'logout' => 'saiu do painel', 'password' => 'alterou a senha', 'publish' => 'publicou', 'restore' => 'restaurou', 'draft' => 'salvou rascunho de', 'discard' => 'descartou rascunho de'];
    $entities = ['plans' => 'plano', 'banners' => 'banner', 'pages' => 'página', 'faqs' => 'pergunta', 'testimonials' => 'depoimento',
        'features' => 'benefício', 'redirects' => 'redirecionamento', 'users' => 'usuário', 'media' => 'imagem', 'settings' => 'configurações',
        'content_blocks' => 'textos', 'pricing' => 'preços e condições comerciais'];
    $act = $actions[$a['action']] ?? $a['action'];
    if (in_array($a['action'], ['login', 'logout', 'password'], true)) {
        return $act;
    }
    return trim($act . ' ' . ($entities[$a['entity']] ?? $a['entity']) . ($a['summary'] !== '' ? ': ' . $a['summary'] : ''));
}


/**
 * Título com destaque: o trecho entre *asteriscos* recebe a cor de destaque.
 * Sem asteriscos e com $auto = true, destaca a última palavra.
 */
function hl($text, $auto = false)
{
    $text = e(fill((string) $text, false));
    if (strpos($text, '*') !== false) {
        return preg_replace('~\*([^*]+)\*~u', '<span class="hl">$1</span>', $text);
    }
    if ($auto && (preg_match('~^(.*\s)(\S+\s\([^)]*\))$~u', $text, $m) || preg_match('~^(.*\s)(\S+)$~u', $text, $m))) {
        return $m[1] . '<span class="hl">' . $m[2] . '</span>';
    }
    return $text;
}

/** Texto sem os asteriscos de destaque (para atributos e SEO). */
function plain($text)
{
    return str_replace('*', '', fill((string) $text, false));
}

/**
 * Links extras do menu, cadastrados em Configurações > Empresa ("Texto | /endereco", um por linha).
 * Retorna [texto, endereço, externo?]. Só aceita endereços internos ou https.
 */
function nav_extra_links()
{
    $out = [];
    foreach (preg_split('/\R/', (string) setting('nav_extra_links')) as $line) {
        $parts = array_map('trim', explode('|', $line, 2));
        if (count($parts) !== 2 || $parts[0] === '' || $parts[1] === '') {
            continue;
        }
        $url = $parts[1];
        $external = (bool) preg_match('~^https?://~i', $url);
        if (!$external && $url[0] !== '/') {
            continue;
        }
        if (strpos($url, '//') === 0) {
            continue;
        }
        $out[] = [mb_substr($parts[0], 0, 40), $url, $external];
    }
    return array_slice($out, 0, 6);
}
