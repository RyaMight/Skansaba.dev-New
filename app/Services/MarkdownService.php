<?php

namespace App\Services;

use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\Strikethrough\StrikethroughExtension;
use League\CommonMark\Extension\Table\TableExtension;
use League\CommonMark\Extension\TaskList\TaskListExtension;
use League\CommonMark\MarkdownConverter;

class MarkdownService
{
    protected MarkdownConverter $converter;

    /**
     * Separate converter for user READMEs that allows raw HTML blocks
     * (GitHub-style snippets like <p align="center"><img ...></p>).
     * Output is still sanitized afterwards.
     */
    protected MarkdownConverter $readmeConverter;

    protected array $allowedTags = [
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'p', 'br',
        'strong', 'em', 'u', 's', 'del',
        'ul', 'ol', 'li',
        'blockquote',
        'a',
        'table', 'thead', 'tbody', 'tr', 'th', 'td',
        'hr',
        'code', 'pre',
    ];

    /**
     * Extended whitelist for user README profiles (GitHub-style snippets).
     * img src is restricted to http(s) only via sanitize().
     */
    protected array $readmeAllowedTags = [
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'p', 'br',
        'strong', 'em', 'u', 's', 'del',
        'ul', 'ol', 'li',
        'blockquote',
        'a',
        'img',
        'div', 'span',
        'table', 'thead', 'tbody', 'tr', 'th', 'td',
        'hr',
        'code', 'pre', 'kbd', 'sub', 'sup',
    ];

    public function __construct()
    {
        // Converter utama: raw HTML di-strip (konten institusional, aman secara default)
        $config = [
            'html_input' => 'strip',           // Strip all raw HTML
            'allow_unsafe_links' => false,     // Block javascript: and data: URLs
            'max_nesting_level' => 10,         // Prevent deeply nested structures
        ];

        $environment = new Environment($config);
        $environment->addExtension(new CommonMarkCoreExtension);
        $environment->addExtension(new TableExtension);
        $environment->addExtension(new StrikethroughExtension);
        $environment->addExtension(new TaskListExtension);

        $this->converter = new MarkdownConverter($environment);

        // Converter kedua khusus README: raw HTML diizinkan lalu disanitasi manual.
        $readmeEnvironment = new Environment([
            'html_input' => 'allow',       // Keep raw HTML (sanitized later in sanitize())
            'allow_unsafe_links' => false,
            'max_nesting_level' => 10,
        ]);
        $readmeEnvironment->addExtension(new CommonMarkCoreExtension);
        $readmeEnvironment->addExtension(new TableExtension);
        $readmeEnvironment->addExtension(new StrikethroughExtension);
        $readmeEnvironment->addExtension(new TaskListExtension);

        $this->readmeConverter = new MarkdownConverter($readmeEnvironment);
    }

    /**
     * Parse markdown to safe HTML for institutional content
     */
    public function parse(?string $markdown, array $options = []): string
    {
        if (empty($markdown)) {
            return '';
        }

        // Convert markdown to HTML
        $html = (string) $this->converter->convert($markdown);

        // Additional sanitization
        $html = $this->sanitize($html);

        // Apply institutional styling classes if requested
        if ($options['style'] ?? true) {
            $html = $this->applyInstitutionalStyling($html);
        }

        return $html;
    }

    /**
     * Parse markdown for kurikulum (curriculum) content
     */
    public function parseKurikulum(?string $markdown): string
    {
        return $this->parse($markdown, ['style' => true]);
    }

    /**
     * Parse markdown for dokumen (document) content
     */
    public function parseDokumen(?string $markdown): string
    {
        return $this->parse($markdown, ['style' => true]);
    }

    /**
     * Parse markdown for deskripsi (description) content
     */
    public function parseDeskripsi(?string $markdown): string
    {
        return $this->parse($markdown, ['style' => true]);
    }

    /**
     * Parse markdown for user README profiles (ala GitHub profile README).
     *
     * Allows safe raw HTML commonly used in GitHub READMEs — <p align>, <a>, <img> —
     * while still sanitizing scripts, event handlers, and dangerous URLs.
     */
    public function parseReadme(?string $markdown): string
    {
        if (empty($markdown)) {
            return '';
        }

        // Allow raw HTML to pass through so GitHub-style snippets (img with align, etc.) work
        $html = (string) $this->readmeConverter->convert($markdown);

        // Sanitize with extended tag whitelist (img, div, span, table alignment helpers)
        $html = $this->sanitize($html, $this->readmeAllowedTags);

        // Keep alignment attributes used by GitHub-style README snippets (<p align="center">)
        $html = $this->restoreAlignmentAttributes($html);

        // Apply the same Tailwind classes to markdown-rendered elements so the
        // README matches the institutional look (raw HTML blocks like
        // <p align="center"> are untouched because replacements match exact tags)
        $html = $this->applyInstitutionalStyling($html);

        return $html;
    }

