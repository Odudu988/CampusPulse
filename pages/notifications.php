<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

campuspulse_require_auth();

$pageTitle = 'Notifications';
$activePage = 'notifications';
$isDashboard = true;

require_once dirname(__DIR__) . '/includes/header.php';

?>


<div class="dashboard-layout">

    <?php require dirname(__DIR__) . '/includes/sidebar.php'; ?>

    <section class="dashboard-main">

        <section class="dashboard-page notifications-page">

    <div class="dashboard-heading">
        <div>
            <p class="dashboard-eyebrow">STAY UPDATED</p>
            <h1>Notifications</h1>
            <p>
                Keep track of important academic updates,
                activities and account information.
            </p>
        </div>
    </div>

    <section class="notification-overview">
        <div class="notification-overview-card">
            <span class="notification-overview-label">Total notifications</span>
            <h2>—</h2>
            <p>Your notification history.</p>
        </div>

        <div class="notification-overview-card">
            <span class="notification-overview-label">Unread notifications</span>
            <h2>—</h2>
            <p>Updates you haven't read yet.</p>
        </div>
    </section>

    <section class="notifications-section">

        <div class="notifications-section-heading">
            <div>
                <h2>All notifications</h2>
                <p>Your recent updates will appear here.</p>
            </div>

            <button type="button" disabled>
                Mark all as read
            </button>
        </div>

        <div class="notification-filters">
            <span class="notification-filter active">All</span>
            <span class="notification-filter">Unread</span>
            <span class="notification-filter">Academic</span>
            <span class="notification-filter">Events</span>
            <span class="notification-filter">Account</span>
        </div>

        <div class="notifications-empty">
            <div class="notifications-empty-icon">♧</div>
            <h3>No notifications yet</h3>
            <p>
                When there are important updates from your institution,
                they will appear here.
            </p>
        </div>

    </section>

    <section class="notification-preferences">
        <div>
            <h2>Notification preferences</h2>
            <p>
                Notification delivery preferences will be available
                when the notification system is implemented.
            </p>
        </div>

        <span class="notification-preferences-status">
            Coming soon
        </span>
    </section>


        </section>

    </section>

</div>

<?php require dirname(__DIR__) . '/includes/mobile-nav.php'; ?>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>