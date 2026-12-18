<?php
/**
 * Página do site. A ordem segue o modelo comercial definido para o OctorLink Tracker;
 * a exibição de cada bloco é controlada pelos campos "mostrar ..." de cada página no painel.
 */
$s = function ($name, $extra = []) use ($page, $plans, $features, $faqs, $testimonials, $banners, $isHome, $planFilter) {
    return App\Core\View::fetch('site/sections/' . $name, array_merge(compact('page', 'plans', 'features', 'faqs', 'testimonials', 'banners', 'isHome', 'planFilter'), $extra));
};
$tpl = $page['template'];

echo $s('hero');

if ($tpl === 'simple') {
    echo $s('body');
    return;
}

echo $tpl === 'home' ? $s('intro') : $s('body');
if ($page['show_features'] || $page['show_app']) echo $s('panel');
if ($tpl === 'home') echo $s('strip');
if ($page['show_plans']) echo $s('plans');
if ($page['show_how']) echo $s('how');
if ($page['show_features']) echo $s('why');
if ($page['show_testimonials'] && $testimonials) echo $s('testimonials');
echo $s('cta');
if ($page['show_coverage']) echo $s('coverage');
if ($page['show_faq'] && $faqs) echo $s('faq');
echo $s('contact');
