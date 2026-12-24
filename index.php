<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$profile = portfolio()['profile'];
$activeNav = 'home';
$pageTitle = $profile['name'] . ' — ' . $profile['role'];
$canonicalPath = '/';
$showCta = true;

require __DIR__ . '/includes/layout-start.php';
require __DIR__ . '/includes/hero.php';

$marqueeItems = portfolio()['marqueeSkills'];
$marqueeTone = 'lime';
require __DIR__ . '/includes/marquee.php';

require __DIR__ . '/includes/about.php';
require __DIR__ . '/includes/projects.php';
require __DIR__ . '/includes/process.php';
require __DIR__ . '/includes/skills.php';
require __DIR__ . '/includes/experience.php';
require __DIR__ . '/includes/credentials.php';
require __DIR__ . '/includes/layout-end.php';
