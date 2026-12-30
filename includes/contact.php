<?php

declare(strict_types=1);

$data = portfolio();
$profile = $data['profile'];
$faqs = $data['faqs'];
?>
<section class="contact wrap" aria-labelledby="contact-title" data-contact-page>
    <div class="contact__main">
        <?= render_label('contact') ?>
        <h1 id="contact-title" class="contact__title">
            Let’s <span class="hl">Connect.</span>
        </h1>
        <p class="contact__intro"><?= e($profile['contactIntro']) ?></p>

        <form class="form" method="GET" action="mailto:<?= e($profile['email']) ?>" novalidate data-contact-form>
            <div class="field" data-field="name">
                <label for="f-name">Name</label>
                <input id="f-name" name="name" type="text" autocomplete="name" placeholder="Your name" />
            </div>

            <div class="field" data-field="email">
                <label for="f-email">Email</label>
                <input id="f-email" name="email" type="email" autocomplete="email" inputmode="email" placeholder="you@example.com" />
            </div>

            <div class="field field--wide" data-field="message">
                <label for="f-msg">Message</label>
                <textarea id="f-msg" name="message" rows="5" placeholder="Tell me about the opportunity, collaboration, or engineering challenge."></textarea>
            </div>

            <div class="contact__send">
                <?= render_button([
                    'type' => 'submit',
                    'icon' => 'arrow-ur',
                    'label' => 'Send Message',
                    'attrs' => 'data-contact-submit',
                ]) ?>
                <p data-contact-note>
                    Opens your email client to send directly to
                    <a class="inline-link" href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a>.
                </p>
            </div>
        </form>
    </div>

    <aside class="contact__side" aria-label="Contact information">
        <div class="card">
            <p class="card__k">Email</p>
            <p class="card__v"><?= e($profile['email']) ?></p>
            <?php if (! empty($profile['phone'])): ?>
                <p class="card__s"><a class="inline-link" href="tel:<?= e($profile['phoneHref'] ?? $profile['phone']) ?>"><?= e($profile['phone']) ?></a></p>
            <?php endif; ?>
            <button type="button" class="copy" data-copy-email="<?= e($profile['email']) ?>">
                <span data-copy-ico-copy><?= icon('copy', 16) ?></span>
                <span data-copy-ico-check hidden><?= icon('check', 16) ?></span>
                <span data-copy-text>Copy address</span>
            </button>
            <span class="sr-only" aria-live="polite" data-copy-sr></span>
        </div>

        <div class="card">
            <p class="card__k">Location</p>
            <p class="card__v">
                <span class="dot" aria-hidden="true"></span>
                <?= e($profile['city']) ?>, <?= e($profile['country']) ?>
            </p>
            <p class="card__s">Local time: <time data-clock>--:--</time> · <?= e($profile['company']) ?></p>
        </div>

        <div class="card">
            <p class="card__k">Interest</p>
            <p class="card__v"><?= e($profile['interest']) ?></p>
            <p class="card__s">Always up for a good game or a clean architecture discussion.</p>
        </div>

        <div class="faq" data-faq>
            <?php foreach ($faqs as $i => $faq): ?>
                <div class="faq__item<?= $i === 0 ? ' is-open' : '' ?>" data-faq-item>
                    <h3>
                        <button type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="faq-<?= $i ?>" data-faq-btn>
                            <?= e($faq['q']) ?>
                            <span class="faq__plus" aria-hidden="true"><?= icon('plus', 16) ?></span>
                        </button>
                    </h3>
                    <div id="faq-<?= $i ?>" class="faq__a" role="region" <?= $i !== 0 ? 'hidden' : '' ?>>
                        <p><?= e($faq['a']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="socials">
            <?php foreach ($profile['socials'] as $social): ?>
                <a href="<?= e($social['url']) ?>" target="_blank" rel="noreferrer" aria-label="<?= e($social['label']) ?>">
                    <?= icon($social['id'], 18) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </aside>
</section>
