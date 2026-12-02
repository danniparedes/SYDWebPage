<?php
/* OPPORTUNITY SCOUT — Digital Expert profile. Content lives in config/experts.php; markup in partials/expert-profile.php. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'ai-opportunity-scout',
    'title'       => 'Opportunity Scout',
    'description' => 'Meet the Opportunity Scout, the Defensible BID Digital Expert who finds opportunities that fit your business.',
];
$expertKey = 'ai-opportunity-scout';
require SITE_ROOT . '/partials/head.php';
require SITE_ROOT . '/partials/expert-profile.php';
