<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$profile = portfolio()['profile'];
$activeNav = 'contact';
$pageTitle = 'Contact · ' . $profile['name'];
$canonicalPath = '/contact/';
$showCta = false;

require __DIR__ . '/includes/layout-start.php';
require __DIR__ . '/includes/contact.php';
require __DIR__ . '/includes/layout-end.php';
