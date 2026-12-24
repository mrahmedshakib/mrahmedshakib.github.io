<?php

declare(strict_types=1);

$data = portfolio();
$site = $data['site'];
$profile = $data['profile'];
$activeNav = $activeNav ?? 'home';
$pageTitle = $pageTitle ?? ($profile['name'] . ' — ' . $profile['role']);
$pageDescription = $pageDescription ?? $profile['heroIntro'];
$canonicalPath = $canonicalPath ?? null;
$ogImage = rtrim($site['productionUrl'], '/') . '/' . ltrim($site['ogImage'], '/');
?>
<!doctype html>
<html lang="<?= e($site['locale']) ?>">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>" />
    <meta name="theme-color" content="<?= e($site['themeColor']) ?>" />
    <meta name="color-scheme" content="dark" />
    <meta property="og:type" content="website" />
<?php if ($canonicalPath !== null): ?>
    <link rel="canonical" href="<?= e(canonical_url($canonicalPath)) ?>" />
    <meta property="og:url" content="<?= e(canonical_url($canonicalPath)) ?>" />
<?php endif; ?>
    <meta property="og:title" content="<?= e($profile['name'] . ' — ' . $profile['role']) ?>" />
    <meta property="og:description" content="<?= e($site['ogDescription']) ?>" />
    <meta property="og:image" content="<?= e($ogImage) ?>" />
    <link rel="preload" href="<?= e(asset_url('assets/fonts/big-shoulders-latin-var.woff2')) ?>" as="font" type="font/woff2" crossorigin />
    <link rel="preload" href="<?= e(asset_url('assets/fonts/hanken-grotesk-latin.woff2')) ?>" as="font" type="font/woff2" crossorigin />
    <link rel="preload" href="<?= e(asset_url('assets/fonts/jetbrains-mono-latin-var.woff2')) ?>" as="font" type="font/woff2" crossorigin />
    <link rel="icon" href="<?= e(asset_url('assets/icons/favicon.svg')) ?>" type="image/svg+xml" />
    <script>document.documentElement.classList.add('js');</script>
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/tokens.css')) ?>" />
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/layout.css')) ?>" />
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/sections.css')) ?>" />
    <link rel="stylesheet" href="<?= e(asset_url('assets/css/pages.css')) ?>" />
</head>
<body data-page="<?= e($activeNav) ?>">
    <a class="skip" href="#main">Skip to content</a>

    <?php require __DIR__ . '/header.php'; ?>

    <main id="main" class="page" tabindex="-1">
