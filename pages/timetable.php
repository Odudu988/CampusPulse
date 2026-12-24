<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

campuspulse_require_auth();

$pageTitle = 'Timetable';
$activePage = 'timetable';
$isDashboard = true;

require_once dirname(__DIR__) . '/includes/header.php';

?>

<div class="dashboard-layout">

    
<?php require dirname(__DIR__) . '/includes/sidebar.php'; ?>

    <!-- Main Content -->
    <section class="dashboard-main">

        <div class="dashboard-topbar">
            <div>
                <h1>My Timetable</h1>
                <p class="text-muted">
                    Keep track of your lectures and academic schedule.
                </p>
            </div>
        </div>


        <!-- Timetable Information -->
        <section class="dashboard-panel timetable-information">

            <div>
                <span class="text-muted">Academic Session</span>
                <strong>Not yet assigned</strong>
            </div>

            <div>
                <span class="text-muted">Semester</span>
                <strong>Not yet assigned</strong>
            </div>

            <div>
                <span class="text-muted">Academic Level</span>
                <strong>Not yet assigned</strong>
            </div>

        </section>


        <!-- Schedule Controls -->
        <section class="dashboard-panel timetable-controls">

            <div>
                <h2>Weekly Schedule</h2>
                <p class="text-muted">
                    Your scheduled lectures will appear below.
                </p>
            </div>

            <label for="semester-filter">Semester</label>

            <select id="semester-filter" class="form-control" disabled>
                <option>Semester selection coming soon</option>
            </select>

        </section>


        <!-- Weekly Timetable -->
        <section class="dashboard-panel">

            <div class="panel-header">
                <h2>Lecture Schedule</h2>
                <span class="badge badge-info">Weekly View</span>
            </div>

            <div class="timetable-empty">

                <div class="empty-icon" aria-hidden="true">T</div>

                <h3>No timetable available</h3>

                <p>
                    Your lecture timetable will appear here
                    once your institution publishes the schedule.
                </p>

            </div>

        </section>


        <!-- Timetable Information -->
        <section class="dashboard-panel timetable-note">

            <h2>Schedule Information</h2>

            <ul>
                <li>Lecture times and venues will be displayed for each course.</li>
                <li>Timetable changes will be communicated through notifications.</li>
                <li>Only schedules associated with your enrolled courses will be displayed.</li>
                <li>Previous semester schedules will remain available where permitted.</li>
            </ul>

        </section>

    </section>

</div>


<?php require dirname(__DIR__) . '/includes/mobile-nav.php'; ?>


<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>