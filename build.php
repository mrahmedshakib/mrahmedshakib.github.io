<?php

declare(strict_types=1);

/**
 * Static Site Builder for Imtiaz Ahmed Portfolio
 * Generates a pure HTML/CSS/JS GitHub Pages bundle inside dist/.
 *
 * Usage:
 *   php build.php
 */

const STATIC_BUILD = true;

$root = __DIR__;
$dist = $root . '/dist';

require_once $root . '/includes/helpers.php';

$data = portfolio();
$baseUrl = rtrim($data['site']['productionUrl'], '/');

function remove_directory(string $dir): void
{
    if (! is_dir($dir)) {
        return;
    }
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($items as $item) {
        if ($item->isDir()) {
            rmdir($item->getPathname());
        } else {
            unlink($item->getPathname());
        }
    }
    rmdir($dir);
}

function copy_directory(string $src, string $dst): void
{
    if (! is_dir($dst)) {
        mkdir($dst, 0755, true);
    }
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($items as $item) {
        $target = $dst . '/' . substr(str_replace('\\', '/', $item->getPathname()), strlen(str_replace('\\', '/', $src)) + 1);
        if ($item->isDir()) {
            if (! is_dir($target)) {
                mkdir($target, 0755, true);
            }
        } else {
            copy($item->getPathname(), $target);
        }
    }
}

function render_template(string $templateFile, array $vars = []): string
{
    extract($vars, EXTR_SKIP);
    ob_start();
    try {
        require $templateFile;
        return (string) ob_get_clean();
    } catch (Throwable $e) {
        ob_end_clean();
        throw $e;
    }
}

function write_page(string $dist, string $relativeFile, string $html): void
{
    $target = $dist . '/' . ltrim($relativeFile, '/');
    $dir = dirname($target);
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    file_put_contents($target, $html);
}

// 1. Clean and prepare dist/
remove_directory($dist);
mkdir($dist, 0755, true);

// 2. Render all HTML pages
$sitemapEntries = [];

$staticPages = [
    ['file' => 'index.php', 'out' => 'index.html', 'path' => '/', 'priority' => '1.0'],
    ['file' => 'work.php', 'out' => 'work/index.html', 'path' => '/work/', 'priority' => '0.8'],
    ['file' => 'about.php', 'out' => 'about/index.html', 'path' => '/about/', 'priority' => '0.8'],
    ['file' => 'contact.php', 'out' => 'contact/index.html', 'path' => '/contact/', 'priority' => '0.8'],
    ['file' => '404.php', 'out' => '404.html', 'path' => null, 'priority' => null],
];

foreach ($staticPages as $page) {
    $html = render_template($root . '/' . $page['file']);
    write_page($dist, $page['out'], $html);
    echo "Built {$page['out']}\n";
    if ($page['path'] !== null) {
        $sitemapEntries[] = [
            'loc' => canonical_url($page['path']),
            'priority' => $page['priority'],
        ];
    }
}

foreach ($data['projects'] as $project) {
    $slug = $project['slug'];
    $out = "work/{$slug}/index.html";
    $html = render_template($root . '/project.php', ['projectSlug' => $slug]);
    write_page($dist, $out, $html);
    echo "Built {$out}\n";
    $sitemapEntries[] = [
        'loc' => canonical_url("/work/{$slug}/"),
        'priority' => '0.7',
    ];
}

// 3. Copy static assets
copy_directory($root . '/assets', $dist . '/assets');
echo "Copied assets/\n";

// 4. Generate sitemap.xml, robots.txt, and .nojekyll
$lastmod = date('Y-m-d');
$xml = [
    '<?xml version="1.0" encoding="UTF-8"?>',
    '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
];
foreach ($sitemapEntries as $entry) {
    $xml[] = '  <url>';
    $xml[] = '    <loc>' . htmlspecialchars($entry['loc'], ENT_XML1) . '</loc>';
    $xml[] = '    <lastmod>' . $lastmod . '</lastmod>';
    $xml[] = '    <priority>' . $entry['priority'] . '</priority>';
    $xml[] = '  </url>';
}
$xml[] = '</urlset>';
file_put_contents($dist . '/sitemap.xml', implode("\n", $xml) . "\n");
file_put_contents($dist . '/robots.txt', "User-agent: *\nAllow: /\n\nSitemap: {$baseUrl}/sitemap.xml\n");
file_put_contents($dist . '/.nojekyll', '');

