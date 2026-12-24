<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

if (! is_static_build()) {
    http_response_code(404);
}

$profile = portfolio()['profile'];
$activeNav = 'notfound';
$pageTitle = 'Page not found · ' . $profile['name'];
$canonicalPath = null;
$showCta = true;

require __DIR__ . '/includes/layout-start.php';
?>
<section class="lost wrap" aria-labelledby="lost-title" data-lost-page>
    <?= render_label('error') ?>
    <p class="lost__big" aria-hidden="true">404</p>
    <h1 id="lost-title">This page could not be found.</h1>
    <p>The link may have moved or been removed. Head back to the main portfolio index.</p>
    <?= render_button([
        'href' => page_url('home'),
        'label' => 'Back to index',
    ]) ?>
</section>
<?php
require __DIR__ . '/includes/layout-end.php';
