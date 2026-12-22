<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

campuspulse_require_auth();

$isDashboard = true;
$pageTitle = 'Student Dashboard';
$activePage = 'dashboard';

$currentUser = campuspulse_current_user();

$studentName = $currentUser['full_name']
    ?? $currentUser['name']
    ?? 'Student';

require_once dirname(__DIR__) . '/includes/header.php';

?>

<div class="dashboard-layout">

    <!-- Desktop Sidebar -->
    <aside class="dashboard-sidebar">

        <p class="sidebar-heading">Student Menu</p>

        <nav class="sidebar-nav" aria-label="Student navigation">

            <a href="<?= campuspulse_escape(campuspulse_url('pages/dashboard.php')) ?>"
               class="active" aria-current="page">
                Dashboard
            </a>

            <a href="<?= campuspulse_escape(campuspulse_url('pages/announcements.php')) ?>">
                Announcements
            </a>

            <a href="<?= campuspulse_escape(campuspulse_url('pages/assignments.php')) ?>">
                Assignments
            </a>

            <a href="<?= campuspulse_escape(campuspulse_url('pages/timetable.php')) ?>">
                Timetable
            </a>

            <a href="<?= campuspulse_escape(campuspulse_url('pages/calendar.php')) ?>">
                Calendar
            </a>

            <a href="<?= campuspulse_escape(campuspulse_url('pages/events.php')) ?>">
                Events
            </a>

            <a href="<?= campuspulse_escape(campuspulse_url('pages/resources.php')) ?>">
                Course Materials
            </a>

            <a href="<?= campuspulse_escape(campuspulse_url('pages/help-centre.php')) ?>">
                Help Centre
            </a>

            <hr class="sidebar-divider">

            <a href="<?= campuspulse_escape(campuspulse_url('pages/profile.php')) ?>">
                My Profile
            </a>

        </nav>

    </aside>


    <!-- Main Dashboard Content -->
    <section class="dashboard-main">

        <div class="dashboard-topbar">

            <div>
                <h1>Dashboard</h1>
                <p class="text-muted">Your academic overview.</p>
            </div>

            <div class="dashboard-user">

                <div class="user-avatar" aria-hidden="true">
                    <?= campuspulse_escape(
                        strtoupper(substr($studentName, 0, 1))
                    ) ?>
                </div>

                <div>
                    <strong>
                        <?= campuspulse_escape($studentName) ?>
                    </strong>

                    <p class="text-muted">Student</p>
                </div>

            </div>

        </div>


        <!-- Welcome Banner -->
        <section class="welcome-banner">

            <h2>
                Welcome back,
                <?= campuspulse_escape($studentName) ?>!
            </h2>

            <p>
                Stay organised, keep track of your academics
                and stay connected with your campus.
            </p>

        </section>


        <!-- Statistics -->
        <section class="section">

            <h2 class="section-title">Academic Overview</h2>

            <div class="stats-grid">

                <article class="stat-card">
                    <span class="stat-card-label">
                        Enrolled Courses
                    </span>

                    <strong class="stat-card-value">—</strong>

                    <span class="stat-card-note">
                        Awaiting academic data
                    </span>
                </article>


                <article class="stat-card">
                    <span class="stat-card-label">
                        Pending Assignments
                    </span>

                    <strong class="stat-card-value">—</strong>

                    <span class="stat-card-note">
                        Awaiting assignment data
                    </span>
                </article>


                <article class="stat-card">
                    <span class="stat-card-label">
                        Upcoming Events
                    </span>

                    <strong class="stat-card-value">—</strong>

                    <span class="stat-card-note">
                        Awaiting event data
                    </span>
                </article>


                <article class="stat-card">
                    <span class="stat-card-label">
                        Unread Notifications
                    </span>

                    <strong class="stat-card-value">—</strong>

                    <span class="stat-card-note">
                        Awaiting notification data
                    </span>
                </article>

            </div>

        </section>


        <!-- Dashboard Panels -->
        <div class="dashboard-grid">


            <!-- Left Column -->
            <div class="dashboard-column">

                <section class="dashboard-panel">

                    <div class="panel-header">

                        <h2>Latest Announcements</h2>

                        <a class="panel-link"
                           href="<?= campuspulse_escape(campuspulse_url('pages/announcements.php')) ?>">
                            View all
                        </a>

                    </div>

                    <div class="announcement-list">

                        <div class="announcement-item">

                            <span class="badge badge-info">
                                Announcements
                            </span>

                            <h3>No announcements yet</h3>

                            <p>
                                University announcements will appear here
                                when they are published.
                            </p>

                            <span class="announcement-meta">
                                No announcement data available
                            </span>

                        </div>

                    </div>

                </section>


                <section class="dashboard-panel">

                    <div class="panel-header">
                        <h2>Recent Activity</h2>
                    </div>

                    <div class="activity-list">

                        <div class="activity-item">

                            <span class="activity-indicator"></span>

                            <div>
                                <p>
                                    Your recent academic activities
                                    will appear here.
                                </p>

                                <span class="activity-time">
                                    No activity recorded yet
                                </span>
                            </div>

                        </div>

                    </div>

                </section>

            </div>


            <!-- Right Column -->
            <div class="dashboard-column">

                <section class="dashboard-panel">

                    <div class="panel-header">
                        <h2>Quick Actions</h2>
                    </div>

                    <div class="quick-actions">

                        <a class="quick-action"
                           href="<?= campuspulse_escape(campuspulse_url('pages/assignments.php')) ?>">
                            View Assignments
                        </a>

                        <a class="quick-action"
                           href="<?= campuspulse_escape(campuspulse_url('pages/timetable.php')) ?>">
                            View Timetable
                        </a>

                        <a class="quick-action"
                           href="<?= campuspulse_escape(campuspulse_url('pages/calendar.php')) ?>">
                            Academic Calendar
                        </a>

                        <a class="quick-action"
                           href="<?= campuspulse_escape(campuspulse_url('pages/help-centre.php')) ?>">
                            Get Support
                        </a>

                    </div>

                </section>


                <section class="dashboard-panel">

                    <div class="panel-header">
                        <h2>Upcoming Deadlines</h2>
                    </div>

                    <p class="text-muted">
                        Assignment and academic deadlines
                        will appear here.
                    </p>

                </section>

            </div>

        </div>

    </section>

</div>


<!-- Mobile Bottom Navigation -->
<nav class="mobile-bottom-nav" aria-label="Mobile navigation">

    <a href="<?= campuspulse_escape(campuspulse_url('pages/dashboard.php')) ?>"
       class="active" aria-current="page">
        <span>Home</span>
    </a>

    <a href="<?= campuspulse_escape(campuspulse_url('pages/announcements.php')) ?>">
        <span>News</span>
    </a>

    <a href="<?= campuspulse_escape(campuspulse_url('pages/assignments.php')) ?>">
        <span>Tasks</span>
    </a>

    <a href="<?= campuspulse_escape(campuspulse_url('pages/calendar.php')) ?>">
        <span>Calendar</span>
    </a>

    <a href="<?= campuspulse_escape(campuspulse_url('pages/profile.php')) ?>">
        <span>Profile</span>
    </a>

</nav>


<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>