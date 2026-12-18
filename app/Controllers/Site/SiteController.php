<?php
namespace App\Controllers\Site;

use App\Core\DB;
use App\Core\View;
use App\Models\Plan;
use App\Models\Pricing;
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
    public function render(array $page, array $opt = [])
    {
        $isHome = $page['slug'] === '';
        $planFilter = $page['plan_filter'] ?: 'todos';

        $plans = $opt['plans'] ?? ($page['show_plans'] ? Plan::published($planFilter) : []);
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
        $banners = isset($opt['banners']) ? $opt['banners'] : ($isHome
            ? DB::all($bannerSql . '(page_id IS NULL OR page_id = ?) ORDER BY sort_order, id', [$today, $today, $page['id']])
            : DB::all($bannerSql . 'page_id = ? ORDER BY sort_order, id', [$today, $today, $page['id']]));

        $seo = $opt['seo'] ?? $this->seo($page);
        $breadcrumb = $opt['breadcrumb'] ?? [];

        // Trilha de navegação (exibida no rodapé das páginas internas)
        if (!$isHome && !$breadcrumb) {
            $breadcrumb[] = ['Início', '/'];
            $parts = explode('/', $page['slug']);
            if (count($parts) > 1 && ($parent = Page::findPublishedBySlug($parts[0]))) {
                $breadcrumb[] = [$parent['title'], page_url($parent['slug'])];
            }
            $breadcrumb[] = [$page['title'], page_url($page['slug'])];
        }
        $schema = $this->schema($page, $plans, $faqs, $seo, $breadcrumb, $opt['schema_extra'] ?? []);

        header('Content-Type: text/html; charset=utf-8');
        View::render('site/page', [
            'page' => $page, 'isHome' => $isHome, 'plans' => $plans, 'features' => $features, 'faqs' => $faqs,
            'testimonials' => $testimonials, 'banners' => $banners, 'seo' => $seo, 'schema' => $schema,
            'planFilter' => $planFilter, 'menu' => Page::menu(), 'breadcrumb' => $breadcrumb,
            'preview' => $opt['preview'] ?? '',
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
            'robots'         => self::robotsMeta($indexable, (int) ($page['robots_follow'] ?? 1) === 1),
            'og_title'       => $page['og_title'] !== '' ? $page['og_title'] : $title,
            'og_description' => $page['og_description'] !== '' ? $page['og_description'] : $desc,
            'og_image'       => $ogImage,
            'url'            => page_url($page['slug'], true),
        ];
    }

    /** Conteúdo da meta robots. */
    public static function robotsMeta($index, $follow)
    {
        return ($index ? 'index' : 'noindex') . ', ' . ($follow ? 'follow' : 'nofollow') . ($index ? ', max-image-preview:large' : '');
    }

    /**
     * Empresa nos dados estruturados. LocalBusiness só quando há endereço físico
     * cadastrado (exigência do Google para negócio local); caso contrário, Organization.
     */
    public static function businessNode()
    {
        $base = base_url();
        $hasAddress = trim((string) setting('contact_address')) !== '';
        $business = [
            '@type' => $hasAddress ? 'LocalBusiness' : 'Organization',
            '@id'   => $base . '/#empresa',
            'name'  => setting('site_name', 'OctorLink Tracker'),
            'url'   => $base . '/',
            'image' => logo_url(true),
            'logo'  => logo_url(true),
        ];
        if (setting('contact_phone')) { $business['telephone'] = setting('contact_phone'); }
        if (setting('contact_email')) { $business['email'] = setting('contact_email'); }
        if (setting('company_description')) { $business['description'] = setting('company_description'); }
        $address = ['@type' => 'PostalAddress', 'addressCountry' => 'BR'];
        if (setting('contact_address')) { $address['streetAddress'] = setting('contact_address'); }
        if (setting('contact_city')) { $address['addressLocality'] = setting('contact_city'); }
        if (setting('contact_state')) { $address['addressRegion'] = setting('contact_state'); }
        if (setting('contact_zip')) { $address['postalCode'] = setting('contact_zip'); }
        if ($hasAddress || count($address) > 2) { $business['address'] = $address; }
        $areas = array_values(array_filter(array_map('trim', explode("\n", t('coverage.areas')))));
        if ($areas) {
            $business['areaServed'] = array_map(function ($a) { return ['@type' => 'City', 'name' => $a]; }, $areas);
        }
        $same = array_values(array_filter([setting('instagram_url'), setting('facebook_url'), setting('octorlink_site_url')]));
        if ($same) { $business['sameAs'] = $same; }
        return $business;
    }

    public static function websiteNode()
    {
        $base = base_url();
        return [
            '@type' => 'WebSite', '@id' => $base . '/#site', 'url' => $base . '/',
            'name' => setting('site_name', 'OctorLink Tracker'), 'inLanguage' => 'pt-BR', 'publisher' => ['@id' => $base . '/#empresa'],
        ];
    }

    public static function breadcrumbNode(array $breadcrumb)
    {
        $items = [];
        foreach ($breadcrumb as $i => $bc) {
            $url = strpos($bc[1], 'http') === 0 ? $bc[1] : base_url() . $bc[1];
            $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $bc[0], 'item' => $url];
        }
        return ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
    }

    public static function jsonLd(array $graph)
    {
        return json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
    }

    /** Dados estruturados Schema.org (JSON-LD). */
    private function schema(array $page, array $plans, array $faqs, array $seo, array $breadcrumb = [], array $extra = [])
    {
        $base = base_url();
        $graph = [self::businessNode()];
        $areas = array_values(array_filter(array_map('trim', explode("\n", t('coverage.areas')))));

        $graph[] = self::websiteNode();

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
                    $offers[] = ['@type' => 'Offer', 'name' => $p['name'], 'price' => number_format($p['price_current'], 2, '.', ''), 'priceCurrency' => 'BRL', 'availability' => 'https://schema.org/InStock', 'url' => Plan::url($p, true)];
                }
                if ($p['price_fiber'] !== null) {
                    $offers[] = ['@type' => 'Offer', 'name' => $p['name'] . ' (cliente fibra OctorLink)', 'price' => number_format($p['price_fiber'], 2, '.', ''), 'priceCurrency' => 'BRL', 'availability' => 'https://schema.org/InStock', 'url' => Plan::url($p, true)];
                }
            }
            if ($offers) { $service['offers'] = $offers; }
            $graph[] = $service;
        }

        if ($faqs) {
            $graph[] = [
                '@type' => 'FAQPage', 'mainEntity' => array_map(function ($f) {
                    return ['@type' => 'Question', 'name' => $f['question'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags(fill($f['answer'], false))]];
                }, $faqs),
            ];
        }

        if ($page['slug'] !== '' && $breadcrumb) {
            $graph[] = self::breadcrumbNode($breadcrumb);
        }
        foreach ($extra as $node) {
            $graph[] = $node;
        }

        return self::jsonLd($graph);
    }

    // ------------------------------------------------------------------
    // Página individual de cada plano: /planos/{slug}/
    // ------------------------------------------------------------------
    /** URLs públicas sempre terminam com "/" (evita conteúdo duplicado). */
    private function ensureSlash()
    {
        $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        if (substr($path, -1) !== '/') {
            $qs = $_SERVER['QUERY_STRING'] ?? '';
            redirect($path . '/' . ($qs !== '' ? '?' . $qs : ''), 301);
        }
    }

    public function planPage($slug)
    {
        $this->ensureSlash();
        $plan = Plan::findPublishedBySlug($slug);
        if (!$plan) {
            $this->applyRedirect('/planos/' . $slug . '/');
            $this->notFound();
            return;
        }
        $this->render(...$this->planPageData($plan));
    }

    /** Monta a página do plano a partir do cadastro (também usada na pré-visualização). */
    public function planPageData(array $plan, $preview = '')
    {
        $name = $plan['name'];
        $isVehicle = ($plan['category'] ?? 'veiculos') === 'veiculos' && !in_array($plan['vehicle_type'], ['pessoas', 'infantil', 'pets', 'objetos'], true);
        $h1 = $isVehicle ? 'Rastreador para ' . mb_strtolower($name) : $name;

        $body = '<h2>Sobre o plano ' . e($name) . '</h2>';
        if (trim((string) $plan['description']) !== '') {
            $body .= '<p>' . e($plan['description']) . '</p>';
        }
        if ($plan['benefits']) {
            $body .= '<h3>O que está incluso</h3><ul>';
            foreach ($plan['benefits'] as $b) { $body .= '<li>' . e($b) . '</li>'; }
            $body .= '</ul>';
        }
        $body .= '<h3>Valores e condições</h3>';
        if ($plan['price_current'] === null) {
            $body .= '<p><strong>' . e(Pricing::missingText()) . '.</strong> Fale com a equipe pelo WhatsApp para receber a proposta para o seu caso.</p>';
        } else {
            $body .= '<p>Mensalidade a partir de <strong>' . e(money($plan['price_current'])) . '/mês</strong>';
            if ($plan['promo_active']) {
                $body .= ' (' . e($plan['promo_label'] !== '' ? $plan['promo_label'] : 'promoção') . ($plan['promo_until'] ? ' até ' . e(date_br($plan['promo_until'])) : '') . ')';
            }
            $body .= ', instalação <strong>' . e(Pricing::feeLabel($plan['install_current'])) . '</strong>';
            if ($plan['install_promo_active'] && $plan['install_promo_label'] !== '') {
                $body .= ' (' . e($plan['install_promo_label']) . ($plan['install_promo_until'] ? ' até ' . e(date_br($plan['install_promo_until'])) : '') . ')';
            }
            if ($plan['adhesion_current'] !== null) {
                $body .= ' e taxa de adesão de <strong>' . e(Pricing::feeLabel($plan['adhesion_current'])) . '</strong>';
            }
            $body .= '.</p>';
            if ($plan['price_fiber'] !== null) {
                $body .= '<p>Cliente da internet fibra OctorLink paga <strong>' . e(money($plan['price_fiber'])) . '/mês</strong>, com instalação <strong>'
                    . e(Pricing::feeLabel($plan['install_fiber_current'])) . '</strong>'
                    . ($plan['adhesion_fiber_current'] !== null ? ' e taxa de adesão de <strong>' . e(Pricing::feeLabel($plan['adhesion_fiber_current'])) . '</strong>' : '') . '.</p>';
            }
            if ($plan['price_items']) {
                $body .= '<ul>';
                foreach ($plan['price_items'] as $it) {
                    $parts = [];
                    if ($it['price'] !== null) { $parts[] = e(Pricing::feeLabel($it['price'])); }
                    if ($it['price_fiber'] !== null) { $parts[] = 'cliente fibra: ' . e(Pricing::feeLabel($it['price_fiber'])); }
                    $body .= '<li><strong>' . e($it['label']) . ':</strong> ' . implode(' · ', $parts) . '</li>';
                }
                $body .= '</ul>';
            }
        }
        $planConds = Pricing::planConditions($plan);
        $generalConds = Pricing::publishedConditions();
        if ($planConds || $generalConds) {
            $body .= '<ul>';
            foreach ($planConds + $generalConds as $label => $text) {
                $body .= '<li><strong>' . e($label) . ':</strong> ' . e($text) . '</li>';
            }
            $body .= '</ul>';
        }
        // Links internos para as páginas relacionadas que estiverem publicadas
        $related = ['carro' => 'rastreador-para-carro', 'moto' => 'rastreador-para-moto', 'frota' => 'rastreamento-de-frotas', 'linha-pesada' => 'rastreamento-de-frotas'];
        $links = [];
        foreach (array_unique(array_filter([$related[$plan['vehicle_type']] ?? '', 'rastreador-veicular-em-eunapolis', 'como-funciona'])) as $rs) {
            if ($rp = Page::findPublishedBySlug($rs)) { $links[] = '<a href="' . e(page_url($rp['slug'])) . '">' . e($rp['title']) . '</a>'; }
        }
        if ($links) {
            $body .= '<p>Veja também: ' . implode(' · ', $links) . '.</p>';
        }

        $page = [
            'id' => 0, 'slug' => 'planos/' . $plan['slug'], 'title' => $name, 'menu_label' => '', 'h1' => $h1,
            'intro' => (string) $plan['description'], 'body' => $body, 'template' => 'landing', 'plan_filter' => $plan['vehicle_type'],
            'show_plans' => 1, 'show_features' => 0, 'show_app' => 0, 'show_how' => 1, 'show_faq' => 1, 'show_coverage' => 1,
            'show_testimonials' => 0, 'hero_image_id' => $plan['image_id'], 'status' => $plan['status'],
            'seo_title' => $plan['seo_title'] !== '' ? $plan['seo_title'] : $h1 . ' - plano ' . $name . setting('title_suffix', ' | OctorLink Tracker'),
            'meta_description' => $plan['meta_description'], 'canonical_url' => '', 'robots_index' => 1, 'robots_follow' => 1,
            'og_title' => '', 'og_description' => '', 'og_image_id' => $plan['image_id'], 'schema_type' => 'WebPage',
        ];
        $breadcrumb = [['Início', '/']];
        if ($parent = Page::findPublishedBySlug('rastreador-veicular')) {
            $breadcrumb[] = [$parent['title'], page_url($parent['slug'])];
        }
        $breadcrumb[] = [$name, Plan::url($plan)];

        $product = [
            '@type' => 'Product', 'name' => 'Rastreador OctorLink Tracker - ' . $name, 'category' => vehicle_label($plan['vehicle_type']),
            'brand' => ['@type' => 'Brand', 'name' => setting('site_name', 'OctorLink Tracker')], 'url' => Plan::url($plan, true),
        ];
        if (trim((string) $plan['description']) !== '') { $product['description'] = $plan['description']; }
        if ($plan['image_id'] && media_url($plan['image_id'], true)) { $product['image'] = media_url($plan['image_id'], true); }
        $offers = [];
        if ($plan['price_current'] !== null) {
            $offers[] = ['@type' => 'Offer', 'price' => number_format($plan['price_current'], 2, '.', ''), 'priceCurrency' => 'BRL', 'availability' => 'https://schema.org/InStock', 'url' => Plan::url($plan, true), 'seller' => ['@id' => base_url() . '/#empresa']];
        }
        if ($plan['price_fiber'] !== null) {
            $offers[] = ['@type' => 'Offer', 'name' => 'Cliente fibra OctorLink', 'price' => number_format($plan['price_fiber'], 2, '.', ''), 'priceCurrency' => 'BRL', 'availability' => 'https://schema.org/InStock', 'url' => Plan::url($plan, true), 'seller' => ['@id' => base_url() . '/#empresa']];
        }
        $extra = [];
        // Product só é publicado quando há preço (o Google exige "offers" para Product)
        if ($offers) {
            $product['offers'] = count($offers) === 1 ? $offers[0] : $offers;
            $extra[] = $product;
        }
        return [$page, ['plans' => [$plan], 'breadcrumb' => $breadcrumb, 'schema_extra' => $extra, 'preview' => $preview]];
    }

    // ------------------------------------------------------------------
    // Blog
    // ------------------------------------------------------------------
    public function blogIndex()
    {
        $this->ensureSlash();
        $perPage = 9;
        $pageNum = max(1, (int) ($_GET['pagina'] ?? 1));
        $where = "status = 'published' AND (published_at IS NULL OR published_at <= NOW())";
        $total = (int) DB::value("SELECT COUNT(*) FROM posts WHERE $where");
        $pages = max(1, (int) ceil($total / $perPage));
        if ($pageNum > $pages && $total > 0) {
            $this->notFound();
            return;
        }
        $posts = DB::all("SELECT * FROM posts WHERE $where ORDER BY published_at DESC, id DESC LIMIT " . $perPage . ' OFFSET ' . (($pageNum - 1) * $perPage));
        $url = page_url('blog', true) . ($pageNum > 1 ? '?pagina=' . $pageNum : '');
        $title = t('blog.title', 'Blog do OctorLink Tracker');
        $seo = [
            'title' => $title . ($pageNum > 1 ? ' - página ' . $pageNum : '') . setting('title_suffix', ' | OctorLink Tracker'),
            'description' => t('blog.description', 'Dicas sobre rastreamento veicular, segurança de carros e motos, gestão de frotas e GPS.'),
            'canonical' => $url, 'url' => $url,
            // Blog vazio não é indexado para não gerar página sem conteúdo
            'robots' => self::robotsMeta($total > 0 && setting('robots_allow_indexing', '1') === '1', true),
            'og_title' => $title, 'og_description' => t('blog.description', ''), 'og_image' => $this->defaultOgImage(),
        ];
        $breadcrumb = [['Início', '/'], ['Blog', page_url('blog')]];
        $graph = [self::businessNode(), self::websiteNode(),
            ['@type' => 'Blog', '@id' => page_url('blog', true) . '#blog', 'name' => $title, 'url' => page_url('blog', true), 'inLanguage' => 'pt-BR', 'publisher' => ['@id' => base_url() . '/#empresa']],
            self::breadcrumbNode($breadcrumb)];
        header('Content-Type: text/html; charset=utf-8');
        View::render('site/blog', [
            'posts' => $posts, 'pageNum' => $pageNum, 'pages' => $pages, 'seo' => $seo, 'schema' => self::jsonLd($graph),
            'menu' => Page::menu(), 'breadcrumb' => $breadcrumb, 'page' => null, 'blogTitle' => $title,
        ], 'site/layout');
    }

    public function blogPost($slug)
    {
        $this->ensureSlash();
        $post = DB::one("SELECT * FROM posts WHERE slug = ? AND status = 'published' AND (published_at IS NULL OR published_at <= NOW())", [$slug]);
        if (!$post) {
            $this->applyRedirect('/blog/' . $slug . '/');
            $this->notFound();
            return;
        }
        $this->renderPost($post);
    }

    public function renderPost(array $post, $preview = '')
    {
        $url = page_url('blog/' . $post['slug'], true);
        $title = $post['seo_title'] !== '' ? $post['seo_title'] : $post['title'] . setting('title_suffix', ' | OctorLink Tracker');
        $desc = $post['meta_description'] !== '' ? $post['meta_description'] : truncate(strip_tags((string) ($post['excerpt'] ?: $post['body'])), 160);
        $og = media_url($post['og_image_id'] ?: $post['cover_id'], true) ?: $this->defaultOgImage();
        $indexable = (int) $post['robots_index'] === 1 && setting('robots_allow_indexing', '1') === '1' && $preview === '';
        $seo = [
            'title' => $title, 'description' => $desc,
            'canonical' => $post['canonical_url'] !== '' ? $post['canonical_url'] : $url, 'url' => $url,
            'robots' => self::robotsMeta($indexable, (int) $post['robots_follow'] === 1),
            'og_title' => $post['og_title'] !== '' ? $post['og_title'] : $title,
            'og_description' => $post['og_description'] !== '' ? $post['og_description'] : $desc, 'og_image' => $og, 'og_type' => 'article',
        ];
        $breadcrumb = [['Início', '/'], ['Blog', page_url('blog')], [$post['title'], page_url('blog/' . $post['slug'])]];
        $article = [
            '@type' => 'BlogPosting', '@id' => $url . '#artigo', 'headline' => mb_substr($post['title'], 0, 110), 'url' => $url,
            'mainEntityOfPage' => $url, 'description' => $desc, 'inLanguage' => 'pt-BR',
            'datePublished' => date('c', strtotime($post['published_at'] ?: $post['created_at'])),
            'dateModified' => date('c', strtotime($post['updated_at'] ?: ($post['published_at'] ?: $post['created_at']))),
            'publisher' => ['@id' => base_url() . '/#empresa'],
            'author' => $post['author_name'] !== '' ? ['@type' => 'Person', 'name' => $post['author_name']] : ['@id' => base_url() . '/#empresa'],
        ];
        if ($post['cover_id'] && media_url($post['cover_id'], true)) { $article['image'] = media_url($post['cover_id'], true); }
        $graph = [self::businessNode(), self::websiteNode(), $article, self::breadcrumbNode($breadcrumb)];
        $related = DB::all("SELECT title, slug, excerpt, cover_id, published_at, category FROM posts WHERE status = 'published' AND id <> ? AND (published_at IS NULL OR published_at <= NOW()) ORDER BY (category = ?) DESC, published_at DESC LIMIT 3", [(int) $post['id'], $post['category']]);
        header('Content-Type: text/html; charset=utf-8');
        View::render('site/post', [
            'post' => $post, 'related' => $related, 'seo' => $seo, 'schema' => self::jsonLd($graph), 'menu' => Page::menu(),
            'breadcrumb' => $breadcrumb, 'page' => null, 'preview' => $preview,
        ], 'site/layout');
    }

    private function defaultOgImage()
    {
        return media_url(setting('og_default_image_id'), true) ?: base_url() . '/assets/img/og-default.jpg';
    }

    // ------------------------------------------------------------------
    // Formulário de contato: POST /contato/enviar
    // ------------------------------------------------------------------
    public function leadSubmit()
    {
        header('X-Robots-Tag: noindex, nofollow');
        $back = (string) ($_POST['pagina'] ?? '/');
        if ($back === '' || $back[0] !== '/' || strpos($back, '//') === 0) { $back = '/'; }
        $fail = function ($code) use ($back) { redirect($back . '?contato=' . $code . '#contato', 303); };

        if (setting('lead_form_enabled', '1') !== '1') { $fail('erro'); }
        // Proteções anti-spam: campo oculto, tempo mínimo de preenchimento e limite por IP
        if (trim((string) ($_POST['website'] ?? '')) !== '') { redirect($back . '?contato=enviado#contato', 303); }
        $ts = (int) ($_POST['t'] ?? 0);
        if ($ts <= 0 || time() - $ts < 3 || time() - $ts > 86400) { $fail('erro'); }

        $name = trim(mb_substr(preg_replace('/\s+/u', ' ', (string) ($_POST['nome'] ?? '')), 0, 120));
        $phoneDigits = preg_replace('/\D+/', '', (string) ($_POST['telefone'] ?? ''));
        $email = trim(mb_substr((string) ($_POST['email'] ?? ''), 0, 190));
        $interest = (string) ($_POST['interesse'] ?? '');
        $message = trim(mb_substr((string) ($_POST['mensagem'] ?? ''), 0, 2000));
        $consent = !empty($_POST['consentimento']);
        if (!array_key_exists($interest, self::leadInterests())) { $interest = ''; }

        if (mb_strlen($name) < 2 || strlen($phoneDigits) < 10 || strlen($phoneDigits) > 13 || !$consent
            || ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            $fail('invalido');
        }
        $ipHash = hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . config('app_key', 'octorlink'));
        $recent = (int) DB::value('SELECT COUNT(*) FROM leads WHERE ip_hash = ? AND created_at > (NOW() - INTERVAL 1 HOUR)', [$ipHash]);
        if ($recent >= 5) { $fail('limite'); }

        $clean = function ($v, $len) { return mb_substr(preg_replace('/[^\p{L}\p{N}_\-\.\/ ]/u', '', (string) $v), 0, $len); };
        $id = DB::insert('leads', [
            'name' => $name, 'phone' => $phoneDigits, 'email' => $email, 'interest' => $interest, 'message' => $message,
            'page_path' => mb_substr($back, 0, 255), 'utm_source' => $clean($_POST['utm_source'] ?? '', 100),
            'utm_medium' => $clean($_POST['utm_medium'] ?? '', 100), 'utm_campaign' => $clean($_POST['utm_campaign'] ?? '', 100),
            'ip_hash' => $ipHash, 'status' => 'novo', 'consent' => 1,
        ]);

        // Aviso por e-mail (opcional; depende do envio de e-mails da hospedagem)
        $to = trim((string) setting('leads_notify_email'));
        if ($to !== '' && filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $host = preg_replace('/[^a-z0-9\.\-]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
            $text = "Novo contato pelo site (#{$id})\n\nNome: {$name}\nTelefone: {$phoneDigits}\nE-mail: {$email}\nInteresse: "
                . (self::leadInterests()[$interest] ?? '-') . "\nPágina: {$back}\n\nMensagem:\n{$message}\n";
            $headers = 'From: site@' . $host . "\r\nContent-Type: text/plain; charset=utf-8";
            if ($email !== '') { $headers .= "\r\nReply-To: " . $email; }
            @mail($to, '=?UTF-8?B?' . base64_encode('Novo contato pelo site - ' . $name) . '?=', $text, $headers);
        }
        redirect($back . '?contato=enviado#contato', 303);
    }

    public static function leadInterests()
    {
        return ['carro' => 'Rastreador para carro', 'moto' => 'Rastreador para moto', 'frota' => 'Rastreamento de frota',
            'outros' => 'Outro tipo de rastreador', 'duvida' => 'Dúvida ou suporte'];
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

    /** sitemap.xml: páginas, planos e artigos publicados e indexáveis. Atualiza sozinho. */
    public function sitemap()
    {
        header('Content-Type: application/xml; charset=utf-8');
        $urls = [];
        if (setting('robots_allow_indexing', '1') === '1') {
            $rows = DB::all("SELECT slug, canonical_url, updated_at, created_at FROM pages WHERE status = 'published' AND robots_index = 1 AND in_sitemap = 1 ORDER BY menu_order, id");
            foreach ($rows as $r) {
                // Página com canonical apontando para outro endereço não entra no sitemap
                if ($r['canonical_url'] !== '' && rtrim($r['canonical_url'], '/') !== rtrim(page_url($r['slug'], true), '/')) {
                    continue;
                }
                $urls[] = [page_url($r['slug'], true), $r['updated_at'] ?: $r['created_at'], $r['slug'] === '' ? '1.0' : '0.8'];
            }
            foreach (DB::all("SELECT slug, updated_at, created_at FROM plans WHERE status = 'published' ORDER BY sort_order, id") as $r) {
                $urls[] = [page_url('planos/' . $r['slug'], true), $r['updated_at'] ?: $r['created_at'], '0.7'];
            }
            $posts = DB::all("SELECT slug, canonical_url, updated_at, published_at, created_at FROM posts WHERE status = 'published' AND robots_index = 1 AND (published_at IS NULL OR published_at <= NOW()) ORDER BY published_at DESC");
            if ($posts) {
                $urls[] = [page_url('blog', true), $posts[0]['updated_at'] ?: ($posts[0]['published_at'] ?: $posts[0]['created_at']), '0.6'];
            }
            foreach ($posts as $r) {
                if ($r['canonical_url'] !== '' && rtrim($r['canonical_url'], '/') !== rtrim(page_url('blog/' . $r['slug'], true), '/')) {
                    continue;
                }
                $urls[] = [page_url('blog/' . $r['slug'], true), $r['updated_at'] ?: ($r['published_at'] ?: $r['created_at']), '0.6'];
            }
        }
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            echo "  <url>\n    <loc>" . e($u[0]) . "</loc>\n    <lastmod>" . date('Y-m-d', strtotime($u[1])) . "</lastmod>\n    <priority>{$u[2]}</priority>\n  </url>\n";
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
        echo "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /whatsapp\nDisallow: /instalar\nDisallow: /contato/\n\nSitemap: " . base_url() . "/sitemap.xml\n";
    }

    /**
     * Registra o clique e redireciona para o WhatsApp com a mensagem certa.
     * Prioridade da mensagem: plano > tipo de veículo > mensagem geral.
     */
    public function whatsapp()
    {
        header('X-Robots-Tag: noindex, nofollow');
        $secondary = ($_GET['numero'] ?? '') === '2' && whatsapp_number(true) !== '';
        $number = whatsapp_number($secondary);
        $plan = null;
        $planId = (int) ($_GET['plano'] ?? 0);
        if ($planId > 0) {
            $plan = Plan::find($planId);
            if ($plan && $plan['status'] !== 'published') {
                $plan = null;
            }
        }
        $vehicle = (string) ($_GET['veiculo'] ?? '');
        if (!in_array($vehicle, ['carro', 'moto', 'frota'], true)) {
            $vehicle = '';
        }

        if ($plan) {
            $msg = $plan['whatsapp_message'] !== '' ? $plan['whatsapp_message'] : setting('whatsapp_msg_plan', setting('whatsapp_msg_default'));
            // Valores publicados em Preços e Condições Comerciais (nunca inventados)
            $missing = mb_strtolower(Pricing::missingText());
            $msg = strtr($msg, [
                '{plano}' => $plan['name'],
                '{preco}' => $plan['price_current'] === null ? $missing : money($plan['price_current']),
                '{preco_fibra}' => $plan['price_fiber'] === null ? $missing : money($plan['price_fiber']),
                '{instalacao}' => $plan['price_current'] === null ? $missing : Pricing::feeLabel($plan['install_current']),
                '{instalacao_fibra}' => $plan['price_fiber'] === null ? $missing : Pricing::feeLabel($plan['install_fiber_current']),
                '{adesao}' => $plan['adhesion_current'] === null ? '' : Pricing::feeLabel($plan['adhesion_current']),
            ]);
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
