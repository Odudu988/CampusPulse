<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

campuspulse_require_auth();

$pageTitle = 'Help Centre';
$activePage = 'help';
$isDashboard = true;

require_once dirname(__DIR__) . '/includes/header.php';

?>


<div class="dashboard-layout">

    <?php require dirname(__DIR__) . '/includes/sidebar.php'; ?>

    <section class="dashboard-main">

        <section class="dashboard-page help-page">

    <div class="dashboard-heading">
        <div>
            <p class="dashboard-eyebrow">STUDENT SUPPORT</p>
            <h1>Help Centre</h1>
            <p>
                Find answers, report problems and get assistance
                with your university portal.
            </p>
        </div>
    </div>

    <section class="help-welcome">
        <div>
            <span class="help-welcome-label">WE ARE HERE TO HELP</span>
            <h2>What can we help you with?</h2>
            <p>
                Explore helpful resources or contact the support
                team when you need assistance.
            </p>
        </div>

        <div class="help-search">
            <input
                type="search"
                placeholder="Search frequently asked questions..."
                aria-label="Search frequently asked questions"
                disabled
            >
        </div>
    </section>

    <section class="help-section">

        <div class="help-section-heading">
            <div>
                <h2>Browse help categories</h2>
                <p>Find guidance based on the issue you're experiencing.</p>
            </div>
        </div>

        <div class="help-category-grid">

            <div class="help-category-card">
                <span class="help-category-icon">01</span>
                <h3>Account & Login</h3>
                <p>Passwords, account access and profile information.</p>
            </div>

            <div class="help-category-card">
                <span class="help-category-icon">02</span>
                <h3>Registration</h3>
                <p>Student registration, verification and approvals.</p>
            </div>

            <div class="help-category-card">
                <span class="help-category-icon">03</span>
                <h3>Assignments</h3>
                <p>Assignment instructions, submissions and grades.</p>
            </div>

            <div class="help-category-card">
                <span class="help-category-icon">04</span>
                <h3>Course Materials</h3>
                <p>Accessing notes, presentations and learning resources.</p>
            </div>

            <div class="help-category-card">
                <span class="help-category-icon">05</span>
                <h3>Timetable & Calendar</h3>
                <p>Class schedules, academic dates and reminders.</p>
            </div>

            <div class="help-category-card">
                <span class="help-category-icon">06</span>
                <h3>Events & Notifications</h3>
                <p>Event registration and important portal updates.</p>
            </div>

        </div>

    </section>

    <section class="help-lower-grid">

        <div class="help-section">
            <div class="help-section-heading">
                <div>
                    <h2>Frequently asked questions</h2>
                    <p>Answers to common student questions.</p>
                </div>
            </div>

            <div class="help-empty">
                <h3>FAQs coming soon</h3>
                <p>
                    Helpful answers will be published here
                    by your institution's support team.
                </p>
            </div>
        </div>

        <div class="help-section">
            <div class="help-section-heading">
                <div>
                    <h2>My support tickets</h2>
                    <p>Track issues you've reported.</p>
                </div>
            </div>

            <div class="help-empty">
                <h3>No support tickets</h3>
                <p>
                    Your submitted support requests and their
                    current status will appear here.
                </p>
            </div>
        </div>

    </section>

    <section class="help-contact">
        <div>
            <h2>Still need assistance?</h2>
            <p>
                You will be able to submit a support ticket
                and communicate directly with the support team.
            </p>
        </div>

        <button type="button" disabled>
            Submit a support ticket
        </button>
    </section>


        </section>

    </section>

</div>

<?php require dirname(__DIR__) . '/includes/mobile-nav.php'; ?>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>