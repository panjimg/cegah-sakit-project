<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;
use RuntimeException;

class HtmlContentSanitizer
{
    private const ALLOWED_TAGS = [
        'a', 'blockquote', 'br', 'div', 'em', 'h2', 'h3', 'li', 'ol', 'p', 'strong', 'ul',
    ];

    private const DROP_CONTENT_TAGS = [
        'embed', 'iframe', 'math', 'object', 'script', 'style', 'svg', 'template',
    ];

    public function clean(string $html): string
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $previousErrorMode = libxml_use_internal_errors(true);

        try {
            $loaded = $document->loadHTML(
                '<!doctype html><html><body><div id="rich-content">'.$html.'</div></body></html>',
                LIBXML_NONET | LIBXML_HTML_NODEFDTD
            );
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorMode);
        }

        if (! $loaded) {
            throw new RuntimeException('Konten artikel tidak dapat diproses dengan aman.');
        }

        $container = $document->getElementById('rich-content');

        if (! $container) {
            throw new RuntimeException('Konten artikel tidak dapat diproses dengan aman.');
        }

        $this->sanitizeChildren($container);

        $cleanHtml = '';
        foreach ($container->childNodes as $child) {
            $cleanHtml .= $document->saveHTML($child);
        }

        return $cleanHtml;
    }

    private function sanitizeChildren(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, self::DROP_CONTENT_TAGS, true)) {
                $parent->removeChild($child);
                continue;
            }

            $this->sanitizeChildren($child);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                while ($child->firstChild) {
                    $parent->insertBefore($child->firstChild, $child);
                }

                $parent->removeChild($child);
                continue;
            }

            $href = $tag === 'a' ? $child->getAttribute('href') : null;

            while ($child->attributes->length > 0) {
                $child->removeAttributeNode($child->attributes->item(0));
            }

            if ($href !== null && $this->isSafeLink($href)) {
                $child->setAttribute('href', $href);
            }
        }
    }

    private function isSafeLink(string $href): bool
    {
        $href = trim($href);

        if (str_starts_with($href, '#') || (str_starts_with($href, '/') && ! str_starts_with($href, '//'))) {
            return true;
        }

        return in_array(parse_url($href, PHP_URL_SCHEME), ['http', 'https', 'mailto'], true);
    }
}
