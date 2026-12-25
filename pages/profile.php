<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/auth.php';

campuspulse_require_auth();

$pageTitle = 'My Profile';
$activePage = 'profile';
$isDashboard = true;

$currentUser = campuspulse_current_user();

$studentName = $currentUser['full_name']
    ?? $currentUser['name']
    ?? 'Student';

$email = $currentUser['email'] ?? 'Not available';

$matricNumber = $currentUser['matric_number']
    ?? 'Not available';

$department = $currentUser['department']
    ?? 'Not available';

$faculty = $currentUser['faculty']
    ?? 'Not available';

$academicLevel = $currentUser['academic_level']
    ?? 'Not available';

$phone = $currentUser['phone']
    ?? 'Not available';

require_once dirname(__DIR__) . '/includes/header.php';

?>

<div class="dashboard-layout">


    <?php require dirname(__DIR__) . '/includes/sidebar.php'; ?>

    <!-- Main Content -->
    <section class="dashboard-main">

        <div class="dashboard-topbar">

            <div>
                <h1>My Profile</h1>
                <p class="text-muted">
                    View your personal and academic information.
                </p>
            </div>

        </div>


        <!-- Profile Summary -->
        <section class="dashboard-panel profile-summary">

            <div class="profile-avatar">
                <?= campuspulse_escape(
                    strtoupper(substr($studentName, 0, 1))
                ) ?>
            </div>

            <div>
                <h2><?= campuspulse_escape($studentName) ?></h2>

                <p class="text-muted">
                    Student Account
                </p>
            </div>

        </section>


        <!-- Personal Information -->
        <section class="dashboard-panel profile-section">

            <div class="panel-header">
                <h2>Personal Information</h2>
            </div>

            <div class="profile-details">

                <div class="profile-field">
                    <span>Full Name</span>
                    <strong>
                        <?= campuspulse_escape($studentName) ?>
                    </strong>
                </div>

                <div class="profile-field">
                    <span>Email Address</span>
                    <strong>
                        <?= campuspulse_escape($email) ?>
                    </strong>
                </div>

                <div class="profile-field">
                    <span>Phone Number</span>
                    <strong>
                        <?= campuspulse_escape($phone) ?>
                    </strong>
                </div>

            </div>

        </section>


        <!-- Academic Information -->
        <section class="dashboard-panel profile-section">

            <div class="panel-header">
                <h2>Academic Information</h2>
            </div>

            <div class="profile-details">

                <div class="profile-field">
                    <span>Matriculation Number</span>
                    <strong>
                        <?= campuspulse_escape($matricNumber) ?>
                    </strong>
                </div>

                <div class="profile-field">
                    <span>Faculty</span>
                    <strong>
                        <?= campuspulse_escape($faculty) ?>
                    </strong>
                </div>

                <div class="profile-field">
                    <span>Department</span>
                    <strong>
                        <?= campuspulse_escape($department) ?>
                    </strong>
                </div>

                <div class="profile-field">
                    <span>Academic Level</span>
                    <strong>
                        <?= campuspulse_escape($academicLevel) ?>
                    </strong>
                </div>

            </div>

        </section>


        <!-- Account Settings -->
        <section class="dashboard-panel profile-section">

            <div class="panel-header">
                <h2>Account Settings</h2>
            </div>

            <p class="text-muted">
                Account editing and password management
                will be available in a future update.
            </p>

            <a href="<?= campuspulse_escape(campuspulse_url('pages/change-password.php')) ?>"
               class="btn btn-outline">
                Change Password
            </a>

        </section>

    </section>

</div>


<?php require dirname(__DIR__) . '/includes/mobile-nav.php'; ?>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>