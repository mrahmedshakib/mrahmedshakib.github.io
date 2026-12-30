<?php

declare(strict_types=1);

$projects = portfolio()['projects'];
?>
<section id="projects" class="train" aria-labelledby="train-title" data-train>
    <div class="train__pin">
        <div class="train__head wrap">
            <div>
                <?= render_label('featured projects', '02') ?>
                <h2 id="train-title" class="train__title" data-reveal>
                    Featured<br />
                    <span class="hl">projects.</span>
                </h2>
            </div>

            <div class="train__side">
                <p>Government platforms, municipal service portals, enterprise POS/ERP systems, admin panels, and e-commerce applications.</p>
                <span class="train__bar" aria-hidden="true"><i data-train-bar></i></span>
            </div>
        </div>

        <ol class="train__track" data-train-track>
            <?php foreach ($projects as $i => $project): ?>
                <li class="wcard" data-tilt="4">
                    <a href="<?= e(page_url('project', $project['slug'])) ?>" class="wcard__body" data-cursor="Open project" style="--t:<?= e($project['tint']) ?>">
                        <div class="wcard__media">
                            <img src="<?= e(asset_url('assets/images/' . $project['image'])) ?>"
                                 alt="<?= e($project['alt']) ?>"
                                 width="1600"
                                 height="1200"
                                 loading="lazy"
                                 decoding="async"
                                 draggable="false" />
                        </div>
                        <div class="wcard__meta">
                            <span class="wcard__n"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                            <h3><?= e($project['title']) ?></h3>
                            <span class="wcard__year"><?= e($project['year']) ?></span>
                        </div>
                        <p class="wcard__line"><?= e($project['line']) ?></p>
                        <ul class="wcard__tags">
                            <?php foreach ($project['stack'] as $tag): ?>
                                <li><?= e($tag) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </a>
                </li>
            <?php endforeach; ?>

            <li class="wcard wcard--all" data-tilt="4">
                <a href="<?= e(page_url('work')) ?>" class="wcard__body" data-cursor="All projects">
                    <span class="wcard__allword">All<br />projects</span>
                    <span class="wcard__allico">
                        <?= icon('arrow-ur', 40) ?>
                    </span>
                </a>
            </li>
        </ol>
    </div>
</section>
