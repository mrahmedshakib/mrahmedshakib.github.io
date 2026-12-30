<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$data = portfolio();
$profile = $data['profile'];
$projects = $data['projects'];
$filters = $data['filters'];
$allowedKinds = array_column($filters, 'id');
$activeType = isset($_GET['type']) && in_array($_GET['type'], $allowedKinds, true) ? (string) $_GET['type'] : 'all';

$activeNav = 'work';
$pageTitle = 'Projects · ' . $profile['name'] . ', ' . strtolower($profile['role']);
$canonicalPath = '/work/';
$showCta = true;

$shownCount = count(array_filter($projects, static fn (array $p): bool => $activeType === 'all' || $p['kind'] === $activeType));

require __DIR__ . '/includes/layout-start.php';
?>
<section class="workpage wrap" aria-labelledby="work-title" data-work-page>
    <header class="phead">
        <?= render_label('featured projects') ?>
        <h1 id="work-title" class="phead__title">
            Projects<sup>(<?= str_pad((string) count($projects), 2, '0', STR_PAD_LEFT) ?>)</sup>
        </h1>
        <p class="phead__sub">Selected government portals, municipal platforms, POS &amp; ERP systems, admin panels, and e-commerce applications.</p>
    </header>

    <div class="chips" role="group" aria-label="Filter by category" data-filter-chips>
        <?php foreach ($filters as $filter): ?>
            <?php
            $count = $filter['id'] === 'all'
                ? count($projects)
                : count(array_filter($projects, static fn (array $p): bool => $p['kind'] === $filter['id']));
            $isOn = $activeType === $filter['id'];
            ?>
            <button type="button"
                    class="chip<?= $isOn ? ' is-on' : '' ?>"
                    aria-pressed="<?= $isOn ? 'true' : 'false' ?>"
                    data-filter="<?= e($filter['id']) ?>">
                <?= e($filter['label']) ?><span><?= $count ?></span>
            </button>
        <?php endforeach; ?>
    </div>

    <p class="sr-only" aria-live="polite" data-filter-live><?= $shownCount ?> projects shown</p>

    <ul class="grid" data-work-grid>
        <?php foreach ($projects as $i => $project): ?>
            <?php $hidden = $activeType !== 'all' && $project['kind'] !== $activeType; ?>
            <li class="gcard" data-kind="<?= e($project['kind']) ?>" data-tilt="5" <?= $hidden ? 'hidden' : '' ?>>
                <a href="<?= e(page_url('project', $project['slug'])) ?>" data-cursor="Open project">
                    <div class="gcard__media">
                        <img src="<?= e(asset_url('assets/images/' . $project['image'])) ?>"
                             alt="<?= e($project['alt']) ?>"
                             width="1600"
                             height="1200"
                             loading="lazy"
                             decoding="async"
                             draggable="false" />
                    </div>
                    <div class="gcard__meta">
                        <span class="gcard__n"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                        <h2><?= e($project['title']) ?></h2>
                        <span class="gcard__kind"><?= e(kind_label($project['kind'])) ?> · <?= e($project['year']) ?></span>
                    </div>
                    <p class="gcard__line"><?= e($project['line']) ?></p>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php
require __DIR__ . '/includes/layout-end.php';
