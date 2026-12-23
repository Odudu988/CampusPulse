<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

campuspulse_require_auth();

$pageTitle = 'Announcements';
$activePage = 'announcements';
$isDashboard = true;

$currentUser = campuspulse_current_user();

$studentName = $currentUser['full_name']
    ?? $currentUser['name']
    ?? 'Student';

$categories = [
    'All',
    'Academic',
    'General',
    'Events',
    'Examinations',
    'Important',
];

require_once dirname(__DIR__) . '/includes/header.php';

?>

<div class="dashboard-layout">

    <?php require dirname(__DIR__) . '/includes/sidebar.php'; ?>

    <!-- Main Content -->
    <section class="dashboard-main">

        <div class="dashboard-topbar">

            <div>
                <h1>Announcements</h1>

                <p class="text-muted">
                    Stay informed about important campus updates.
                </p>
            </div>

        </div>


        <!-- Important Notice Area -->
        <section class="announcement-highlight">

            <div>
                <span class="badge badge-warning">
                    Important Notices
                </span>

                <h2>Stay updated with CampusPulse</h2>

                <p>
                    Important university announcements will be
                    highlighted here when published.
                </p>
            </div>

        </section>


        <!-- Category Filters -->
        <section class="announcement-filters">

            <h2>Browse Categories</h2>

            <div class="category-list">

                <?php foreach ($categories as $category): ?>

                    <button
                        type="button"
                        class="category-button <?= $category === 'All' ? 'active' : '' ?>"
                        disabled
                    >
                        <?= campuspulse_escape($category) ?>
                    </button>

                <?php endforeach; ?>

            </div>

            <p class="text-muted filter-note">
                Category filtering will become interactive
                when announcements are connected to the database.
            </p>

        </section>


        <!-- Announcement List -->
        <section class="dashboard-panel">

            <div class="panel-header">

                <h2>Latest Updates</h2>

                <span class="text-muted">
                    Announcement feed
                </span>

            </div>

            <div class="announcement-empty">

                <div class="empty-icon" aria-hidden="true">
                    i
                </div>

                <h3>No announcements available</h3>

                <p>
                    There are currently no published announcements.
                    Check back later for updates from your institution.
                </p>

            </div>

        </section>

    </section>

</div>

<?php require dirname(__DIR__) . '/includes/mobile-nav.php'; ?>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>