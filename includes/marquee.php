<?php

declare(strict_types=1);

$marqueeItems = $marqueeItems ?? portfolio()['marqueeSkills'];
$marqueeTone = $marqueeTone ?? 'lime';
?>
<div class="marquee marquee--<?= e($marqueeTone) ?>" aria-hidden="true" data-marquee>
    <div class="marquee__track">
        <?php for ($copy = 0; $copy < 2; $copy++): ?>
            <?php foreach ($marqueeItems as $word): ?>
                <span class="marquee__item">
                    <span class="marquee__word"><?= e($word) ?></span>
                    <span class="marquee__star"><?= icon('star', 22) ?></span>
                </span>
            <?php endforeach; ?>
        <?php endfor; ?>
    </div>
</div>
