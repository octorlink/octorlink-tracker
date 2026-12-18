<?php
/**
 * Página do site. A ordem e a exibição das seções são controladas
 * pelos campos "mostrar ..." de cada página no painel.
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

if ($tpl === 'home') {
    echo $s('intro');
    if ($page['show_features']) echo $s('features');
    echo $s('vehicles');
    if ($page['show_plans']) echo $s('plans');
    if ($page['show_app']) echo $s('app');
    if ($page['show_how']) echo $s('how');
} else {
    echo $s('body');
    if ($page['show_plans']) echo $s('plans');
    if ($page['show_features']) echo $s('features');
    if ($page['show_app']) echo $s('app');
    if ($page['show_how']) echo $s('how');
}
if ($page['show_testimonials'] && $testimonials) echo $s('testimonials');
if ($page['show_faq'] && $faqs) echo $s('faq');
if ($page['show_coverage']) echo $s('coverage');
echo $s('cta');
