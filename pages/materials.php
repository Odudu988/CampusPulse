<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

campuspulse_require_auth();

$pageTitle = 'Course Materials';
$activePage = 'materials';
$isDashboard = true;

require_once dirname(__DIR__) . '/includes/header.php';

?>


<div class="dashboard-layout">

    <?php require dirname(__DIR__) . '/includes/sidebar.php'; ?>

    <section class="dashboard-main">

        <section class="dashboard-page materials-page">

    <div class="dashboard-heading">
        <div>
            <p class="dashboard-eyebrow">LEARNING RESOURCES</p>
            <h1>Course Materials</h1>
            <p>
                Access lecture notes, presentations and other
                resources shared by your lecturers.
            </p>
        </div>
    </div>

    <section class="materials-welcome">
        <div>
            <span class="materials-welcome-label">YOUR LEARNING SPACE</span>
            <h2>Everything you need for your courses.</h2>
            <p>
                Find learning resources organised by course,
                topic and academic session.
            </p>
        </div>
    </section>

    <section class="materials-section">

        <div class="materials-section-heading">
            <div>
                <h2>Browse materials</h2>
                <p>Resources for courses you are enrolled in.</p>
            </div>
        </div>

        <div class="materials-filters">
            <div class="materials-search">
                <label for="material-search">Search materials</label>
                <input
                    type="search"
                    id="material-search"
                    placeholder="Search by title or course..."
                    disabled
                >
            </div>

            <div class="materials-filter">
                <label for="material-type">Resource type</label>
                <select id="material-type" disabled>
                    <option>All resource types</option>
                    <option>PDF documents</option>
                    <option>Presentations</option>
                    <option>Word documents</option>
                    <option>Other files</option>
                </select>
            </div>
        </div>

        <div class="materials-empty">
            <div class="materials-empty-icon">▤</div>
            <h3>No course materials available</h3>
            <p>
                Materials uploaded by your lecturers will appear
                here once they become available.
            </p>
        </div>

    </section>

    <section class="materials-lower-grid">

        <div class="materials-section">
            <div class="materials-section-heading">
                <div>
                    <h2>Recently uploaded</h2>
                    <p>The latest resources shared with students.</p>
                </div>
            </div>

            <div class="materials-small-empty">
                <h3>No recent uploads</h3>
                <p>Newly uploaded materials will appear here.</p>
            </div>
        </div>

        <div class="materials-section">
            <div class="materials-section-heading">
                <div>
                    <h2>My courses</h2>
                    <p>Access resources organised by course.</p>
                </div>
            </div>

            <div class="materials-small-empty">
                <h3>Course list unavailable</h3>
                <p>
                    Your enrolled courses will appear here
                    when the academic database is connected.
                </p>
            </div>
        </div>

    </section>


        </section>

    </section>

</div>

<?php require dirname(__DIR__) . '/includes/mobile-nav.php'; ?>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>