    /**
     * Ensure align="..." attributes survive sanitization on block elements.
     * Only the literal values center|left|right are allowed, so this is safe.
     * If the attribute already exists (kept by strip_tags), leave it; otherwise add it back
     * from a marker captured before sanitization.
     */
    protected function restoreAlignmentAttributes(string $html): string
    {
        // Deduplicate any accidental double align attributes
        return preg_replace_callback(
            '/<(p|div|h1|h2|h3|h4|h5|h6|table|td|th|tr)\b([^>]*)>/i',
            function ($m) {
                $tag = strtolower($m[1]);
                $attrs = $m[2];

                if (preg_match_all('/align\s*=\s*["\']?(center|left|right)["\']?/i', $attrs, $am, PREG_SET_ORDER)) {
                    $value = strtolower($am[0][1]);
                    // Remove all align occurrences, then add exactly one
                    $cleaned = preg_replace('/\s*align\s*=\s*["\']?(center|left|right)["\']?/i', '', $attrs);

                    return '<'.$tag.' align="'.$value.'"'.rtrim($cleaned).'>';
                }

                return $m[0];
            },
            $html
        );
    }

    /**
     * Sanitize HTML output using a strict DOMDocument allowlist.
     * Blocks scripts, unquoted/quoted event handlers, inline styles, dangerous tags,
     * and non-http(s) URLs (including HTML-entity obfuscated javascript:/data:/vbscript:).
     *
     * @param  array<int, string>|null  $allowedTags  null = default institutional whitelist
     */
    protected function sanitize(string $html, ?array $allowedTags = null): string
    {
        if (trim($html) === '') {
            return '';
        }

        $allowedTags = array_map('strtolower', $allowedTags ?? $this->allowedTags);

        $forbiddenSubtreeTags = [
            'script', 'style', 'iframe', 'object', 'embed', 'applet',
            'form', 'input', 'button', 'textarea', 'select', 'option',
            'svg', 'math', 'meta', 'link', 'base', 'template', 'noscript',
        ];

        $dom = new \DOMDocument('1.0', 'UTF-8');
        $previousErrors = libxml_use_internal_errors(true);

        $wrapped = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="__md_root">'.$html.'</div></body></html>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrors);

        $root = $dom->getElementById('__md_root');
        if (! $root) {
            return '';
        }

