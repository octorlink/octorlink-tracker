<?php
namespace App\Controllers\Site;

use App\Core\DB;
use App\Core\View;
use App\Models\Plan;
use App\Models\Page;

/**
 * Site público. Todo o conteúdo vem do banco de dados a cada requisição,
 * então qualquer alteração feita no painel aparece imediatamente.
 */
class SiteController
{
    /** Exibe uma página pelo endereço (slug). */
    public function page($path)
    {
        // 1) Redirecionamentos 301 cadastrados no painel
        $this->applyRedirect($path);

        // 2) Normaliza a URL para sempre terminar com "/"
        if ($path !== '/' && substr($path, -1) !== '/' && !preg_match('~\.[a-z0-9]{2,4}$~i', $path)) {
            $slug = trim($path, '/');
            if (Page::findPublishedBySlug($slug)) {
                $qs = $_SERVER['QUERY_STRING'] ?? '';
                redirect(page_url($slug) . ($qs !== '' ? '?' . $qs : ''), 301);
            }
        }

        $slug = trim($path, '/');
        $page = Page::findPublishedBySlug($slug);
        if (!$page) {
            $this->notFound();
            return;
        }
        $this->render($page);
    }

    private function applyRedirect($path)
    {
        $alt = substr($path, -1) === '/' ? rtrim($path, '/') : $path . '/';
        $r = DB::one('SELECT * FROM redirects WHERE active = 1 AND (from_path = ? OR from_path = ?) LIMIT 1', [$path, $alt]);
        if ($r) {
            DB::exec('UPDATE redirects SET hits = hits + 1 WHERE id = ?', [$r['id']]);
            $code = in_array((int) $r['status_code'], [301, 302, 307, 308], true) ? (int) $r['status_code'] : 301;
            redirect($r['to_url'], $code);
        }
    }

    /** Monta todos os dados da página e renderiza. */
    public function render(array $page)
    {
        $isHome = $page['slug'] === '';
        $planFilter = $page['plan_filter'] ?: 'todos';

        $plans = $page['show_plans'] ? Plan::published($planFilter) : [];
        $features = $page['show_features'] ? DB::all('SELECT * FROM features WHERE active = 1 ORDER BY sort_order, id') : [];

        // FAQ: perguntas da própria página; se não houver, as perguntas gerais
        $faqs = [];
        if ($page['show_faq']) {
            $faqs = DB::all('SELECT * FROM faqs WHERE active = 1 AND page_id = ? ORDER BY sort_order, id', [$page['id']]);
            if (!$faqs) {
                $faqs = DB::all('SELECT * FROM faqs WHERE active = 1 AND page_id IS NULL ORDER BY sort_order, id');
            }
        }

        // Depoimentos: só aparecem se cadastrados, ativos e autorizados
        $testimonials = $page['show_testimonials']
            ? DB::all('SELECT * FROM testimonials WHERE active = 1 AND authorized = 1 ORDER BY sort_order, id')
            : [];

        // Banners: da própria página; na página inicial, os banners sem página definida
        $today = date('Y-m-d');
        $bannerSql = 'SELECT * FROM banners WHERE active = 1 AND (starts_at IS NULL OR starts_at <= ?) AND (ends_at IS NULL OR ends_at >= ?) AND ';
        $banners = $isHome
            ? DB::all($bannerSql . '(page_id IS NULL OR page_id = ?) ORDER BY sort_order, id', [$today, $today, $page['id']])
            : DB::all($bannerSql . 'page_id = ? ORDER BY sort_order, id', [$today, $today, $page['id']]);

        $seo = $this->seo($page);
        $schema = $this->schema($page, $plans, $faqs, $seo);

        // Trilha de navegação (exibida no rodapé das páginas internas)
        $breadcrumb = [];
        if (!$isHome) {
            $breadcrumb[] = ['Início', '/'];
            $parts = explode('/', $page['slug']);
            if (count($parts) > 1 && ($parent = Page::findPublishedBySlug($parts[0]))) {
                $breadcrumb[] = [$parent['title'], page_url($parent['slug'])];
            }
            $breadcrumb[] = [$page['title'], page_url($page['slug'])];
        }

        header('Content-Type: text/html; charset=utf-8');
        View::render('site/page', [
            'page' => $page, 'isHome' => $isHome, 'plans' => $plans, 'features' => $features, 'faqs' => $faqs,
            'testimonials' => $testimonials, 'banners' => $banners, 'seo' => $seo, 'schema' => $schema,
            'planFilter' => $planFilter, 'menu' => Page::menu(), 'breadcrumb' => $breadcrumb,
        ], 'site/layout');
    }

