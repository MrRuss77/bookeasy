<?php
/**
 * Book Easy – Forgot password page
 * URL: http://localhost/bookeasy/frontend/pages/forgot-password.php
 *
 * FRONTEND ONLY for now: JavaScript checks the email (assets/js/forgot-password.js).
 * In the backend phase this file will:
 *   1. look the email up in the users table,
 *   2. if it exists, save a random one-time token (password_resets table,
 *      expires after 30 minutes) and email a reset link containing it,
 *   3. ALWAYS show the same message, whether the email exists or not,
 *      so nobody can use this page to find out who has an account.
 * A separate reset-password.php page (opened from the email link) will
 * then let the user choose a new password.
 */
$pageTitle      = 'Forgot password – Book Easy';
$pageCss        = 'auth';
$pageScripts    = ['validation', 'forgot-password'];
$showSiteNav    = false;
$showSiteFooter = false;

require __DIR__ . '/../includes/header.php';

// Left photo panel (shared template: includes/auth-visual.php)
$authVisual = [
    'photo' => 'forgot',
    'title' => "Don't worry, it happens to every traveller",
    'text'  => 'Reset your password and get back to planning your next trip in a couple of minutes.',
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

            <span class="icon-box auth__icon"><?= icon('key') ?></span>
            <h1 class="auth__title">Forgot your password?</h1>
            <p class="auth__subtitle">Enter the email address you registered with and we'll send you a link to reset your password.</p>

            <form class="auth__form" id="forgot-form" action="<?= e(url('pages/forgot-password.php')) ?>" method="post" novalidate>
                <p class="form-message" id="forgot-message" role="status" hidden></p>

                <div class="form-group">
                    <label class="form-label" for="email">Email address</label>
                    <input class="form-control" type="email" id="email" name="email"
                           placeholder="you@example.com" autocomplete="email" maxlength="150"
                           required aria-describedby="email-error">
                    <p class="field-error" id="email-error" aria-live="polite"></p>
                </div>

                <button class="btn btn--primary btn--lg btn--block" type="submit">Send Reset Link</button>
            </form>

            <p class="auth__switch">
                <a class="auth__back" href="<?= e(url('pages/login.php')) ?>"><?= icon('arrow-left') ?> Back to log in</a>
            </p>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
