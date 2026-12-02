<?php
/* CAPTURE ANALYST — Digital Expert profile. Content lives in config/experts.php; markup in partials/expert-profile.php. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'ai-capture-analyst',
    'title'       => 'Capture Analyst',
    'description' => 'Meet the Capture Analyst, the Defensible BID Digital Expert who assesses eligibility, competitive fit and team capacity.',
];
$expertKey = 'ai-capture-analyst';
require SITE_ROOT . '/partials/head.php';
require SITE_ROOT . '/partials/expert-profile.php';
