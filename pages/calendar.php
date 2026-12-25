<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

campuspulse_require_auth();

$pageTitle = 'Academic Calendar';
$activePage = 'calendar';
$isDashboard = true;

require_once dirname(__DIR__) . '/includes/header.php';

?>


<div class="dashboard-layout">

    <?php require dirname(__DIR__) . '/includes/sidebar.php'; ?>

    <section class="dashboard-main">

        <section class="dashboard-page calendar-page">

    <div class="dashboard-heading">
        <div>
            <p class="dashboard-eyebrow">STUDENT PORTAL</p>
            <h1>Academic Calendar</h1>
            <p>
                Keep track of important academic dates, university events
                and your personal reminders.
            </p>
        </div>
    </div>

    <section class="calendar-information">
        <div class="calendar-info-card">
            <span class="calendar-info-label">Academic session</span>
            <h2>Not available yet</h2>
            <p>Session information will appear here.</p>
        </div>

        <div class="calendar-info-card">
            <span class="calendar-info-label">Current semester</span>
            <h2>Not available yet</h2>
            <p>Semester information will appear here.</p>
        </div>
    </section>

    <section class="calendar-section">
        <div class="calendar-section-heading">
            <div>
                <h2>Academic calendar</h2>
                <p>Important dates published by your institution.</p>
            </div>
        </div>

        <div class="calendar-legend">
            <span><i class="calendar-dot resumption"></i> Resumption</span>
            <span><i class="calendar-dot registration"></i> Registration</span>
            <span><i class="calendar-dot examination"></i> Examinations</span>
            <span><i class="calendar-dot holiday"></i> Holidays</span>
            <span><i class="calendar-dot deadline"></i> Deadlines</span>
            <span><i class="calendar-dot event"></i> Events</span>
        </div>

        <div class="calendar-empty">
            <div class="calendar-empty-icon">▦</div>
            <h3>Calendar dates will appear here</h3>
            <p>
                Once your institution publishes its academic calendar,
                you will be able to view important dates and events here.
            </p>
        </div>
    </section>

    <section class="calendar-lower-grid">

        <div class="calendar-section upcoming-events">
            <div class="calendar-section-heading">
                <div>
                    <h2>Upcoming dates</h2>
                    <p>Important academic activities and deadlines.</p>
                </div>
            </div>

            <div class="calendar-empty compact">
                <h3>No upcoming dates</h3>
                <p>Published academic dates will appear here.</p>
            </div>
        </div>

        <div class="calendar-section personal-reminders">
            <div class="calendar-section-heading">
                <div>
                    <h2>Personal reminders</h2>
                    <p>Keep track of dates that matter to you.</p>
                </div>
            </div>

            <div class="calendar-empty compact">
                <h3>No reminders yet</h3>
                <p>
                    You will be able to create personal reminders
                    when this feature is connected.
                </p>
            </div>
        </div>

    </section>


        </section>

    </section>

</div>

<?php require dirname(__DIR__) . '/includes/mobile-nav.php'; ?>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>