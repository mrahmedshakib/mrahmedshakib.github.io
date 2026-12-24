<?php

declare(strict_types=1);

$highlights = portfolio()['highlights'];
?>
<section id="highlights" class="process wrap" aria-labelledby="process-title" data-process>
    <div class="process__head">
        <?= render_label('professional highlights', '03') ?>
        <h2 id="process-title" class="process__title" data-reveal>
            How I build<br />
            <span class="hl">software.</span>
        </h2>
        <p>Focused on clean code, software architecture, performance optimization, maintainability, OOP, and design patterns.</p>
    </div>

    <ol class="process__steps">
        <span class="process__line" aria-hidden="true"><i data-process-bar></i></span>
        <?php foreach ($highlights as $i => $step): ?>
            <li class="pstep<?= $i === 0 ? ' is-on' : '' ?>" data-process-step>
                <span class="pstep__n"><?= e($step['n']) ?></span>
                <h3><?= e($step['title']) ?></h3>
                <p><?= e($step['text']) ?></p>
                <ul class="pstep__tags">
                    <?php foreach ($step['tags'] as $tag): ?>
                        <li><?= e($tag) ?></li>
                    <?php endforeach; ?>
                </ul>
            </li>
        <?php endforeach; ?>
    </ol>
</section>
