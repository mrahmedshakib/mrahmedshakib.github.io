<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$slug = isset($projectSlug) ? (string) $projectSlug : (string) ($_GET['slug'] ?? '');
$found = find_project($slug);

if ($found === null) {
    if (! is_static_build()) {
        http_response_code(404);
    }
    require __DIR__ . '/404.php';
    return;
}

[$project, $projectIndex, $nextProject] = $found;
$profile = portfolio()['profile'];
$kindLabel = kind_label($project['kind']);

$activeNav = 'work';
$pageTitle = $project['title'] . ' · ' . $profile['name'] . ', ' . strtolower($profile['role']);
$pageDescription = $project['summary'];
$canonicalPath = '/work/' . $project['slug'] . '/';
$showCta = true;

require __DIR__ . '/includes/layout-start.php';
?>
<article class="case" style="--t:<?= e($project['tint']) ?>" data-case-page>
    <header class="case__head wrap">
        <a class="case__back" href="<?= e(page_url('work')) ?>">
            <?= icon('arrow', 14, 'rot-left') ?> All projects
        </a>
        <?= render_label(strtolower($kindLabel) . ' · ' . $project['year'], str_pad((string) $projectIndex, 2, '0', STR_PAD_LEFT)) ?>
        <h1 class="case__title"><?= e($project['title']) ?></h1>
        <p class="case__line"><?= e($project['line']) ?></p>

        <dl class="case__facts">
            <div>
                <dt>Type</dt>
                <dd><?= e($project['client']) ?></dd>
            </div>
            <div>
                <dt>Role</dt>
                <dd><?= e($project['role']) ?></dd>
            </div>
            <div>
                <dt>Stack</dt>
                <dd><?= e(implode(', ', $project['stack'])) ?></dd>
            </div>
            <div>
                <dt>Year</dt>
                <dd><?= e($project['year']) ?></dd>
            </div>
        </dl>
    </header>

    <figure class="case__cover wrap">
        <img src="<?= e(asset_url('assets/images/' . $project['image'])) ?>"
             alt="<?= e($project['alt']) ?>"
             width="1600"
             height="1200"
             loading="eager"
             decoding="async"
             draggable="false" />
    </figure>

    <div class="case__body wrap">
        <p class="case__lead" data-reveal><?= e($project['summary']) ?></p>

        <section class="case__block" data-reveal>
            <?= render_label('engineering focus') ?>
            <p><?= e($project['challenge']) ?></p>
        </section>

        <section class="case__block" data-reveal>
            <?= render_label('key implementation') ?>
            <ol class="case__steps">
                <?php foreach ($project['approach'] as $i => $step): ?>
                    <li><span>0<?= $i + 1 ?></span><?= e($step) ?></li>
                <?php endforeach; ?>
            </ol>
        </section>

        <section class="case__block" data-reveal>
            <?= render_label('core modules') ?>
            <ul class="log">
                <?php foreach ($project['log'] as $entry): ?>
                    <li><code><?= e($entry['tag']) ?></code><?= e($entry['text']) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>

    <section class="results wrap" aria-label="Key capabilities">
        <?php foreach ($project['results'] as $i => $result): ?>
            <div class="result" data-reveal>
                <p class="result__value">0<?= $i + 1 ?></p>
                <p class="result__label"><?= e($result['label']) ?></p>
            </div>
        <?php endforeach; ?>
    </section>

    <a class="next wrap" href="<?= e(page_url('project', $nextProject['slug'])) ?>" data-cursor="Next project">
        <span class="next__label">Next project</span>
        <span class="next__title"><?= e($nextProject['title']) ?></span>
        <span class="next__media" aria-hidden="true">
            <img src="<?= e(asset_url('assets/images/' . $nextProject['image'])) ?>"
                 alt=""
                 width="1600"
                 height="1200"
                 loading="lazy"
                 decoding="async"
                 draggable="false" />
        </span>
    </a>
</article>
<?php
require __DIR__ . '/includes/layout-end.php';
