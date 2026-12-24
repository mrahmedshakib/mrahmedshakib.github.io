<?php

declare(strict_types=1);

$career = portfolio()['career'];
?>
<section id="experience" class="career wrap" aria-labelledby="career-title" data-career>
    <div class="career__head">
        <?= render_label('work experience', '05') ?>
        <h2 id="career-title" class="career__title" data-reveal>
            Work<br />
            <span class="hl">experience.</span>
        </h2>
    </div>

    <ol class="career__list">
        <?php foreach ($career as $row): ?>
            <li class="crow" data-reveal>
                <span class="crow__rule" aria-hidden="true"></span>
                <span class="crow__years"><?= e($row['years']) ?></span>
                <h3 class="crow__role"><?= e($row['role']) ?></h3>
                <span class="crow__place"><?= e($row['place']) ?></span>
                <p class="crow__text"><?= e($row['text']) ?></p>
            </li>
        <?php endforeach; ?>
    </ol>
</section>
