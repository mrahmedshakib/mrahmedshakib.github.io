<?php

declare(strict_types=1);

$data = portfolio();
$profile = $data['profile'];
$nav = $data['nav'];
$previews = array_slice($data['projects'], 0, 4);
$navActive = ($activeNav ?? 'home') === 'project' ? 'work' : ($activeNav ?? 'home');
?>
<div class="menu" role="dialog" aria-modal="true" aria-label="Menu" hidden data-menu>
    <div class="menu__top">
        <?= render_logo() ?>
        <button class="menu__close" type="button" data-menu-close aria-label="Close menu">
            <?= icon('close', 22) ?>
        </button>
    </div>

    <div class="menu__body">
        <nav class="menu__nav" aria-label="Menu">
            <?php foreach ($nav as $i => $item): ?>
                <?php $isActive = $navActive === $item['id']; ?>
                <a class="menu__link<?= $isActive ? ' is-active' : '' ?>"
                   href="<?= e(page_url($item['id'])) ?>"
                   data-menu-link
                   data-preview-index="<?= $i % count($previews) ?>">
                    <span><em>0<?= $i + 1 ?></em><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="menu__preview" aria-hidden="true">
            <?php foreach ($previews as $i => $preview): ?>
                <img class="<?= $i === 0 ? 'is-on' : '' ?>"
                     src="<?= e(asset_url('assets/images/' . $preview['image'])) ?>"
                     alt=""
                     width="1600"
                     height="1200"
                     loading="lazy"
                     decoding="async"
                     draggable="false"
                     data-menu-preview="<?= $i ?>" />
            <?php endforeach; ?>
        </div>
    </div>

    <div class="menu__foot">
        <a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a>
        <div class="menu__socials">
            <?php foreach ($profile['socials'] as $social): ?>
                <a href="<?= e($social['url']) ?>" target="_blank" rel="noreferrer"><?= e($social['label']) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</div>
