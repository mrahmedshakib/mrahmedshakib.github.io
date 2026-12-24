<?php

declare(strict_types=1);

$data = portfolio();
$profile = $data['profile'];
$stats = $data['stats'];
$crew = $data['crew'];

// Deterministic hand-drawn SVG sketch paths for the LSG Portal architecture frame
$boxStyle = static fn (float $x, float $y, float $w, float $h): string =>
    sprintf('left:%.3f%%;top:%.3f%%;width:%.3f%%;height:%.3f%%;', $x / 400 * 100, $y / 500 * 100, $w / 400 * 100, $h / 500 * 100);

$head = [26, 26, 348, 40];
$heroBox = [26, 84, 348, 178];
$tempBox = [26, 282, 200, 70];
$condBox = [26, 358, 170, 16];
$modules = [
    ['rect' => [26, 396, 81, 76], 'tag' => 'Auth', 'val' => 'RBAC'],
    ['rect' => [115, 396, 81, 76], 'tag' => 'Data', 'val' => 'MySQL'],
    ['rect' => [204, 396, 81, 76], 'tag' => 'Core', 'val' => 'API'],
    ['rect' => [293, 396, 81, 76], 'tag' => 'UI', 'val' => 'i18n'],
];

$seed = 7;
$jitter = static function (float $amp) use (&$seed): float {
    $seed = ($seed * 9301 + 49297) % 233280;
    return ($seed / 233280 - 0.5) * 2 * $amp;
};
$pt = static fn (float $x, float $y, float $amp = 2.2): string =>
    number_format($x + $jitter($amp), 1, '.', '') . ' ' . number_format($y + $jitter($amp), 1, '.', '');
$rectPath = static function (array $r) use ($pt): string {
    [$x, $y, $w, $h] = $r;
    return "M{$pt($x - 5, $y)} Q{$pt($x + $w / 2, $y - 2)} {$pt($x + $w + 5, $y + 1)}"
         . " M{$pt($x + $w, $y - 5)} Q{$pt($x + $w + 2, $y + $h / 2)} {$pt($x + $w - 1, $y + $h + 5)}"
         . " M{$pt($x + $w + 5, $y + $h)} Q{$pt($x + $w / 2, $y + $h + 2)} {$pt($x - 5, $y + $h - 1)}"
         . " M{$pt($x + 1, $y + $h + 5)} Q{$pt($x - 2, $y + $h / 2)} {$pt($x, $y - 5)}";
};
$ellipsePath = static function (float $cx, float $cy, float $rx, float $ry) use ($pt): string {
    $pts = [];
    for ($i = 0; $i <= 30; $i++) {
        $a = -2 + $i / 30 * M_PI * 2.15;
        $pts[] = $pt($cx + cos($a) * $rx, $cy + sin($a) * $ry, 0.8);
    }
    return 'M' . $pts[0] . ' L' . implode(' ', array_slice($pts, 1));
};
$linePath = static fn (float $x1, float $x2, float $y): string =>
    "M{$pt($x1, $y)} Q{$pt(($x1 + $x2) / 2, $y + 2)} {$pt($x2, $y)}";

