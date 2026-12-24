<?php

declare(strict_types=1);

$expertise = portfolio()['expertise'];
?>
<section id="skills" class="services wrap" aria-labelledby="services-title" data-services>
    <div class="services__head">
        <?= render_label('professional expertise', '04') ?>
        <h2 id="services-title" class="services__title" data-reveal>
            Core<br />
            <span class="hl">expertise.</span>
        </h2>
    </div>

    <ul class="services__list">
        <?php foreach ($expertise as $i => $service): ?>
            <li class="srow" data-srow>
                <span class="srow__n">0<?= $i + 1 ?></span>
                <h3 class="srow__title"><?= e($service['title']) ?></h3>
                <p class="srow__text"><?= e($service['text']) ?></p>
                <span class="srow__ico" aria-hidden="true">
                    <?= icon('plus', 22) ?>
                </span>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
