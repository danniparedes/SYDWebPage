<?php
/* AI CEO — STRATEGIC COMMAND — Digital Expert profile. Content lives in config/experts.php; markup in partials/expert-profile.php. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'ai-ceo',
    'title'       => 'AI CEO — Strategic Command',
    'description' => 'Meet the AI CEO, the Defensible BID Digital Expert who helps you see the whole bid pipeline.',
];
$expertKey = 'ai-ceo';
require SITE_ROOT . '/partials/head.php';
require SITE_ROOT . '/partials/expert-profile.php';
