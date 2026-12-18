<?php
namespace App\Core;

/**
 * Higieniza HTML do conteúdo das páginas (lista de permissões).
 * Mantém só tags de formatação seguras e remove scripts, eventos e estilos.
 */
class Sanitizer
{
    private static $allowedTags = [
        'p' => [], 'br' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [],
        'h2' => ['id'], 'h3' => ['id'], 'h4' => ['id'],
        'ul' => [], 'ol' => [], 'li' => [], 'blockquote' => [],
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'width', 'height', 'loading'],
        'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [], 'th' => [], 'td' => [],
        'figure' => [], 'figcaption' => [], 'span' => [], 'div' => [], 'hr' => [],
    ];

    public static function html($html)
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }
        if (!class_exists('DOMDocument')) {
            return nl2br(e(strip_tags($html)));
        }
        $doc = new \DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="__root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        $root = $doc->getElementById('__root');
        if (!$root) {
            return '';
        }
        self::clean($root);
        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }
        return trim($out);
    }

    private static function clean(\DOMNode $node)
    {
        $children = [];
        foreach ($node->childNodes as $c) {
            $children[] = $c;
        }
        foreach ($children as $child) {
            if ($child instanceof \DOMElement) {
                $tag = strtolower($child->tagName);
                if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'link', 'meta', 'base', 'svg', 'math'], true)) {
                    $node->removeChild($child);
                    continue;
                }
                if (!isset(self::$allowedTags[$tag])) {
                    // Mantém o texto interno, remove a tag
                    self::clean($child);
                    while ($child->firstChild) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);
                    continue;
                }
                $allowedAttrs = self::$allowedTags[$tag];
                $attrs = [];
                foreach ($child->attributes as $a) {
                    $attrs[] = $a->name;
                }
                foreach ($attrs as $name) {
                    $lname = strtolower($name);
                    if (!in_array($lname, $allowedAttrs, true)) {
                        $child->removeAttribute($name);
                        continue;
                    }
                    if ($lname === 'href' || $lname === 'src') {
                        $v = trim($child->getAttribute($name));
                        if (!self::safeUrl($v)) {
                            $child->removeAttribute($name);
                        }
                    }
                }
                if ($tag === 'a' && $child->getAttribute('target') === '_blank') {
                    $child->setAttribute('rel', 'noopener');
                }
                self::clean($child);
            } elseif ($child instanceof \DOMComment) {
                $node->removeChild($child);
            }
        }
    }

    public static function safeUrl($url)
    {
        $url = trim((string) $url);
        if ($url === '') {
            return false;
        }
        if ($url[0] === '/' || $url[0] === '#') {
            return substr($url, 0, 2) !== '//';
        }
        return (bool) preg_match('~^(https?://|mailto:|tel:)~i', $url);
    }
}