$sketchPaths = [
    $rectPath($head),
    $ellipsePath(48, 46, 9, 9),
    $linePath(66, 150, 46),
    $linePath(318, 356, 46),
    $rectPath($heroBox),
    "M{$pt(40, 246)} L{$pt(120, 168)} L{$pt(170, 214)} L{$pt(232, 142)} L{$pt(360, 246)}",
    $ellipsePath(304, 124, 18, 18),
    "M{$pt(40, 296)} L{$pt(54, 286)} L{$pt(54, 346, 1)}",
    $ellipsePath(92, 302, 17, 14),
    $ellipsePath(92, 332, 20, 16),
    $ellipsePath(128, 292, 6, 6),
    $linePath(26, 196, 366),
];
foreach ($modules as $mod) {
    $r = $mod['rect'];
    $sketchPaths[] = $rectPath($r);
    $sketchPaths[] = $ellipsePath($r[0] + $r[2] / 2, $r[1] + 30, 10, 10);
    $sketchPaths[] = $linePath($r[0] + 18, $r[0] + $r[2] - 18, $r[1] + 58);
}
?>
<section id="about" class="statement wrap" aria-labelledby="statement-title" data-statement>
    <?= render_label('about me · who i am', '01') ?>
    <h2 id="statement-title" class="sr-only">About <?= e($profile['name']) ?> — Who I Am</h2>

    <div class="statement__grid">
        <div class="statement__copy">
            <p class="statement__text" data-reveal-words>
                <?= e($profile['statementText']) ?> <span class="hl"><?= e($profile['statementHighlight']) ?></span>
            </p>
            <p class="statement__sub" data-reveal>
                <?= e($profile['heroIntro']) ?> <?= e($profile['aboutParagraphs'][2]) ?>
            </p>
        </div>

        <figure class="sframe" data-s2b>
            <figcaption class="sframe__bar">
                <span><i class="sframe__hash">#</i> Frame 01 / lsg portal</span>
                <span class="s2b-tabs" role="tablist" aria-label="Architecture stage">
                    <button type="button" class="s2b-tab" data-s2b-tab="0" aria-pressed="false">01 Sketch</button>
                    <button type="button" class="s2b-tab" data-s2b-tab="1" aria-pressed="false">02 Wireframe</button>
                    <button type="button" class="s2b-tab is-on" data-s2b-tab="2" aria-pressed="true">03 Build</button>
                </span>
            </figcaption>
            <div class="sframe__media sframe__media--s2b" role="img" aria-label="LSG Portal architecture shown three ways: a sketch, a wireframe, and the built system">
                <div class="s2b" data-s2b-stage="2">
                    <div class="s2b__layer s2b__sketch" aria-hidden="true">
                        <svg viewBox="0 0 400 500" preserveAspectRatio="none">
                            <?php foreach ($sketchPaths as $d): ?>
                                <path d="<?= e($d) ?>" pathLength="1" />
                            <?php endforeach; ?>
                        </svg>
                    </div>

                    <div class="s2b__layer s2b__wire" aria-hidden="true">
                        <i style="<?= e($boxStyle(...$head)) ?>">gateway</i>
                        <i style="<?= e($boxStyle(...$heroBox)) ?>">architecture</i>
                        <i style="<?= e($boxStyle(...$tempBox)) ?>">stack</i>
                        <i style="<?= e($boxStyle(...$condBox)) ?>"></i>
                        <?php foreach ($modules as $i => $mod): ?>
                            <i style="<?= e($boxStyle(...$mod['rect'])) ?>"><?= $i === 0 ? 'module' : '' ?></i>
                        <?php endforeach; ?>
                    </div>

                    <div class="s2b__layer s2b__build">
                        <div class="s2b__head" style="<?= e($boxStyle(...$head)) ?>">
                            <b>LSG Portal</b>
                            <span><?= e($profile['city']) ?></span>
                        </div>
                        <div class="s2b__hero" style="<?= e($boxStyle(...$heroBox)) ?>">
                            <img src="<?= e(asset_url('assets/images/p-lsg-portal.jpg')) ?>" alt="" width="1600" height="1200" loading="lazy" decoding="async" draggable="false" />
                            <em>Laravel · REST API</em>
                        </div>
                        <div class="s2b__temp" style="<?= e($boxStyle(...$tempBox)) ?>">PHP 8</div>
                        <div class="s2b__cond" style="<?= e($boxStyle(...$condBox)) ?>">Clean OOP · Scalable MVC</div>
                        <?php foreach ($modules as $i => $mod): ?>
                            <div class="s2b__cell<?= $i === 0 ? ' is-now' : '' ?>" style="<?= e($boxStyle(...$mod['rect'])) ?>">
                                <span><?= e($mod['tag']) ?></span>
                                <b><?= e($mod['val']) ?></b>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <span class="s2b__edge" aria-hidden="true"></span>
                </div>
                <span class="spin" style="--c:<?= e($crew[0]['color']) ?>;left:58%;top:57%;" aria-hidden="true"><?= e(substr($crew[0]['name'], 0, 1)) ?></span>
                <span class="spin" style="--c:<?= e($crew[4]['color']) ?>;left:84%;top:18%;" aria-hidden="true"><?= e(substr($crew[4]['name'], 0, 1)) ?></span>
            </div>
            <p class="sthread">
                <b style="--c:<?= e($crew[1]['color']) ?>" aria-hidden="true"><?= e(substr($crew[1]['name'], 0, 1)) ?></b>
                <span><strong><?= e($profile['first']) ?></strong> Clean architecture, OOP &amp; scalable Laravel engineering.</span>
            </p>
        </figure>
    </div>

    <dl class="stats">
        <?php foreach ($stats as $stat): ?>
            <div class="stat" data-reveal>
                <dt><?= e($stat['label']) ?></dt>
                <dd><span class="stat__num" data-count="<?= e($stat['value']) ?>" data-decimals="<?= e($stat['decimals']) ?>"><?= e($stat['value']) ?></span><?= e($stat['suffix']) ?></dd>
            </div>
        <?php endforeach; ?>
    </dl>
</section>
