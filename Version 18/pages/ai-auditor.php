<?php
/* AUDITOR — Digital Expert profile. Content lives in config/experts.php; markup in partials/expert-profile.php. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'ai-auditor',
    'title'       => 'Auditor',
    'description' => 'Meet the Auditor, the SYD Bid Digital Expert who independently verifies the work of the other Digital Experts.',
];
$expertKey = 'ai-auditor';
require SITE_ROOT . '/partials/head.php';
require SITE_ROOT . '/partials/expert-profile.php';
