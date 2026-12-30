<?php

declare(strict_types=1);

$data = portfolio();
$credentials = $data['credentials'];
$firstInitial = substr($data['profile']['first'], 0, 1);
?>
<section id="credentials" class="words wrap" aria-labelledby="words-title" data-words>
    <?= render_label('certifications & education', '06') ?>
    <h2 id="words-title" class="words__title" data-reveal>
        Education &amp;<br />
        <span class="hl">credentials.</span>
    </h2>

    <div class="words__deck words__deck--creds">
        <?php foreach ($credentials as $i => $cred): ?>
            <figure class="thread" style="--c:<?= e($cred['color']) ?>;--tilt-deg:<?= [-2.2, 1.3, -1.0, 1.1, -1.6, 1.4, -1.2][$i] ?? 0 ?>deg" data-reveal>
                <div class="thread__top">
                    <span class="thread__face" aria-hidden="true"><?= e($cred['initial']) ?></span>
                    <figcaption>
                        <b><?= e($cred['date']) ?></b>
                        <span><?= e($cred['badge']) ?></span>
                    </figcaption>
                    <?php if (! empty($cred['url'])): ?>
                        <a class="thread__pin" href="<?= e($cred['url']) ?>" target="_blank" rel="noreferrer">
                            <?= icon('check', 14) ?> Verified
                        </a>
                    <?php else: ?>
                        <span class="thread__pin" aria-hidden="true">
                            <?= icon('check', 14) ?> Verified
                        </span>
                    <?php endif; ?>
                </div>
                <blockquote><?= e($cred['title']) ?></blockquote>
                <p class="thread__reply">
                    <span aria-hidden="true"><?= e($firstInitial) ?></span><?= e($cred['subtitle']) ?>
                </p>
            </figure>
        <?php endforeach; ?>
    </div>
</section>
