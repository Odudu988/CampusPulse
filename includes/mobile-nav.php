<?php

declare(strict_types=1);

$activePage = $activePage ?? '';

$mobileLinks = [
    'dashboard' => [
        'label' => 'Home',
        'url' => 'pages/dashboard.php',
    ],
    'announcements' => [
        'label' => 'Announcements',
        'url' => 'pages/announcements.php',
    ],
    'assignments' => [
        'label' => 'Assignments',
        'url' => 'pages/assignments.php',
    ],
    'calendar' => [
        'label' => 'Calendar',
        'url' => 'pages/calendar.php',
    ],
];

?>

<nav class="mobile-bottom-nav" aria-label="Mobile navigation">

    <?php foreach ($mobileLinks as $key => $item): ?>

        <a
            href="<?= campuspulse_escape(campuspulse_url($item['url'])) ?>"
            class="<?= $activePage === $key ? 'active' : '' ?>"
            <?= $activePage === $key ? 'aria-current="page"' : '' ?>
        >
            <?= campuspulse_escape($item['label']) ?>
        </a>

    <?php endforeach; ?>

    <details class="mobile-more">

        <summary>More</summary>

        <div class="mobile-more-menu">

            <a href="<?= campuspulse_escape(campuspulse_url('pages/timetable.php')) ?>">
                Timetable
            </a>

            <a href="<?= campuspulse_escape(campuspulse_url('pages/events.php')) ?>">
                Events
            </a>

            <a href="<?= campuspulse_escape(campuspulse_url('pages/materials.php')) ?>">
                Course Materials
            </a>

            <a href="<?= campuspulse_escape(campuspulse_url('pages/help.php')) ?>">
                Help Centre
            </a>

            <a href="<?= campuspulse_escape(campuspulse_url('pages/profile.php')) ?>">
                Profile
            </a>

        </div>

    </details>

</nav>