    /** Metadados de SEO com valores automáticos quando o campo estiver vazio. */
    private function seo(array $page)
    {
        $title = $page['seo_title'] !== '' ? $page['seo_title'] : $page['title'] . setting('title_suffix', ' | OctorLink Tracker');
        $desc = $page['meta_description'] !== '' ? $page['meta_description'] : truncate($page['intro'], 160);
        $canonical = $page['canonical_url'] !== '' ? $page['canonical_url'] : page_url($page['slug'], true);
        $indexable = (int) $page['robots_index'] === 1 && setting('robots_allow_indexing', '1') === '1';

        $ogImage = media_url($page['og_image_id'], true);
        if ($ogImage === '') {
            $ogImage = media_url(setting('og_default_image_id'), true);
        }
        if ($ogImage === '') {
            $ogImage = base_url() . '/assets/img/og-default.jpg';
        }
        return [
            'title'          => $title,
            'description'    => $desc,
            'canonical'      => $canonical,
            'robots'         => $indexable ? 'index, follow, max-image-preview:large' : 'noindex, follow',
            'og_title'       => $page['og_title'] !== '' ? $page['og_title'] : $title,
            'og_description' => $page['og_description'] !== '' ? $page['og_description'] : $desc,
            'og_image'       => $ogImage,
            'url'            => page_url($page['slug'], true),
        ];
    }

