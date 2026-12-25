<?php

declare(strict_types=1);

$activePage = $activePage ?? '';

$sidebarLinks = [
    'dashboard' => [
        'label' => 'Dashboard',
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
    'timetable' => [
        'label' => 'Timetable',
        'url' => 'pages/timetable.php',
    ],
    'calendar' => [
        'label' => 'Calendar',
        'url' => 'pages/calendar.php',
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
        'label' => 'My Profile',
        'url' => 'pages/profile.php',
    ],
    'settings' => [
        'label' => 'Settings',
        'url' => 'pages/settings.php',
    ],
];

?>

<aside class="dashboard-sidebar">

    <p class="sidebar-heading">Student Menu</p>

    <nav class="sidebar-nav" aria-label="Student navigation">

        <?php foreach ($sidebarLinks as $key => $item): ?>

            <a
                href="<?= campuspulse_escape(campuspulse_url($item['url'])) ?>"
                class="<?= $activePage === $key ? 'active' : '' ?>"
                <?= $activePage === $key ? 'aria-current="page"' : '' ?>
            >
                <?= campuspulse_escape($item['label']) ?>
            </a>

        <?php endforeach; ?>

    </nav>

</aside>