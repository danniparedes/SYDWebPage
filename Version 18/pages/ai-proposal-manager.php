<?php
/* PROPOSAL MANAGER — Digital Expert profile. Content lives in config/experts.php; markup in partials/expert-profile.php. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'ai-proposal-manager',
    'title'       => 'Proposal Manager',
    'description' => 'Meet the Proposal Manager, the Defensible BID Digital Expert who connects requirements to responses and evidence.',
];
$expertKey = 'ai-proposal-manager';
require SITE_ROOT . '/partials/head.php';
require SITE_ROOT . '/partials/expert-profile.php';
