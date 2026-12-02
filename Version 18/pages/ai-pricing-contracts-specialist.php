<?php
/* PRICING & CONTRACTS SPECIALIST — Digital Expert profile. Content lives in config/experts.php; markup in partials/expert-profile.php. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'ai-pricing-contracts-specialist',
    'title'       => 'Pricing & Contracts Specialist',
    'description' => 'Meet the Pricing & Contracts Specialist, the Defensible BID Digital Expert who organizes rates, costs and pricing assumptions.',
];
$expertKey = 'ai-pricing-contracts-specialist';
require SITE_ROOT . '/partials/head.php';
require SITE_ROOT . '/partials/expert-profile.php';
