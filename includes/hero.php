<?php

declare(strict_types=1);

$profile = portfolio()['profile'];
$giantLetters = str_split('portfolio');
$frontVisible = [0, count($giantLetters) - 1];
?>
<section class="hero" aria-labelledby="hero-title" data-hero>
    <div class="hero__stage">
        <p class="hero__giant hero__giant--back" aria-hidden="true">
            <?php foreach ($giantLetters as $ch): ?>
                <span class="hero__ch"><?= e($ch) ?></span>
            <?php endforeach; ?>
        </p>

        <figure class="hero__portrait">
            <img src="<?= e(asset_url('assets/images/imtiaz-portrait.png')) ?>"
                 alt="<?= e($profile['name'] . ', ' . $profile['role']) ?>"
                 width="864"
                 height="1152"
                 loading="eager"
                 decoding="async"
                 draggable="false" />
        </figure>

        <p class="hero__giant hero__giant--front" aria-hidden="true">
            <?php foreach ($giantLetters as $i => $ch): ?>
                <span class="hero__ch<?= in_array($i, $frontVisible, true) ? '' : ' is-ghost' ?>"><?= e($ch) ?></span>
            <?php endforeach; ?>
        </p>

        <div class="hero__copy wrap">
            <div class="hero__lead">
                <div class="hero__label">
                    <?= render_label($profile['role']) ?>
                </div>
                <h1 id="hero-title" class="hero__title">
                    <?= e($profile['first']) ?><br />
                    <span class="hl"><?= e($profile['last']) ?>.</span>
                </h1>
            </div>

            <div class="hero__side">
                <p class="hero__intro"><?= e($profile['heroLead']) ?></p>
                <div class="hero__btns">
                    <?= render_button([
                        'href' => page_url('work'),
                        'cursor' => 'See projects',
                        'label' => 'Selected work',
                    ]) ?>
                    <?= render_button([
                        'href' => page_url('contact'),
                        'variant' => 'ghost',
                        'icon' => 'arrow-ur',
                        'label' => "Let's connect",
                    ]) ?>
                </div>
            </div>
        </div>

        <div class="hero__meta wrap">
            <span class="hero__avail">
                <i aria-hidden="true"></i><?= e($profile['city']) ?>, <?= e($profile['country']) ?> · <?= e($profile['company']) ?>
            </span>
            <span class="hero__scroll">
                scroll <?= icon('arrow', 14, 'rot-down') ?>
            </span>
        </div>
    </div>
</section>
