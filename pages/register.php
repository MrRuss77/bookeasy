<?php
/**
 * Book Easy – Registration page
 * URL: http://localhost/bookeasy/pages/register.php
 *
 * FRONTEND ONLY for now: JavaScript checks the form (assets/js/register.js).
 * In the backend phase this file will also:
 *   1. check every field again in PHP (never trust the browser),
 *   2. make sure the email is not already registered,
 *   3. hash the password with password_hash() and INSERT into the users table.
 */
$pageTitle      = 'Create your account – Book Easy';
$pageCss        = 'auth';
$pageScripts    = ['validation', 'register'];
$showSiteNav    = false;   // the auth design has no navbar…
$showSiteFooter = false;   // …and no footer

require __DIR__ . '/../includes/header.php';

$benefits = [
    ['icon' => 'route',    'text' => 'Customise every day of your itinerary'],
    ['icon' => 'bookmark', 'text' => 'Save packages and itineraries for later'],
    ['icon' => 'sun',      'text' => 'Live weather for your destination'],
    ['icon' => 'shield',   'text' => 'Secure payments and instant confirmation'],
];

// The first country in the list is selected by default
$firstPhoneFormat = array_values(PHONE_FORMATS)[0];
?>

<div class="auth">
    <!-- Left: photo and benefits (hidden on small screens) -->
    <aside class="auth__visual" aria-label="Why join Book Easy">
        <a class="logo logo--on-dark" href="<?= e(url('index.php')) ?>" aria-label="Book Easy home">
            <span class="logo__mark"><?= icon('logo') ?></span>
            <span>Book<span class="logo__accent">Easy</span></span>
        </a>
        <div>
            <p class="auth__visual-title">Join thousands of happy travellers</p>
            <ul class="auth__benefits">
                <?php foreach ($benefits as $benefit): ?>
                    <li><span class="icon-box"><?= icon($benefit['icon']) ?></span><?= e($benefit['text']) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </aside>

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
                <p class="form-message" id="register-message" role="status" hidden></p>

                <div class="form-group">
                    <label class="form-label" for="full-name">Full name</label>
                    <input class="form-control" type="text" id="full-name" name="full_name"
                           placeholder="e.g. Sita Sharma" autocomplete="name" maxlength="100"
                           required aria-describedby="full-name-error">
                    <p class="field-error" id="full-name-error" aria-live="polite"></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email address</label>
                    <input class="form-control" type="email" id="email" name="email"
                           placeholder="you@example.com" autocomplete="email" maxlength="150"
                           required aria-describedby="email-error">
                    <p class="field-error" id="email-error" aria-live="polite"></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Phone number <span class="optional">(optional)</span></label>
                    <div class="input-row">
                        <!-- Each option carries its own number format for JavaScript to use -->
                        <select class="form-control" id="country-code" name="country_code" aria-label="Country code">
                            <?php foreach (PHONE_FORMATS as $code => $format): ?>
                                <option value="<?= e($code) ?>"
                                        data-pattern="<?= e($format['pattern']) ?>"
                                        data-example="<?= e($format['example']) ?>"
                                        data-rule="<?= e($format['rule']) ?>">
                                    <?= e($code . ' ' . $format['country']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input class="form-control" type="tel" id="phone" name="phone"
                               placeholder="<?= e($firstPhoneFormat['example']) ?>" autocomplete="tel-national" inputmode="numeric" maxlength="15"
                               aria-describedby="phone-hint phone-error">
                    </div>
                    <p class="form-hint" id="phone-hint"><?= e($firstPhoneFormat['rule']) ?></p>
                    <p class="field-error" id="phone-error" aria-live="polite"></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-with-button">
                        <input class="form-control" type="password" id="password" name="password"
                               autocomplete="new-password" maxlength="72"
                               required aria-describedby="password-rules password-error">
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
                    <p class="field-error" id="password-error" aria-live="polite"></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirm-password">Confirm password</label>
                    <div class="input-with-button">
                        <input class="form-control" type="password" id="confirm-password" name="confirm_password"
                               autocomplete="new-password" maxlength="72"
                               required aria-describedby="confirm-password-error">
                        <?= passwordToggleButton('confirm-password') ?>
                    </div>
                    <p class="field-error" id="confirm-password-error" aria-live="polite"></p>
                </div>

                <!-- TODO: link to real Terms and Privacy pages when they exist -->
                <label class="checkbox" for="terms">
                    <input type="checkbox" id="terms" name="terms" value="1" required aria-describedby="terms-error">
                    <span>I agree to the <a href="#">Terms &amp; Conditions</a> and <a href="#">Privacy Policy</a></span>
                </label>
                <p class="field-error" id="terms-error" aria-live="polite"></p>

                <button class="btn btn--primary btn--lg btn--block" type="submit">Create Account</button>
            </form>

            <p class="auth__switch">Already have an account? <a href="<?= e(url('pages/login.php')) ?>">Log in</a></p>
        </div>
    </main>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