    /** Dados estruturados Schema.org (JSON-LD). */
    private function schema(array $page, array $plans, array $faqs, array $seo)
    {
        $base = base_url();
        $graph = [];

        $business = [
            '@type' => 'LocalBusiness',
            '@id'   => $base . '/#empresa',
            'name'  => setting('site_name', 'OctorLink Tracker'),
            'url'   => $base . '/',
            'image' => logo_url(true),
            'logo'  => logo_url(true),
        ];
        if (setting('contact_phone')) { $business['telephone'] = setting('contact_phone'); }
        if (setting('contact_email')) { $business['email'] = setting('contact_email'); }
        $address = ['@type' => 'PostalAddress', 'addressCountry' => 'BR'];
        if (setting('contact_address')) { $address['streetAddress'] = setting('contact_address'); }
        if (setting('contact_city')) { $address['addressLocality'] = setting('contact_city'); }
        if (setting('contact_state')) { $address['addressRegion'] = setting('contact_state'); }
        if (setting('contact_zip')) { $address['postalCode'] = setting('contact_zip'); }
        $business['address'] = $address;
        $areas = array_values(array_filter(array_map('trim', explode("\n", t('coverage.areas')))));
        if ($areas) {
            $business['areaServed'] = array_map(function ($a) { return ['@type' => 'City', 'name' => $a]; }, $areas);
        }
        $same = array_values(array_filter([setting('instagram_url'), setting('facebook_url'), setting('octorlink_site_url')]));
        if ($same) { $business['sameAs'] = $same; }
        $graph[] = $business;

        $graph[] = [
            '@type' => 'WebSite', '@id' => $base . '/#site', 'url' => $base . '/',
            'name' => setting('site_name', 'OctorLink Tracker'), 'inLanguage' => 'pt-BR', 'publisher' => ['@id' => $base . '/#empresa'],
        ];

        $webPage = [
            '@type' => $page['schema_type'] === 'Service' ? 'WebPage' : ($page['schema_type'] ?: 'WebPage'),
            '@id' => $seo['url'] . '#pagina', 'url' => $seo['url'], 'name' => $seo['title'],
            'description' => $seo['description'], 'inLanguage' => 'pt-BR', 'isPartOf' => ['@id' => $base . '/#site'],
        ];
        $graph[] = $webPage;

        if ($plans || $page['schema_type'] === 'Service') {
            $service = [
                '@type' => 'Service', 'name' => $page['h1'] ?: $page['title'], 'serviceType' => 'Rastreamento veicular',
                'provider' => ['@id' => $base . '/#empresa'], 'url' => $seo['url'],
            ];
            if ($areas) { $service['areaServed'] = $areas; }
            $offers = [];
            foreach ($plans as $p) {
                if ($p['price_current'] !== null) {
                    $offers[] = ['@type' => 'Offer', 'name' => $p['name'], 'price' => number_format($p['price_current'], 2, '.', ''), 'priceCurrency' => 'BRL', 'availability' => 'https://schema.org/InStock', 'url' => $seo['url'] . '#planos'];
                }
                if ($p['price_fiber_client'] !== null && $p['price_fiber_client'] !== '') {
                    $offers[] = ['@type' => 'Offer', 'name' => $p['name'] . ' (cliente fibra OctorLink)', 'price' => number_format((float) $p['price_fiber_client'], 2, '.', ''), 'priceCurrency' => 'BRL', 'availability' => 'https://schema.org/InStock', 'url' => $seo['url'] . '#planos'];
                }
            }
            if ($offers) { $service['offers'] = $offers; }
            $graph[] = $service;
        }

        if ($faqs) {
            $graph[] = [
                '@type' => 'FAQPage', 'mainEntity' => array_map(function ($f) {
                    return ['@type' => 'Question', 'name' => $f['question'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($f['answer'])]];
                }, $faqs),
            ];
        }

        if ($page['slug'] !== '') {
            $items = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Início', 'item' => $base . '/']];
            $parts = explode('/', $page['slug']);
            if (count($parts) > 1) {
                $parent = Page::findPublishedBySlug($parts[0]);
                if ($parent) {
                    $items[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $parent['title'], 'item' => page_url($parent['slug'], true)];
                }
            }
            $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => $page['title'], 'item' => $seo['url']];
            $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
        }

