<?php

declare(strict_types=1);

$data = portfolio();
$profile = $data['profile'];
$nav = $data['nav'];
$crew = $data['crew'];
$navActive = ($activeNav ?? 'home') === 'project' ? 'work' : ($activeNav ?? 'home');
?>
<header class="hdr">
    <div class="hdr__in">
        <?= render_logo() ?>

        <nav class="nav" aria-label="Main">
            <?php foreach ($nav as $i => $item): ?>
                <?php $isActive = $navActive === $item['id']; ?>
                <a class="nav__link<?= $isActive ? ' is-active' : '' ?>"
                   href="<?= e(page_url($item['id'])) ?>"
                   <?= $isActive ? 'aria-current="page"' : '' ?>>
                    <span class="nav__n" aria-hidden="true">0<?= $i + 1 ?></span>
                    <span class="nav__roll">
                        <span><?= e($item['label']) ?></span>
                        <span aria-hidden="true"><?= e($item['label']) ?></span>
                    </span>
                </a>
            <?php endforeach; ?>
        </nav>

        <p class="hdr__clock">
            <span><?= e($profile['city']) ?></span>
            <time data-clock>--:--</time>
        </p>

        <button type="button" class="crew" data-crew-toggle aria-pressed="false" title="Show live cursors">
            <span class="crew__faces" aria-hidden="true">
                <?php foreach (array_slice($crew, 0, 4) as $member): ?>
                    <span class="crew__face" style="background:<?= e($member['color']) ?>"><?= e(substr($member['name'], 0, 1)) ?></span>
                <?php endforeach; ?>
                <span class="crew__face crew__face--more">+<?= count($crew) - 4 ?></span>
            </span>
            <span class="crew__text">
                <span class="crew__live" aria-hidden="true"></span>
                <span data-crew-label>Cursors off</span>
            </span>
            <span class="sr-only" data-crew-sr>, live cursors off</span>
        </button>

        <button class="hdr__menu" type="button" data-menu-open aria-label="Open menu" aria-haspopup="dialog">
            <span></span>
            <span></span>
        </button>
    </div>
</header>
