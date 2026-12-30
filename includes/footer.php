<?php

declare(strict_types=1);

$data = portfolio();
$profile = $data['profile'];
$nav = $data['nav'];
$showCta = $showCta ?? true;
?>
<footer class="ftr" data-footer>
    <?php if ($showCta): ?>
        <section class="cta wrap" aria-labelledby="cta-title">
            <?= render_label('contact') ?>
            <h2 id="cta-title" class="cta__title">Let’s <span class="hl">Connect.</span></h2>
            <div class="cta__row">
                <p><?= e($profile['contactIntro']) ?></p>
                <?= render_button([
                    'href' => page_url('contact'),
                    'icon' => 'arrow-ur',
                    'cursor' => 'Say hi',
                    'label' => 'Send a message',
                ]) ?>
            </div>
            <span class="cta__sticker" aria-hidden="true">
                <svg viewBox="0 0 120 120">
                    <defs>
                        <path id="cta-ring" d="M60 60m-46 0a46 46 0 1 1 92 0a46 46 0 1 1-92 0" />
                    </defs>
                    <text>
                        <textPath href="#cta-ring">dhaka, bd · open to collaborate · dhaka, bd ·</textPath>
                    </text>
                </svg>
                <?= icon('cursor', 24) ?>
            </span>
        </section>
    <?php endif; ?>

    <div class="ftr__grid wrap">
        <div class="ftr__col ftr__col--lead">
            <?= render_logo() ?>
            <p><?= e($profile['role']) ?> in <?= e($profile['city']) ?>, <?= e($profile['country']) ?>. Currently at <?= e(rtrim($profile['company'], '.')) ?>.</p>
        </div>

        <nav class="ftr__col" aria-label="Footer">
            <h3>Pages</h3>
            <?php foreach ($nav as $item): ?>
                <a href="<?= e(page_url($item['id'])) ?>"><?= e($item['label']) ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="ftr__col">
            <h3>Elsewhere</h3>
            <?php foreach ($profile['socials'] as $social): ?>
                <a href="<?= e($social['url']) ?>" target="_blank" rel="noreferrer"><?= e($social['label']) ?></a>
            <?php endforeach; ?>
        </div>

        <div class="ftr__col ftr__col--hello">
            <h3>Say hello</h3>
            <a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a>
            <p class="ftr__clock">
                <span class="ftr__live" aria-hidden="true"></span>
                <?= e($profile['city']) ?> <time data-clock>--:--</time>
            </p>
        </div>
    </div>

    <div class="ftr__bottom">
        <p class="ftr__giant" aria-hidden="true">imtiaz <span class="hl">ahmed.</span></p>
        <div class="ftr__bar wrap">
            <span>© <?= date('Y') ?> <?= e($profile['name']) ?>. Designed &amp; built in <?= e($profile['city']) ?>, <?= e($profile['country']) ?>.</span>
            <button type="button" class="ftr__top" data-scroll-top>
                Back to top <?= icon('arrow', 14, 'rot-up') ?>
            </button>
        </div>
    </div>
</footer>