        return json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
    }

    public function notFound()
    {
        http_response_code(404);
        header('Content-Type: text/html; charset=utf-8');
        $seo = [
            'title' => 'Página não encontrada' . setting('title_suffix', ' | OctorLink Tracker'), 'description' => '',
            'canonical' => '', 'robots' => 'noindex, follow', 'og_title' => '', 'og_description' => '', 'og_image' => '', 'url' => '',
        ];
        View::render('site/404', ['seo' => $seo, 'schema' => '', 'menu' => Page::menu(), 'page' => null], 'site/layout');
    }

    /** sitemap.xml gerado a partir das páginas publicadas e indexáveis. */
    public function sitemap()
    {
        header('Content-Type: application/xml; charset=utf-8');
        $rows = setting('robots_allow_indexing', '1') === '1'
            ? DB::all("SELECT slug, canonical_url, updated_at, created_at FROM pages WHERE status = 'published' AND robots_index = 1 AND in_sitemap = 1 ORDER BY menu_order, id")
            : [];
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($rows as $r) {
            // Página com canonical apontando para outro endereço não entra no sitemap
            if ($r['canonical_url'] !== '' && rtrim($r['canonical_url'], '/') !== rtrim(page_url($r['slug'], true), '/')) {
                continue;
            }
            $lastmod = date('Y-m-d', strtotime($r['updated_at'] ?: $r['created_at']));
            echo "  <url>\n    <loc>" . e(page_url($r['slug'], true)) . "</loc>\n    <lastmod>{$lastmod}</lastmod>\n";
            echo '    <priority>' . ($r['slug'] === '' ? '1.0' : (substr_count($r['slug'], '/') ? '0.9' : '0.8')) . "</priority>\n  </url>\n";
        }
        echo '</urlset>';
    }

    public function robots()
    {
        header('Content-Type: text/plain; charset=utf-8');
        if (setting('robots_allow_indexing', '1') !== '1') {
            echo "User-agent: *\nDisallow: /\n";
            return;
        }
        echo "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /whatsapp\nDisallow: /instalar\n\nSitemap: " . base_url() . "/sitemap.xml\n";
    }

    /**
     * Registra o clique e redireciona para o WhatsApp com a mensagem certa.
     * Prioridade da mensagem: plano > tipo de veículo > mensagem geral.
     */
    public function whatsapp()
    {
        header('X-Robots-Tag: noindex, nofollow');
        $number = whatsapp_number();
        $plan = null;
        $planId = (int) ($_GET['plano'] ?? 0);
        if ($planId > 0) {
            $plan = DB::one("SELECT id, name, price_monthly, price_promo, promo_until, price_fiber_client, whatsapp_message, vehicle_type FROM plans WHERE id = ? AND status = 'published'", [$planId]);
        }
        $vehicle = (string) ($_GET['veiculo'] ?? '');
        if (!in_array($vehicle, ['carro', 'moto', 'frota'], true)) {
            $vehicle = '';
        }

        if ($plan) {
            $msg = $plan['whatsapp_message'] !== '' ? $plan['whatsapp_message'] : setting('whatsapp_msg_plan', setting('whatsapp_msg_default'));
            $price = Plan::promoActive($plan) ? $plan['price_promo'] : $plan['price_monthly'];
            $msg = strtr($msg, ['{plano}' => $plan['name'], '{preco}' => ($price === null || $price === '') ? 'sob consulta' : money($price), '{preco_fibra}' => $plan['price_fiber_client'] !== null ? money($plan['price_fiber_client']) : '']);
        } elseif ($vehicle !== '') {
            $msg = setting('whatsapp_msg_' . $vehicle, setting('whatsapp_msg_default'));
        } else {
            $msg = setting('whatsapp_msg_default', 'Olá! Vim pelo site do OctorLink Tracker.');
        }

        if (!$this->isBot()) {
            $clean = function ($v, $len) { return mb_substr(preg_replace('/[^\p{L}\p{N}_\-\.\/ ]/u', '', (string) $v), 0, $len); };
            $pagePath = (string) ($_GET['pagina'] ?? '');
            if ($pagePath === '' || $pagePath[0] !== '/') { $pagePath = ''; }
            $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';
            try {
                DB::insert('whatsapp_clicks', [
                    'page_path'    => mb_substr($pagePath, 0, 255),
                    'location'     => $clean($_GET['origem'] ?? '', 60),
                    'plan_id'      => $plan ? (int) $plan['id'] : null,
                    'vehicle_type' => $vehicle !== '' ? $vehicle : ($plan ? $plan['vehicle_type'] : ''),
                    'device'       => preg_match('/Mobi|Android|iPhone|iPad/i', $ua) ? 'mobile' : 'desktop',
                    'utm_source'   => $clean($_GET['utm_source'] ?? '', 100),
                    'utm_medium'   => $clean($_GET['utm_medium'] ?? '', 100),
                    'utm_campaign' => $clean($_GET['utm_campaign'] ?? '', 100),
                    'referrer'     => $clean($_GET['ref'] ?? '', 255),
                ]);
            } catch (\Throwable $e) {
                error_log('whatsapp click: ' . $e->getMessage());
            }
        }

        if ($number === '') {
            http_response_code(503);
            header('Content-Type: text/html; charset=utf-8');
            echo '<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><title>WhatsApp</title><p style="font-family:sans-serif;padding:40px">O número de WhatsApp ainda não foi configurado. Tente novamente mais tarde.</p>';
            return;
        }
        header('Cache-Control: no-store');
        redirect('https://wa.me/' . $number . '?text=' . rawurlencode($msg), 302);
    }

    private function isBot()
    {
        return (bool) preg_match('/bot|crawl|spider|slurp|facebookexternalhit|preview|curl|wget|python|headless/i', $_SERVER['HTTP_USER_AGENT'] ?? '');
    }
}
