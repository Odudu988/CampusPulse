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

$moreLinks = [
    'timetable' => [
        'label' => 'Timetable',
        'url' => 'pages/timetable.php',
    ],
    'events' => [
        'label' => 'Events',
        'url' => 'pages/events.php',
    ],
    'materials' => [
        'label' => 'Course Materials',
        'url' => 'pages/materials.php',
    ],
    'notifications' => [
        'label' => 'Notifications',
        'url' => 'pages/notifications.php',
    ],
    'help' => [
        'label' => 'Help Centre',
        'url' => 'pages/help.php',
    ],
    'profile' => [
        'label' => 'Profile',
        'url' => 'pages/profile.php',
    ],
    'settings' => [
        'label' => 'Settings',
        'url' => 'pages/settings.php',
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

    <details
        class="mobile-more"
        <?= isset($moreLinks[$activePage]) ? 'open' : '' ?>
    >

        <summary>More</summary>

        <div class="mobile-more-menu">

            <?php foreach ($moreLinks as $key => $item): ?>

                <a
                    href="<?= campuspulse_escape(campuspulse_url($item['url'])) ?>"
                    class="<?= $activePage === $key ? 'active' : '' ?>"
                    <?= $activePage === $key ? 'aria-current="page"' : '' ?>
                >
                    <?= campuspulse_escape($item['label']) ?>
                </a>

            <?php endforeach; ?>

        </div>

    </details>

</nav>