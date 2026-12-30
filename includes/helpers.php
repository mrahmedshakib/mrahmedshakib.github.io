<?php

declare(strict_types=1);

/**
 * Load portfolio configuration once per request/build.
 */
function portfolio(): array
{
    static $data = null;
    if ($data === null) {
        $data = require __DIR__ . '/../config/portfolio.php';
    }
    return $data;
}

/**
 * Check whether we are currently rendering static output for GitHub Pages.
 */
function is_static_build(): bool
{
    return defined('STATIC_BUILD') && STATIC_BUILD === true;
}

/**
 * Escape string safely for HTML output.
 */
function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Compute base URL prefix for local subdirectory hosting (e.g. Laragon) vs root/static.
 */
function base_prefix(): string
{
    if (is_static_build()) {
        return '';
    }
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    return $scriptDir === '/' || $scriptDir === '.' ? '' : rtrim($scriptDir, '/');
}

/**
 * Resolve an asset path consistently across local PHP and static GitHub Pages output.
 */
function asset_url(string $path): string
{
    $clean = ltrim($path, '/');
    return base_prefix() . '/' . $clean;
}

/**
 * Resolve an internal page route consistently across local PHP and static GitHub Pages output.
 */
function page_url(string $route, ?string $slug = null): string
{
    if (is_static_build()) {
        return match ($route) {
            'home' => '/',
            'work' => '/work/',
            'about' => '/about/',
            'contact' => '/contact/',
            'project' => '/work/' . rawurlencode((string) $slug) . '/',
            default => '/',
        };
    }

    $prefix = base_prefix();
    return match ($route) {
        'home' => ($prefix ?: '') . '/',
        'work' => $prefix . '/work.php',
        'about' => $prefix . '/about.php',
        'contact' => $prefix . '/contact.php',
        'project' => $prefix . '/project.php?slug=' . rawurlencode((string) $slug),
        default => ($prefix ?: '') . '/',
    };
}

/**
 * Canonical production URL for SEO metadata and sitemap generation.
 */
function canonical_url(string $path = '/'): string
{
    $prod = rtrim(portfolio()['site']['productionUrl'], '/');
    if ($path === '' || $path === '/') {
        return $prod . '/';
    }
    return $prod . '/' . trim($path, '/') . '/';
}

/**
 * Find a project by slug and return [project, index, nextProject] or null.
 */
function find_project(string $slug): ?array
{
    $projects = portfolio()['projects'];
    foreach ($projects as $i => $project) {
        if ($project['slug'] === $slug) {
            $next = $projects[($i + 1) % count($projects)];
            return [$project, $i + 1, $next];
        }
    }
    return null;
}

/**
 * Look up a human label for a project kind filter id.
 */
function kind_label(string $kind): string
{
    foreach (portfolio()['filters'] as $filter) {
        if ($filter['id'] === $kind) {
            return $filter['label'];
        }
    }
    return ucfirst($kind);
}

/**
 * Render inline SVG icons cleanly without external icon libraries.
 */
