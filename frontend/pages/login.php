<?php
/**
 * Book Easy – Login page
 * URL: http://localhost/bookeasy/frontend/pages/login.php
 *
 * FRONTEND ONLY for now: JavaScript checks the form (assets/js/login.js).
 * In the backend phase this file will also:
 *   1. find the user by email and check the password with password_verify(),
 *   2. show ONE general error ("Incorrect email or password") so attackers
 *      cannot find out which emails are registered,
 *   3. start a session (session_regenerate_id) and send the user to their dashboard.
 */
$pageTitle      = 'Log in – Book Easy';
$pageCss        = 'auth';
$pageScripts    = ['validation', 'login'];
$showSiteNav    = false;
$showSiteFooter = false;

require __DIR__ . '/../includes/header.php';

// Left photo panel (shared template: includes/auth-visual.php)
$authVisual = [
    'photo'      => 'login',
    'title'      => 'Your next adventure starts here',
    'text'       => 'Log in to pick up where you left off: your bookings, saved itineraries and trip updates are waiting.',
    'showRating' => true,
];
?>

<div class="auth">
    <?php require __DIR__ . '/../includes/auth-visual.php'; ?>

    <main class="auth__panel" id="main">
        <div class="auth__form-wrap">
            <a class="logo auth__mobile-logo" href="<?= e(url('index.php')) ?>" aria-label="Book Easy home">
                <span class="logo__mark"><?= icon('logo') ?></span>
                <span>Book<span class="logo__accent">Easy</span></span>
            </a>

            <h1 class="auth__title">Welcome back</h1>
            <p class="auth__subtitle">Log in to manage your bookings and saved itineraries.</p>

            <!-- method="post" keeps the password out of the URL; novalidate lets our JS show the messages -->
            <form class="auth__form" id="login-form" action="<?= e(url('pages/login.php')) ?>" method="post" novalidate>
                <p class="form-message" id="login-message" role="status" hidden></p>

                <div class="form-group">
                    <label class="form-label" for="email">Email address</label>
                    <input class="form-control" type="email" id="email" name="email"
                           placeholder="you@example.com" autocomplete="email" maxlength="150"
                           required aria-describedby="email-error">
                    <p class="field-error" id="email-error" aria-live="polite"></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-with-button">
                        <!-- "current-password" lets password managers fill in the saved password -->
                        <input class="form-control" type="password" id="password" name="password"
                               autocomplete="current-password" maxlength="72"
                               required aria-describedby="password-error">
                        <?= passwordToggleButton('password') ?>
                    </div>
                    <p class="field-error" id="password-error" aria-live="polite"></p>
                </div>

                <div class="auth__row">
                    <label class="checkbox" for="remember">
                        <input type="checkbox" id="remember" name="remember" value="1">
                        <span>Remember me</span>
                    </label>
                    <a class="auth__link" href="<?= e(url('pages/forgot-password.php')) ?>">Forgot password?</a>
                </div>

                <button class="btn btn--primary btn--lg btn--block" type="submit">Log In</button>
            </form>

            <p class="auth__switch">Don't have an account? <a href="<?= e(url('pages/register.php')) ?>">Register</a></p>
            <p class="auth__note"><?= icon('shield') ?> We never share your details with anyone.</p>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
