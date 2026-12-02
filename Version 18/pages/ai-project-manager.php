<?php
/* PROJECT MANAGER — Digital Expert profile. Content lives in config/experts.php; markup in partials/expert-profile.php. */
require_once dirname(__DIR__) . '/php/bootstrap.php';
$page = [
    'id'          => 'ai-project-manager',
    'title'       => 'Project Manager',
    'description' => 'Meet the Project Manager, the Defensible BID Digital Expert who carries proposal commitments into delivery.',
];
$expertKey = 'ai-project-manager';
require SITE_ROOT . '/partials/head.php';
require SITE_ROOT . '/partials/expert-profile.php';