function icon(string $name, int $size = 18, string $class = ''): string
{
    $cls = $class !== '' ? ' class="' . e($class) . '"' : '';
    $body = match ($name) {
        'arrow' => '<path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>',
        'arrow-ur' => '<path d="M7 17 17 7M9 7h8v8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>',
        'plus' => '<path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/>',
        'close' => '<path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/>',
        'check' => '<path d="m5 12.5 4.5 4.5L19 7.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>',
        'copy' => '<rect x="9" y="9" width="11" height="11" rx="2" stroke="currentColor" stroke-width="2" fill="none"/><path d="M5 15V6a2 2 0 0 1 2-2h9" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/>',
        'cursor' => '<path d="M4 3l14 7.5-6.2 1.6-2.9 6.2z" fill="currentColor"/>',
        'star' => '<path d="M12 2l2.4 7.6H22l-6 4.6 2.3 7.3L12 17l-6.3 4.5 2.3-7.3-6-4.6h7.6z" fill="currentColor"/>',
        'github' => '<path d="M12 2a10 10 0 0 0-3.16 19.49c.5.09.68-.22.68-.48v-1.7c-2.78.6-3.37-1.18-3.37-1.18-.45-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.61.07-.61 1 .07 1.53 1.03 1.53 1.03.9 1.53 2.35 1.09 2.92.83.09-.65.35-1.09.64-1.34-2.22-.25-4.56-1.11-4.56-4.95 0-1.09.39-1.99 1.03-2.69-.1-.25-.45-1.27.1-2.65 0 0 .84-.27 2.75 1.03A9.6 9.6 0 0 1 12 6.84c.85 0 1.7.11 2.5.33 1.91-1.3 2.75-1.03 2.75-1.03.55 1.38.2 2.4.1 2.65.64.7 1.03 1.6 1.03 2.69 0 3.85-2.34 4.7-4.57 4.94.36.31.68.92.68 1.85v2.74c0 .27.18.58.69.48A10 10 0 0 0 12 2z" fill="currentColor"/>',
        'linkedin' => '<path d="M6.94 8.5H3.56V19.5H6.94V8.5ZM5.25 3.5a1.96 1.96 0 1 0 0 3.92 1.96 1.96 0 0 0 0-3.92ZM20.44 13.02c0-3.19-1.7-4.67-3.97-4.67-1.83 0-2.65 1-3.1 1.71V8.5H10c.04.95 0 11 0 11h3.37v-6.14c0-.33.02-.66.12-.89.26-.66.86-1.34 1.86-1.34 1.32 0 1.84 1 1.84 2.48V19.5h3.37l-.12-6.48Z" fill="currentColor"/>',
        default => '<circle cx="12" cy="12" r="4" fill="currentColor"/>',
    };

    return sprintf(
        '<svg%s width="%d" height="%d" viewBox="0 0 24 24" aria-hidden="true" focusable="false">%s</svg>',
        $cls,
        $size,
        $size,
        $body
    );
}

/**
 * Render the Venn double-circle brand logo.
 */
function render_logo(): string
{
    $p = portfolio()['profile'];
    $href = e(page_url('home'));
    $aria = e($p['name'] . ', home');
    $first = e($p['first']);
    $last = e($p['last']);
    return <<<HTML
<a class="logo" href="{$href}" aria-label="{$aria}" data-edit="btn">
    <span class="logo__mark" aria-hidden="true"><i></i><i></i></span>
    <span class="logo__word">{$first} <span class="logo__last">{$last}</span><span class="logo__dot">.</span></span>
</a>
HTML;
}

/**
 * Render section eyebrow label: `// text` with optional numbered badge.
 */
function render_label(string $text, ?string $n = null): string
{
    $numHtml = $n !== null ? '<span class="label__n">' . e($n) . '</span>' : '';
    return '<p class="label">' . $numHtml . '<span class="label__slash" aria-hidden="true">//</span>' . e($text) . '</p>';
}

/**
 * Render magnetic pill button or link.
 */
function render_button(array $opts): string
{
    $label = e($opts['label'] ?? '');
    $variant = ($opts['variant'] ?? 'solid') === 'ghost' ? 'btn--ghost' : 'btn--solid';
    $iconName = $opts['icon'] ?? 'arrow';
    $cursor = isset($opts['cursor']) ? ' data-cursor="' . e($opts['cursor']) . '"' : '';
    $extra = $opts['attrs'] ?? '';
    $icoHtml = $iconName !== '' ? '<span class="btn__ico" aria-hidden="true">' . icon($iconName, 16) . '</span>' : '';
    $inner = '<span class="btn__inner" data-mag-inner><span class="btn__roll"><span>' . $label . '</span><span aria-hidden="true">' . $label . '</span></span>' . $icoHtml . '</span>';

    if (isset($opts['href'])) {
        $href = e($opts['href']);
        return '<a class="btn ' . $variant . '" href="' . $href . '" data-mag' . $cursor . ' ' . $extra . '>' . $inner . '</a>';
    }

    $type = e($opts['type'] ?? 'button');
    return '<button class="btn ' . $variant . '" type="' . $type . '" data-mag' . $cursor . ' ' . $extra . '>' . $inner . '</button>';
}
