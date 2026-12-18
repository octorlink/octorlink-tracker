<?php
namespace App\Models;

use App\Core\DB;

class Page
{
    const TEMPLATES = ['home' => 'Página inicial', 'landing' => 'Página comercial (com seções)', 'simple' => 'Página simples (só texto)'];
    const SCHEMA_TYPES = ['WebPage' => 'Página (WebPage)', 'Service' => 'Serviço (Service)', 'AboutPage' => 'Sobre (AboutPage)', 'ContactPage' => 'Contato (ContactPage)'];

    public static function findPublishedBySlug($slug)
    {
        return DB::one("SELECT * FROM pages WHERE slug = ? AND status = 'published'", [trim($slug, '/')]);
    }

    public static function menu()
    {
        return DB::all("SELECT slug, title, menu_label FROM pages WHERE status = 'published' AND show_in_menu = 1 ORDER BY menu_order, id");
    }

    public static function forSelect()
    {
        $out = [];
        foreach (DB::all('SELECT id, title, slug FROM pages ORDER BY menu_order, title') as $p) {
            $out[$p['id']] = $p['title'] . ' (' . page_url($p['slug']) . ')';
        }
        return $out;
    }

    /** Normaliza o slug digitado no painel. */
    public static function normalizeSlug($slug)
    {
        $slug = trim((string) $slug);
        $slug = preg_replace('~^https?://[^/]+~i', '', $slug);
        return slugify($slug);
    }

    /** Rotas reservadas que não podem virar páginas. */
    public static function isReserved($slug)
    {
        $first = explode('/', $slug)[0];
        return in_array($first, ['admin', 'assets', 'uploads', 'whatsapp', 'sitemap.xml', 'robots.txt', 'instalar', 'planos', 'blog', 'contato', 'fonts'], true);
    }
}
