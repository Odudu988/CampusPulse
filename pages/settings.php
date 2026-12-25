<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

campuspulse_require_auth();

$pageTitle = 'Settings';
$activePage = 'settings';
$isDashboard = true;

require_once dirname(__DIR__) . '/includes/header.php';

?>


<div class="dashboard-layout">

    <?php require dirname(__DIR__) . '/includes/sidebar.php'; ?>

    <section class="dashboard-main">

        <section class="dashboard-page settings-page">

    <div class="dashboard-heading">
        <div>
            <p class="dashboard-eyebrow">ACCOUNT PREFERENCES</p>
            <h1>Settings</h1>
            <p>
                Manage your account preferences, appearance
                and security settings.
            </p>
        </div>
    </div>

    <section class="settings-section">
        <div class="settings-section-heading">
            <h2>Account information</h2>
            <p>Basic information associated with your account.</p>
        </div>

        <div class="settings-information">
            <div class="settings-information-item">
                <span>Account email</span>
                <strong>Managed through your profile</strong>
            </div>

            <div class="settings-information-item">
                <span>Matriculation number</span>
                <strong>Managed through your profile</strong>
            </div>

            <div class="settings-information-item">
                <span>Account status</span>
                <strong>Managed by your institution</strong>
            </div>
        </div>
    </section>

    <section class="settings-section">
        <div class="settings-section-heading">
            <h2>Appearance</h2>
            <p>Choose how CampusPulse looks on your device.</p>
        </div>

        <div class="settings-option">
            <div>
                <h3>Theme preference</h3>
                <p>Choose between light mode and dark mode.</p>
            </div>

            <select disabled aria-label="Theme preference">
                <option>System default</option>
                <option>Light mode</option>
                <option>Dark mode</option>
            </select>
        </div>
    </section>

    <section class="settings-section">
        <div class="settings-section-heading">
            <h2>Notification preferences</h2>
            <p>Choose how you receive important updates.</p>
        </div>

        <div class="settings-option">
            <div>
                <h3>Email notifications</h3>
                <p>Receive important updates through email.</p>
            </div>
            <span class="settings-coming-soon">Coming soon</span>
        </div>

        <div class="settings-option">
            <div>
                <h3>In-app notifications</h3>
                <p>Receive updates inside CampusPulse.</p>
            </div>
            <span class="settings-coming-soon">Coming soon</span>
        </div>

        <div class="settings-option">
            <div>
                <h3>Event reminders</h3>
                <p>Receive reminders about upcoming events.</p>
            </div>
            <span class="settings-coming-soon">Coming soon</span>
        </div>
    </section>

    <section class="settings-section">
        <div class="settings-section-heading">
            <h2>Security</h2>
            <p>Manage your account protection.</p>
        </div>

        <div class="settings-option">
            <div>
                <h3>Change password</h3>
                <p>Update your account password securely.</p>
            </div>
            <button type="button" disabled>Change password</button>
        </div>

        <div class="settings-option">
            <div>
                <h3>Active sessions</h3>
                <p>Review devices currently signed in to your account.</p>
            </div>
            <button type="button" disabled>View sessions</button>
        </div>
    </section>

    <section class="settings-section">
        <div class="settings-section-heading">
            <h2>Account management</h2>
            <p>Information about your account and institutional access.</p>
        </div>

        <div class="settings-account-note">
            <h3>Account management is institution-controlled</h3>
            <p>
                Your institution manages account approval,
                suspension and deactivation. Contact the Help Centre
                if you need assistance.
            </p>
        </div>
    </section>

        </section>

    </section>

</div>

<?php require dirname(__DIR__) . '/includes/mobile-nav.php'; ?>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>