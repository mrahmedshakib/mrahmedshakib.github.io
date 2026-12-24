<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$data = portfolio();
$profile = $data['profile'];
$stats = $data['stats'];
$highlights = $data['highlights'];
$career = $data['career'];
$credentials = $data['credentials'];
$skillCategories = $data['skillCategories'];

$activeNav = 'about';
$pageTitle = 'About · ' . $profile['name'];
$canonicalPath = '/about/';
$showCta = true;

require __DIR__ . '/includes/layout-start.php';
?>
<section class="about wrap" aria-labelledby="about-title" data-about-page>
    <header class="about__head">
        <div class="about__copy">
            <?= render_label('About Me') ?>
            <h1 id="about-title" class="about__title">
                Who I <span class="hl">Am.</span>
            </h1>
            <p class="about__bio">
                <?= e($profile['aboutParagraphs'][0]) ?>
                <?= e($profile['aboutParagraphs'][1]) ?>
                <?= e($profile['aboutParagraphs'][2]) ?>
            </p>

            <dl class="astats">
                <?php foreach ($stats as $stat): ?>
                    <div>
                        <dt><?= e($stat['label']) ?></dt>
                        <dd>
                            <span class="astat__num" data-count="<?= e($stat['value']) ?>" data-decimals="<?= e($stat['decimals']) ?>"><?= e($stat['value']) ?></span><?= e($stat['suffix']) ?>
                        </dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </div>

        <figure class="about__photo">
            <img src="<?= e(asset_url('assets/images/imtiaz-portrait.png')) ?>"
                 alt="<?= e($profile['name'] . ', ' . $profile['role']) ?>"
                 width="864"
                 height="1106"
                 loading="eager"
                 decoding="async"
                 draggable="false" />
        </figure>
    </header>

    <?php
    $marqueeItems = $data['marqueeSkills'];
    $marqueeTone = 'ink';
    require __DIR__ . '/includes/marquee.php';
    ?>

    <section class="principles-wrap" aria-labelledby="principles-title">
        <?= render_label('professional highlights', '01') ?>
        <h2 id="principles-title" data-reveal>Engineering <span class="hl">highlights.</span></h2>
        <ol class="principles">
            <?php foreach ($highlights as $i => $highlight): ?>
                <li class="principle" data-reveal>
                    <span class="principle__n">0<?= $i + 1 ?></span>
                    <h3><?= e($highlight['title']) ?></h3>
                    <p><?= e($highlight['text']) ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>

    <section class="timeline-wrap" aria-labelledby="timeline-title">
        <?= render_label('experience & education', '02') ?>
        <h2 id="timeline-title" data-reveal>Career &amp; <span class="hl">credentials.</span></h2>
        <ol class="timeline" data-process>
            <span class="timeline__line" aria-hidden="true"><i data-process-bar></i></span>
            <?php foreach ($career as $row): ?>
                <li data-reveal>
                    <span class="timeline__years"><?= e($row['years']) ?></span>
                    <h3><?= e($row['role']) ?> <span>· <?= e($row['place']) ?></span></h3>
                    <p><?= e($row['text']) ?></p>
                </li>
            <?php endforeach; ?>
            <?php foreach ($credentials as $cred): ?>
                <li data-reveal>
                    <span class="timeline__years"><?= e($cred['date']) ?></span>
                    <h3><?= e($cred['title']) ?> <span>· <?= e($cred['subtitle']) ?></span></h3>
                    <p><?= e($cred['badge']) ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>

    <section class="tools-wrap" aria-labelledby="tools-title">
        <?= render_label('technical skills', '03') ?>
        <h2 id="tools-title" data-reveal>Technical <span class="hl">skills.</span></h2>

        <div class="skill-cats">
            <?php foreach ($skillCategories as $cat): ?>
                <div class="skill-cat" data-reveal>
                    <?= render_label($cat['title'], $cat['n']) ?>
                    <ul class="tools">
                        <?php foreach ($cat['items'] as $skill): ?>
                            <li class="tool"><?= e($skill) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</section>
<?php
require __DIR__ . '/includes/layout-end.php';
