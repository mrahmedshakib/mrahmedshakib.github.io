<?php

declare(strict_types=1);

$data = portfolio();
$profile = $data['profile'];
$showCta = $showCta ?? true;
$clientConfig = [
    'isStatic' => is_static_build(),
    'profile' => [
        'city' => $profile['city'],
        'timeZone' => $profile['timeZone'],
        'email' => $profile['email'],
    ],
    'crew' => $data['crew'],
    'notes' => $data['crewNotes'],
    'routeLabels' => [
        'home' => 'Home',
        'about' => 'About',
        'work' => 'Projects',
        'project' => 'Case study',
        'contact' => 'Contact',
        'notfound' => 'Lost',
    ],
];
?>
    </main>

    <?php require __DIR__ . '/footer.php'; ?>
    <?php require __DIR__ . '/menu.php'; ?>

    <div class="curtain" aria-hidden="true">
        <div class="curtain__mask">
            <span class="curtain__label">Home</span>
        </div>
        <span class="curtain__sync">Loading view…</span>
    </div>

    <div class="mycur" aria-hidden="true">
        <svg viewBox="0 0 18 20" width="18" height="20">
            <path d="M1.5 1.5 16 9.4l-6.6 1.5-3.1 6.6z" />
        </svg>
        <span class="mycur__chip">You</span>
    </div>

    <div class="grain" aria-hidden="true"></div>

    <script>
        window.__PORTFOLIO__ = <?= json_encode($clientConfig, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
    </script>
    <script src="<?= e(asset_url('assets/js/main.js')) ?>" defer></script>
</body>
</html>
