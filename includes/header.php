<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'Campus Portal';
$activePage = $activePage ?? '';

$navigation = [
    'dashboard' => [
        'label' => 'Dashboard',
        'url' => 'pages/dashboard.php',
    ],
    'announcements' => [
        'label' => 'Announcements',
        'url' => 'pages/announcements.php',
    ],
    'help' => [
        'label' => 'Help Centre',
        'url' => 'pages/help-centre.php',
    ],
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= campuspulse_escape($pageTitle) ?>
        | <?= campuspulse_escape(APP_NAME) ?>
    </title>

    <link rel="stylesheet" href="<?= campuspulse_escape(campuspulse_url('assets/css/style.css')) ?>">
    <?php if (!empty($isDashboard)): ?>
    <link rel="stylesheet" href="<?= campuspulse_escape(campuspulse_url('assets/css/dashboard.css')) ?>">
<?php endif; ?>
</head>
<body>

<header class="site-header">
    <div class="container">

        <a class="site-logo" href="<?= campuspulse_escape(campuspulse_url('index.php')) ?>">
            <?= campuspulse_escape(APP_NAME) ?>
        </a>

        <nav class="main-navigation" aria-label="Main navigation">
            <?php foreach ($navigation as $key => $item): ?>
                <a
                    href="<?= campuspulse_escape(campuspulse_url($item['url'])) ?>"
                    <?= $activePage === $key ? 'aria-current="page"' : '' ?>
                >
                    <?= campuspulse_escape($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>

    </div>
</header>

<main id="main-content" class="main-content">