// 5. Validate generated static site
$errors = [];

foreach (['index.html', '404.html', 'work/index.html', 'about/index.html', 'contact/index.html', 'sitemap.xml', 'robots.txt', '.nojekyll'] as $req) {
    if (! is_file($dist . '/' . $req)) {
        $errors[] = "Missing required output file: {$req}";
    }
}

$htmlCount = 0;
$assetCount = 0;
$linkCount = 0;

$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dist, FilesystemIterator::SKIP_DOTS));
foreach ($it as $file) {
    if (! $file->isFile()) {
        continue;
    }
    $path = str_replace('\\', '/', $file->getPathname());
    $rel = substr($path, strlen(str_replace('\\', '/', $dist)) + 1);
    $ext = strtolower($file->getExtension());

    if ($ext === 'php' || $file->getFilename() === '.env') {
        $errors[] = "Forbidden source/private file in dist/: {$rel}";
        continue;
    }

    if (! in_array($ext, ['html', 'css', 'js', 'xml', 'txt'], true)) {
        continue;
    }

    $content = (string) file_get_contents($path);

    if (preg_match('/<\?php/i', $content)) {
        $errors[] = "Unrendered PHP tag in dist/{$rel}";
    }
    if (preg_match('/https?:\/\/(?:localhost|127\.0\.0\.1)\b/i', $content)) {
        $errors[] = "Localhost URL leaked into dist/{$rel}";
    }

    if ($ext === 'html') {
        $htmlCount++;
        if ($rel === '404.html') {
            if (preg_match('/rel="canonical"/i', $content)) {
                $errors[] = '404.html must not contain a canonical URL';
            }
        } else {
            if (! preg_match('#<link\s+rel="canonical"\s+href="https://mrahmedshakib\.github\.io/[^"]*"#i', $content)) {
                $errors[] = "Missing/invalid canonical URL in dist/{$rel}";
            }
            if (! preg_match('#<meta\s+property="og:url"\s+content="https://mrahmedshakib\.github\.io/[^"]*"#i', $content)) {
                $errors[] = "Missing/invalid og:url in dist/{$rel}";
            }
        }

        if (preg_match_all('#\b(?:href|src)="(/[^"\#?]*)"#i', $content, $m)) {
            foreach ($m[1] as $ref) {
                if ($ref === '/') {
                    $linkCount++;
                    continue;
                }
                $target = $dist . $ref;
                if (is_file($target)) {
                    $assetCount++;
                } elseif (is_dir($target) && is_file(rtrim($target, '/') . '/index.html')) {
                    $linkCount++;
                } else {
                    $errors[] = "Broken local path in dist/{$rel} -> {$ref}";
                }
            }
        }
    }

    if ($ext === 'css') {
        if (preg_match_all('#url\(["\']?([^"\'\)]+)["\']?\)#i', $content, $m)) {
            $cssDir = dirname($path);
            foreach (array_unique($m[1]) as $ref) {
                if (str_starts_with($ref, 'data:') || preg_match('#^https?://#i', $ref)) {
                    continue;
                }
                $resolved = str_starts_with($ref, '/') ? $dist . $ref : $cssDir . '/' . $ref;
                if (! is_file($resolved)) {
                    $errors[] = "Broken CSS url() in dist/{$rel} -> {$ref}";
                } else {
                    $assetCount++;
                }
            }
        }
    }
}

libxml_use_internal_errors(true);
if (! simplexml_load_file($dist . '/sitemap.xml')) {
    $errors[] = 'sitemap.xml is not valid XML';
}

echo "\nSummary: {$htmlCount} HTML pages, {$linkCount} internal links verified, {$assetCount} asset references verified.\n";

if ($errors !== []) {
    fwrite(STDERR, "\nBUILD VALIDATION FAILED (" . count($errors) . "):\n- " . implode("\n- ", $errors) . "\n");
    exit(1);
}

echo "Static build ready and validated at: {$dist}\n";
