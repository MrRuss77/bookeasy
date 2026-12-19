<?php
/**
 * Book Easy – Registration page
 * URL: http://localhost/bookeasy/frontend/pages/register.php
 *
 * JavaScript checks the form first (assets/js/register.js). PHP then
 * (backend/handlers/auth.php → backend/includes/auth.php):
 *   1. checks the CSRF token and every field again (never trust the browser),
 *   2. makes sure the email is not already registered,
 *   3. hashes the password with password_hash() and INSERTs the user
 *      with a prepared statement, then logs them in.
 */
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../../backend/includes/auth.php';
require_once __DIR__ . '/../../backend/handlers/auth.php';

$nextUrl = safeNextUrl($_POST['next'] ?? $_GET['next'] ?? '');

if (isLoggedIn()) {
    redirectTo($nextUrl);
}

$errors = [];
$values = ['full_name' => '', 'email' => '', 'country_code' => array_key_first(PHONE_FORMATS), 'phone' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = handleRegisterForm($_POST, $nextUrl); // logs in and redirects when it works
    $errors = $result['errors'];
    $values = array_merge($values, $result['values']);
}

/** " is-invalid" and aria-invalid for a field with a server error. */
$invalidClass = fn(string $field) => isset($errors[$field]) ? ' is-invalid' : '';
$invalidAria  = fn(string $field) => isset($errors[$field]) ? ' aria-invalid="true"' : '';

$pageTitle      = 'Create your account – Book Easy';
$pageCss        = 'auth';
$pageScripts    = ['validation', 'register'];
$showSiteNav    = false;   // the auth design has no navbar…
$showSiteFooter = false;   // …and no footer

require __DIR__ . '/../includes/header.php';

// Left photo panel (shared template: includes/auth-visual.php)
$authVisual = [
    'photo'    => 'register',
    'title'    => 'Join thousands of happy travellers',
    'benefits' => [
        ['icon' => 'route',    'text' => 'Customise every day of your itinerary'],
        ['icon' => 'bookmark', 'text' => 'Save packages and itineraries for later'],
        ['icon' => 'sun',      'text' => 'Live weather for your destination'],
        ['icon' => 'shield',   'text' => 'Secure payments and instant confirmation'],
    ],
];

// The phone format of the selected country (the first one by default)
$phoneFormat = PHONE_FORMATS[$values['country_code']];
?>

