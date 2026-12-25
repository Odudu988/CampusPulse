<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

campuspulse_require_auth();

$pageTitle = 'Campus Events';
$activePage = 'events';
$isDashboard = true;

require_once dirname(__DIR__) . '/includes/header.php';

?>


<div class="dashboard-layout">

    <?php require dirname(__DIR__) . '/includes/sidebar.php'; ?>

    <section class="dashboard-main">

        <section class="dashboard-page events-page">

    <div class="dashboard-heading">
        <div>
            <p class="dashboard-eyebrow">CAMPUS LIFE</p>
            <h1>Campus Events</h1>
            <p>
                Discover activities, programmes and opportunities
                happening around your university.
            </p>
        </div>
    </div>

    <section class="events-welcome">
        <div>
            <span class="events-welcome-label">GET INVOLVED</span>
            <h2>Make the most of your campus experience.</h2>
            <p>
                Stay informed about academic programmes, student activities,
                competitions, workshops and university events.
            </p>
        </div>
    </section>

    <section class="events-section">

        <div class="events-section-heading">
            <div>
                <h2>Explore events</h2>
                <p>Browse activities organised by your institution.</p>
            </div>
        </div>

        <div class="events-categories">
            <span class="event-category">Academic</span>
            <span class="event-category">Technology</span>
            <span class="event-category">Career</span>
            <span class="event-category">Sports</span>
            <span class="event-category">Social</span>
            <span class="event-category">Religious</span>
            <span class="event-category">Other</span>
        </div>

        <div class="events-empty">
            <div class="events-empty-icon">✦</div>
            <h3>No events available yet</h3>
            <p>
                University events will appear here when organisers
                publish them.
            </p>
        </div>

    </section>

    <section class="events-lower-grid">

        <div class="events-section">
            <div class="events-section-heading">
                <div>
                    <h2>Upcoming events</h2>
                    <p>Events scheduled for the coming days.</p>
                </div>
            </div>

            <div class="events-small-empty">
                <h3>Nothing scheduled yet</h3>
                <p>Newly published events will appear here.</p>
            </div>
        </div>

        <div class="events-section">
            <div class="events-section-heading">
                <div>
                    <h2>My registrations</h2>
                    <p>Keep track of events you have registered for.</p>
                </div>
            </div>

            <div class="events-small-empty">
                <h3>No registrations yet</h3>
                <p>
                    Your registered events and their details
                    will appear here.
                </p>
            </div>
        </div>

    </section>


        </section>

    </section>

</div>

<?php require dirname(__DIR__) . '/includes/mobile-nav.php'; ?>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>