        $this->sanitizeNode($root, $allowedTags, $forbiddenSubtreeTags);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return $output;
    }

    /**
     * Recursively sanitize DOM nodes in place.
     *
     * @param  list<string>  $allowedTags
     * @param  list<string>  $forbiddenSubtreeTags
     */
    protected function sanitizeNode(\DOMNode $node, array $allowedTags, array $forbiddenSubtreeTags): void
    {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child instanceof \DOMComment) {
                $node->removeChild($child);

                continue;
            }

            if (! ($child instanceof \DOMElement)) {
                continue;
            }

            $tag = strtolower($child->tagName);

            // Hapus seluruh subtree untuk tag berbahaya (script, style, svg, iframe, dll.)
            if (in_array($tag, $forbiddenSubtreeTags, true)) {
                $node->removeChild($child);

                continue;
            }

            // Sanitasi anak terlebih dahulu
            $this->sanitizeNode($child, $allowedTags, $forbiddenSubtreeTags);

            // Jika tag tidak ada di whitelist, unwrap (pertahankan konten teks/anak aman)
            if (! in_array($tag, $allowedTags, true)) {
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);

                continue;
            }

            // Sanitasi atribut sesuai allowlist per tag
            $this->sanitizeElementAttributes($child, $tag);
        }
    }

    /**
     * Filter attributes of an allowed DOM element strictly by allowlist.
     */
    protected function sanitizeElementAttributes(\DOMElement $element, string $tag): void
    {
        $allowedAttributes = match ($tag) {
            'a' => ['href', 'title', 'target', 'rel'],
            'img' => ['src', 'alt', 'title', 'width', 'height', 'align', 'loading'],
            'p', 'div', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'table', 'tr' => ['align'],
            'td', 'th' => ['align', 'colspan', 'rowspan'],
            'code' => ['class'],
            default => [],
        };

        $toRemove = [];
        foreach ($element->attributes as $attr) {
            $attrName = strtolower($attr->name);
            if (! in_array($attrName, $allowedAttributes, true)) {
                $toRemove[] = $attr->name;
            }
        }

        foreach ($toRemove as $name) {
            $element->removeAttribute($name);
        }

        if ($tag === 'a') {
            if ($element->hasAttribute('href')) {
                $href = $this->sanitizeUrl($element->getAttribute('href'), allowMailto: true, allowFragment: true);
                if ($href === null) {
                    $element->setAttribute('href', '#');
                } else {
                    $element->setAttribute('href', $href);
                }
            }

            if ($element->hasAttribute('target')) {
                $target = strtolower(trim($element->getAttribute('target')));
                if ($target === '_blank') {
                    $element->setAttribute('target', '_blank');
                    $element->setAttribute('rel', 'noopener noreferrer');
                } else {
                    $element->removeAttribute('target');
                    $element->removeAttribute('rel');
                }
            }
        }

        if ($tag === 'img') {
            if ($element->hasAttribute('src')) {
                $src = $this->sanitizeUrl($element->getAttribute('src'), allowMailto: false, allowFragment: false);
                if ($src === null) {
                    $element->setAttribute('src', '');
                } else {
                    $element->setAttribute('src', $src);
                }
            }

            foreach (['width', 'height'] as $dim) {
                if ($element->hasAttribute($dim)) {
                    $val = trim($element->getAttribute($dim));
                    if (! preg_match('/^\d{1,4}(?:%|px)?$/i', $val)) {
                        $element->removeAttribute($dim);
                    }
                }
            }

            $element->setAttribute('loading', 'lazy');
        }

        if ($element->hasAttribute('align')) {
            $align = strtolower(trim($element->getAttribute('align')));
            if (! in_array($align, ['left', 'center', 'right'], true)) {
                $element->removeAttribute('align');
            } else {
                $element->setAttribute('align', $align);
            }
        }

        foreach (['colspan', 'rowspan'] as $span) {
            if ($element->hasAttribute($span) && ! ctype_digit(trim($element->getAttribute($span)))) {
                $element->removeAttribute($span);
            }
        }

        if ($tag === 'code' && $element->hasAttribute('class')) {
            $class = trim($element->getAttribute('class'));
            if (! preg_match('/^language-[a-z0-9_-]{1,30}$/i', $class)) {
                $element->removeAttribute('class');
            }
        }
    }

    /**
     * Validate URL scheme after stripping whitespace, control characters, and entities.
     */
    protected function sanitizeUrl(string $rawUrl, bool $allowMailto = false, bool $allowFragment = false): ?string
    {
        $decoded = html_entity_decode($rawUrl, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        // Hapus karakter kontrol dan whitespace tersembunyi (mis. java\tscript:)
        $compact = preg_replace('/[\x00-\x20\x7F]+/', '', trim($decoded));

        if ($compact === null || $compact === '') {
            return null;
        }

        if ($allowFragment && str_starts_with($compact, '#')) {
            return trim($decoded);
        }

        // Relative path aman (/profil/..., bukan protocol-relative //evil.com)
        if (str_starts_with($compact, '/') && ! str_starts_with($compact, '//')) {
            return trim($decoded);
        }

        $scheme = strtolower((string) parse_url($compact, PHP_URL_SCHEME));
        $allowedSchemes = ['http', 'https'];
        if ($allowMailto) {
            $allowedSchemes[] = 'mailto';
        }

        if ($scheme === '' || ! in_array($scheme, $allowedSchemes, true)) {
            return null;
        }

        return trim($decoded);
    }

    /**
     * Apply institutional styling classes to HTML elements
     */
    protected function applyInstitutionalStyling(string $html): string
    {
        // Add Tailwind classes for institutional formal styling
        $replacements = [
            // Headings
            '<h1>' => '<h1 class="text-3xl font-bold text-gray-900 mb-4 mt-6">',
            '<h2>' => '<h2 class="text-2xl font-bold text-gray-800 mb-3 mt-5">',
            '<h3>' => '<h3 class="text-xl font-semibold text-gray-800 mb-3 mt-4">',
            '<h4>' => '<h4 class="text-lg font-semibold text-gray-700 mb-2 mt-3">',
            '<h5>' => '<h5 class="text-base font-semibold text-gray-700 mb-2 mt-3">',
            '<h6>' => '<h6 class="text-sm font-semibold text-gray-600 mb-2 mt-2">',

            // Paragraphs
            '<p>' => '<p class="text-gray-700 leading-relaxed mb-4">',

            // Lists
            '<ul>' => '<ul class="list-disc list-inside space-y-2 mb-4 text-gray-700">',
            '<ol>' => '<ol class="list-decimal list-inside space-y-2 mb-4 text-gray-700">',
            '<li>' => '<li class="ml-4">',

            // Blockquote
            '<blockquote>' => '<blockquote class="border-l-4 border-blue-600 pl-4 py-2 mb-4 italic text-gray-600 bg-gray-50">',

            // Links
            '<a ' => '<a class="text-blue-700 hover:text-blue-900 underline font-medium" ',

            // Tables
            '<table>' => '<table class="min-w-full border-collapse border border-gray-300 mb-4">',
            '<thead>' => '<thead class="bg-gray-100">',
            '<th>' => '<th class="border border-gray-300 px-4 py-2 text-left font-semibold text-gray-800">',
            '<td>' => '<td class="border border-gray-300 px-4 py-2 text-gray-700">',

            // Code
            '<code>' => '<code class="bg-gray-100 text-red-600 px-1 rounded text-sm font-mono">',
            '<pre>' => '<pre class="bg-gray-100 p-4 rounded-lg overflow-x-auto mb-4"><code class="text-sm font-mono text-gray-800">',
            '</pre>' => '</code></pre>',

            // Horizontal rule
            '<hr>' => '<hr class="my-6 border-gray-300">',
            '<hr/>' => '<hr class="my-6 border-gray-300"/>',
        ];

        foreach ($replacements as $search => $replace) {
            $html = str_replace($search, $replace, $html);
        }

        return $html;
    }

    /**
     * Convert HTML back to markdown (for editing)
     */
    public function toMarkdown(string $html): string
    {
        // Strip styling classes before conversion
        $html = preg_replace('/\s*class\s*=\s*["\'][^"\']*["\']/i', '', $html);

        // Basic HTML to markdown conversion
        $markdown = $html;

        // This is a simple implementation
        // For complex HTML to Markdown, consider using league/html-to-markdown
        return $markdown;
    }

    /**
     * Validate markdown content
     */
    public function isValid(?string $markdown): bool
    {
        if (empty($markdown)) {
            return true;
        }

        try {
            $this->converter->convert($markdown);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get allowed HTML tags
     */
    public function getAllowedTags(): array
    {
        return $this->allowedTags;
    }

    /**
     * Normalize markdown content before saving
     * MANDATORY: Call this method before saving markdown to database in all CRUD forms
     *
     * @return string Normalized markdown
     */
    public function normalize(?string $markdown): string
    {
        if (empty($markdown)) {
            return '';
        }

        $normalized = $markdown;

        // 1. Remove empty bold/italic markers
        $normalized = preg_replace('/\*\*\s*\*\*/', '', $normalized);
        $normalized = preg_replace('/__\s*__/', '', $normalized);
        $normalized = preg_replace('/\*\s*\*(?!\*)/', '', $normalized);
        $normalized = preg_replace('/_\s*_(?!_)/', '', $normalized);

        // 2. Fix broken image syntax ![image](url) - remove if incomplete
        $normalized = preg_replace('/!\[image\]\(url\)/', '', $normalized);
        $normalized = preg_replace('/!\[\]\([^)]*\)/', '', $normalized);
        $normalized = preg_replace('/!\[[^\]]*\]\(\s*\)/', '', $normalized);

        // 3. Normalize heading spacing (# heading)
        $normalized = preg_replace('/#+(\S)/', '# $1', $normalized); // Add space after #
        $normalized = preg_replace('/^(#{1,6})\s+/m', '$1 ', $normalized); // Single space only

        // 4. Normalize list spacing
        $normalized = preg_replace('/^([*+-])([^\s])/', '$1 $2', $normalized); // Add space after bullet
        $normalized = preg_replace('/^(\d+\.)([^\s])/', '$1 $2', $normalized); // Add space after number

        // 5. Remove excessive blank lines (max 2 consecutive)
        $normalized = preg_replace('/\n{3,}/', "\n\n", $normalized);

        // 6. Trim each line
        $lines = explode("\n", $normalized);
        $lines = array_map('rtrim', $lines);
        $normalized = implode("\n", $lines);

        // 7. Remove trailing whitespace at end of document
        $normalized = rtrim($normalized);

        // 8. Ensure single newline at end of document
        $normalized = $normalized."\n";

        return $normalized;
    }

    /**
     * Extract plain text from markdown (no HTML)
     *
     * @param  int|null  $limit  Character limit
     */
    public function toPlainText(?string $markdown, ?int $limit = null): string
    {
        if (empty($markdown)) {
            return '';
        }

        // Convert to HTML first
        $html = (string) $this->converter->convert($markdown);

        // Strip all tags
        $text = strip_tags($html);

        // Remove extra whitespace
        $text = preg_replace('/\s+/', ' ', $text);
        $text = trim($text);

        // Apply character limit if specified
        if ($limit && strlen($text) > $limit) {
            $text = substr($text, 0, $limit).'...';
        }

        return $text;
    }

    /**
     * Generate excerpt from markdown
     *
     * @param  int  $words  Word limit (default: 30)
     */
    public function excerpt(?string $markdown, int $words = 30): string
    {
        if (empty($markdown)) {
            return '';
        }

        $plainText = $this->toPlainText($markdown);
        $wordsArray = explode(' ', $plainText);

        if (count($wordsArray) <= $words) {
            return $plainText;
        }

        return implode(' ', array_slice($wordsArray, 0, $words)).'...';
    }
}