<div class="auth">
    <?php require __DIR__ . '/../includes/auth-visual.php'; ?>

    <!-- Right: the form -->
    <main class="auth__panel" id="main">
        <div class="auth__form-wrap">
            <a class="logo auth__mobile-logo" href="<?= e(url('index.php')) ?>" aria-label="Book Easy home">
                <span class="logo__mark"><?= icon('logo') ?></span>
                <span>Book<span class="logo__accent">Easy</span></span>
            </a>

            <h1 class="auth__title">Create your account</h1>
            <p class="auth__subtitle">It takes less than a minute. Start planning your trip today.</p>

            <!--
                method="post": passwords must never appear in the URL.
                novalidate: our JavaScript shows the messages instead of the browser pop-ups.
            -->
            <form class="auth__form" id="register-form" action="<?= e(url('pages/register.php')) ?>" method="post" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="next" value="<?= e($nextUrl) ?>">

                <p class="form-message form-message--error" id="register-message" role="alert" <?= $errors ? '' : 'hidden' ?>>
                    <?= e($errors['form'] ?? 'Please fix the highlighted fields.') ?>
                </p>

                <div class="form-group">
                    <label class="form-label" for="full-name">Full name</label>
                    <input class="form-control<?= $invalidClass('full_name') ?>" type="text" id="full-name" name="full_name"
                           value="<?= e($values['full_name']) ?>"
                           placeholder="e.g. Sita Sharma" autocomplete="name" maxlength="100"
                           required aria-describedby="full-name-error"<?= $invalidAria('full_name') ?>>
                    <p class="field-error" id="full-name-error" aria-live="polite"><?= e($errors['full_name'] ?? '') ?></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email address</label>
                    <input class="form-control<?= $invalidClass('email') ?>" type="email" id="email" name="email"
                           value="<?= e($values['email']) ?>"
                           placeholder="you@example.com" autocomplete="email" maxlength="150"
                           required aria-describedby="email-error"<?= $invalidAria('email') ?>>
                    <p class="field-error" id="email-error" aria-live="polite"><?= e($errors['email'] ?? '') ?></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Phone number <span class="optional">(optional)</span></label>
                    <div class="input-row">
                        <!-- Each option carries its own number format for JavaScript to use -->
                        <select class="form-control" id="country-code" name="country_code" aria-label="Country code">
                            <?php foreach (PHONE_FORMATS as $code => $format): ?>
                                <option value="<?= e($code) ?>" <?= $code === $values['country_code'] ? 'selected' : '' ?>
                                        data-pattern="<?= e($format['pattern']) ?>"
                                        data-example="<?= e($format['example']) ?>"
                                        data-rule="<?= e($format['rule']) ?>">
                                    <?= e($code . ' ' . $format['country']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input class="form-control<?= $invalidClass('phone') ?>" type="tel" id="phone" name="phone"
                               value="<?= e($values['phone']) ?>"
                               placeholder="<?= e($phoneFormat['example']) ?>" autocomplete="tel-national" inputmode="numeric" maxlength="15"
                               aria-describedby="phone-hint phone-error"<?= $invalidAria('phone') ?>>
                    </div>
                    <p class="form-hint" id="phone-hint"><?= e($phoneFormat['rule']) ?></p>
                    <p class="field-error" id="phone-error" aria-live="polite"><?= e($errors['phone'] ?? '') ?></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-with-button">
                        <!-- Passwords are never sent back to the page, even when the form has errors -->
                        <input class="form-control<?= $invalidClass('password') ?>" type="password" id="password" name="password"
                               autocomplete="new-password" maxlength="72"
                               required aria-describedby="password-rules password-error"<?= $invalidAria('password') ?>>
                        <?= passwordToggleButton('password') ?>
                    </div>
                    <!-- Ticks turn green as each rule is met (register.js) -->
                    <ul class="password-rules" id="password-rules" aria-label="Password must have">
                        <li data-rule="length">At least 8 characters</li>
                        <li data-rule="upper">One uppercase letter</li>
                        <li data-rule="lower">One lowercase letter</li>
                        <li data-rule="number">One number</li>
                        <li data-rule="special">One special character</li>
                    </ul>
                    <p class="field-error" id="password-error" aria-live="polite"><?= e($errors['password'] ?? '') ?></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirm-password">Confirm password</label>
                    <div class="input-with-button">
                        <input class="form-control<?= $invalidClass('confirm_password') ?>" type="password" id="confirm-password" name="confirm_password"
                               autocomplete="new-password" maxlength="72"
                               required aria-describedby="confirm-password-error"<?= $invalidAria('confirm_password') ?>>
                        <?= passwordToggleButton('confirm-password') ?>
                    </div>
                    <p class="field-error" id="confirm-password-error" aria-live="polite"><?= e($errors['confirm_password'] ?? '') ?></p>
                </div>

                <!-- TODO: link to real Terms and Privacy pages when they exist -->
                <label class="checkbox" for="terms">
                    <input type="checkbox" id="terms" name="terms" value="1" required aria-describedby="terms-error">
                    <span>I agree to the <a href="#">Terms &amp; Conditions</a> and <a href="#">Privacy Policy</a></span>
                </label>
                <p class="field-error" id="terms-error" aria-live="polite"><?= e($errors['terms'] ?? '') ?></p>

                <button class="btn btn--primary btn--lg btn--block" type="submit">Create Account</button>
            </form>

            <p class="auth__switch">Already have an account? <a href="<?= e(url('pages/login.php?next=' . urlencode($nextUrl))) ?>">Log in</a></p>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
