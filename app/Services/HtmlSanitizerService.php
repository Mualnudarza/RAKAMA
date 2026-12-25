<?php

declare(strict_types=1);

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;

final class HtmlSanitizerService
{
    /**
     * @var list<string>
     */
    private const ALLOWED_TAGS = [
        'p',
        'h2',
        'h3',
        'h4',
        'ul',
        'ol',
        'li',
        'a',
        'strong',
        'em',
        'blockquote',
        'br',
        'img',
        'table',
        'thead',
        'tbody',
        'tr',
        'th',
        'td',
    ];

    /**
     * Tags whose entire subtree must be dropped without unwrapping.
     *
     * @var list<string>
     */
    private const DROP_CONTENT_TAGS = [
        'script',
        'style',
        'iframe',
        'object',
        'embed',
        'applet',
        'form',
        'input',
        'button',
        'textarea',
        'select',
        'link',
        'meta',
        'base',
        'svg',
        'math',
        'template',
        'noscript',
    ];

    /**
     * @var array<string, list<string>>
     */
    private const ALLOWED_ATTRIBUTES = [
        'h2' => ['id'],
        'h3' => ['id'],
        'h4' => ['id'],
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height', 'loading'],
        'th' => ['colspan', 'rowspan', 'scope'],
        'td' => ['colspan', 'rowspan', 'scope'],
    ];

    /**
     * Sanitize rich-text HTML against a strict allowlist of tags, attributes, and URL schemes.
     */
    public function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $previousErrors = libxml_use_internal_errors(true);

        try {
            $dom = new DOMDocument('1.0', 'UTF-8');
            $wrapped = '<?xml encoding="UTF-8"><div id="rakama-sanitizer-root">'.$html.'</div>';

            $dom->loadHTML(
                $wrapped,
                LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET | LIBXML_COMPACT
            );

            $root = null;
            foreach ($dom->getElementsByTagName('div') as $div) {
                if ($div->getAttribute('id') === 'rakama-sanitizer-root') {
                    $root = $div;
                    break;
                }
            }

            if (! $root instanceof DOMElement) {
                return '';
            }

            $this->sanitizeChildren($root);

            $output = '';
            foreach ($root->childNodes as $child) {
                $output .= (string) $dom->saveHTML($child);
            }

            return trim($output);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrors);
        }
    }

    private function sanitizeChildren(DOMNode $parent): void
    {
        // Copy to array first because DOM childNodes is a live list.
        $children = iterator_to_array($parent->childNodes);

        foreach ($children as $node) {
            if ($node->nodeType === XML_COMMENT_NODE) {
                $parent->removeChild($node);

                continue;
            }

            if ($node->nodeType === XML_TEXT_NODE) {
                continue;
            }

            if (! $node instanceof DOMElement) {
                $parent->removeChild($node);

                continue;
            }

            $tag = strtolower($node->tagName);

            if (in_array($tag, self::DROP_CONTENT_TAGS, true)) {
                $parent->removeChild($node);

                continue;
            }

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                $this->sanitizeChildren($node);
                while ($node->firstChild !== null) {
                    $parent->insertBefore($node->firstChild, $node);
                }
                $parent->removeChild($node);

                continue;
            }

            $this->sanitizeAttributes($node, $tag);
            $this->sanitizeChildren($node);
        }
    }

    private function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $allowed = self::ALLOWED_ATTRIBUTES[$tag] ?? [];
        $attributeNames = [];

        foreach ($element->attributes as $attribute) {
            $attributeNames[] = $attribute->name;
        }

        foreach ($attributeNames as $name) {
            $lower = strtolower($name);

            if (str_starts_with($lower, 'on') || ! in_array($lower, $allowed, true)) {
                $element->removeAttribute($name);

                continue;
            }

            $value = trim($element->getAttribute($name));

            if ($lower === 'id') {
                if (preg_match('/^[a-zA-Z0-9][a-zA-Z0-9_-]{0,63}$/', $value) !== 1) {
                    $element->removeAttribute($name);
                }

                continue;
            }

            if ($tag === 'a' && $lower === 'href') {
                if (! $this->isSafeUrl($value, ['http', 'https', 'mailto', 'tel'])) {
                    $element->removeAttribute($name);
                }

                continue;
            }

            if ($tag === 'img' && $lower === 'src') {
                if (! $this->isSafeUrl($value, ['http', 'https'])) {
                    $element->removeAttribute($name);
                }

                continue;
            }

            if ($tag === 'a' && $lower === 'target') {
                if ($value !== '_blank' && $value !== '_self') {
                    $element->removeAttribute($name);
                }

                continue;
            }

            if ($tag === 'img' && $lower === 'loading') {
                if ($value !== 'lazy' && $value !== 'eager') {
                    $element->removeAttribute($name);
                }

                continue;
            }

            if (in_array($lower, ['colspan', 'rowspan', 'width', 'height'], true)) {
                if (! ctype_digit($value) || (int) $value < 1) {
                    $element->removeAttribute($name);
                }

                continue;
            }

            if ($lower === 'scope' && ! in_array($value, ['col', 'row', 'colgroup', 'rowgroup'], true)) {
                $element->removeAttribute($name);
            }
        }

        if ($tag === 'a' && $element->getAttribute('target') === '_blank') {
            $element->setAttribute('rel', 'noopener noreferrer');
        }
    }

    /**
     * @param  list<string>  $allowedSchemes
     */
    private function isSafeUrl(string $url, array $allowedSchemes): bool
    {
        if ($url === '') {
            return false;
        }

        // Remove ASCII control characters and whitespace before scheme inspection.
        $normalized = (string) preg_replace('/[\x00-\x20\x7f]+/', '', $url);

        if (str_starts_with($normalized, '/') && ! str_starts_with($normalized, '//')) {
            return true;
        }

        if (str_starts_with($normalized, '#')) {
            return true;
        }

        $schemePosition = strpos($normalized, ':');
        if ($schemePosition === false) {
            // Reject protocol-relative URLs; disallow ambiguous bare paths without leading slash.
            return false;
        }

        $scheme = strtolower(substr($normalized, 0, $schemePosition));

        return in_array($scheme, $allowedSchemes, true);
    }
}
