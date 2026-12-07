<?php
/* LEGAL — Digital Expert profile. Content lives in config/experts.php; markup in partials/expert-profile.php. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'ai-legal',
    'title'       => 'Legal',
    'description' => 'Meet Legal, the SYD Bid Digital Expert who reviews solicitation terms against regulatory requirements.',
];
$expertKey = 'ai-legal';
require SITE_ROOT . '/partials/head.php';
require SITE_ROOT . '/partials/expert-profile.php';
