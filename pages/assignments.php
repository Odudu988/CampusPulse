<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

campuspulse_require_auth();

$pageTitle = 'Assignments';
$activePage = 'assignments';
$isDashboard = true;

require_once dirname(__DIR__) . '/includes/header.php';

?>

<div class="dashboard-layout">

<?php require dirname(__DIR__) . '/includes/sidebar.php'; ?>


    <!-- Main Content -->
    <section class="dashboard-main">

        <div class="dashboard-topbar">
            <div>
                <h1>Assignments</h1>
                <p class="text-muted">
                    Manage your coursework and submission deadlines.
                </p>
            </div>
        </div>


        <!-- Assignment Overview -->
        <section class="section">

            <h2 class="section-title">Assignment Overview</h2>

            <div class="stats-grid">

                <article class="stat-card">
                    <span class="stat-card-label">Total Assignments</span>
                    <strong class="stat-card-value">—</strong>
                    <span class="stat-card-note">Awaiting database connection</span>
                </article>

                <article class="stat-card">
                    <span class="stat-card-label">Pending</span>
                    <strong class="stat-card-value">—</strong>
                    <span class="stat-card-note">Awaiting assignment data</span>
                </article>

                <article class="stat-card">
                    <span class="stat-card-label">Submitted</span>
                    <strong class="stat-card-value">—</strong>
                    <span class="stat-card-note">Awaiting submission data</span>
                </article>

                <article class="stat-card">
                    <span class="stat-card-label">Graded</span>
                    <strong class="stat-card-value">—</strong>
                    <span class="stat-card-note">Awaiting grading data</span>
                </article>

            </div>

        </section>


        <!-- Assignment Status Guide -->
        <section class="dashboard-panel assignment-status-panel">

            <div class="panel-header">
                <h2>Submission Status Guide</h2>
            </div>

            <div class="status-guide">

                <div>
                    <span class="badge badge-warning">Pending</span>
                    <p>Awaiting your submission.</p>
                </div>

                <div>
                    <span class="badge badge-info">Submitted</span>
                    <p>Your work has been submitted.</p>
                </div>

                <div>
                    <span class="badge badge-success">Graded</span>
                    <p>Your lecturer has assessed your work.</p>
                </div>

                <div>
                    <span class="badge badge-danger">Overdue</span>
                    <p>The submission deadline has passed.</p>
                </div>

            </div>

        </section>


        <!-- Assignment List -->
        <section class="dashboard-panel assignment-list-panel">

            <div class="panel-header">
                <h2>My Assignments</h2>
                <span class="text-muted">All assignments</span>
            </div>

            <div class="assignment-empty">

                <div class="empty-icon" aria-hidden="true">A</div>

                <h3>No assignments available</h3>

                <p>
                    Assignments from your enrolled courses
                    will appear here when published by your lecturers.
                </p>

            </div>

        </section>


        <!-- Submission History -->
        <section class="dashboard-panel assignment-list-panel">

            <div class="panel-header">
                <h2>Submission History</h2>
            </div>

            <p class="text-muted">
                Your previous submissions, submission dates,
                feedback and grades will appear here.
            </p>

            <p class="text-muted">
                No submission history is available yet.
            </p>

        </section>

    </section>

</div>


<?php require dirname(__DIR__) . '/includes/mobile-nav.php'; ?>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>