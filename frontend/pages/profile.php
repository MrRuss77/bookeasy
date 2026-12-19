<?php
/**
 * Book Easy – Profile (edit your details and change your password)
 * URL: http://localhost/bookeasy/frontend/pages/profile.php
 *
 * Both forms are checked in JavaScript (profile.js) for quick feedback and
 * ALWAYS again in PHP (backend/handlers/profile.php) before anything is saved.
 */
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../../backend/includes/account.php';
require_once __DIR__ . '/../../backend/handlers/profile.php';

$user   = requireLogin();
$values = $user;   // what the details form shows
$errors = [];
$failedForm = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Redirects on success; otherwise returns the errors to show
    $result     = handleProfileForms($user, $_POST, url('pages/profile.php'));
    $failedForm = $result['form'];
    $errors     = $result['errors'];
    if ($result['values'] !== null) {
        $values = $result['values'];
    }
}

/** " is-invalid" and aria-invalid for a field with a server error. */
$invalidClass = fn(string $field) => isset($errors[$field]) ? ' is-invalid' : '';
$invalidAria  = fn(string $field) => isset($errors[$field]) ? ' aria-invalid="true"' : '';

$pageTitle      = 'My Profile – Book Easy';
$pageCss        = 'account';
$pageScripts    = ['validation', 'profile'];
$showSiteNav    = false;
$showSiteFooter = false;
$accountPage    = 'profile';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/account-layout-start.php';
?>

<header class="account-header">
    <div>
        <h1 class="account-header__title">My Profile</h1>
        <p class="account-header__text">Keep your contact details up to date so we can reach you about your trips.</p>
    </div>
</header>

<div class="profile-layout">
    <div class="profile-forms">
        <section class="panel" aria-labelledby="profile-form-title">
            <h2 class="panel__title" id="profile-form-title">Personal details</h2>

            <div class="form-message form-message--error" id="profile-message" role="alert" <?= $failedForm === 'details' ? '' : 'hidden' ?>>
                <?= e($errors['form'] ?? 'Please fix the highlighted fields.') ?>
            </div>

            <form class="profile-form" id="profile-form" method="post" action="<?= e(url('pages/profile.php')) ?>" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="form" value="details">

                <div class="form-group">
                    <label class="form-label" for="full-name">Full name</label>
                    <input class="form-control<?= $invalidClass('full_name') ?>" type="text" id="full-name" name="full_name"
                           value="<?= e($values['full_name']) ?>" autocomplete="name" maxlength="100"
                           aria-describedby="full-name-error"<?= $invalidAria('full_name') ?>>
                    <p class="field-error" id="full-name-error" aria-live="polite"><?= e($errors['full_name'] ?? '') ?></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email address</label>
                    <input class="form-control<?= $invalidClass('email') ?>" type="email" id="email" name="email"
                           value="<?= e($values['email']) ?>" autocomplete="email" maxlength="150"
                           aria-describedby="email-error"<?= $invalidAria('email') ?>>
                    <p class="field-error" id="email-error" aria-live="polite"><?= e($errors['email'] ?? '') ?></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Phone number <span class="optional">(optional)</span></label>
                    <div class="input-row">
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
                               value="<?= e($values['phone']) ?>" autocomplete="tel-national" inputmode="numeric" maxlength="15"
                               placeholder="<?= e(PHONE_FORMATS[$values['country_code']]['example']) ?>"
                               aria-describedby="phone-hint phone-error"<?= $invalidAria('phone') ?>>
                    </div>
                    <p class="form-hint" id="phone-hint"><?= e(PHONE_FORMATS[$values['country_code']]['rule']) ?></p>
                    <p class="field-error" id="phone-error" aria-live="polite"><?= e($errors['phone'] ?? '') ?></p>
                </div>

                <div class="profile-form__actions">
                    <a class="btn btn--outline" href="<?= e(url('pages/dashboard.php')) ?>">Cancel</a>
                    <button class="btn btn--primary" type="submit">Save Changes</button>
                </div>
            </form>
        </section>

        <section class="panel" aria-labelledby="password-form-title">
            <h2 class="panel__title" id="password-form-title">Change password</h2>

            <div class="form-message form-message--error" id="password-message" role="alert" <?= $failedForm === 'password' ? '' : 'hidden' ?>>
                <?= e($errors['form'] ?? 'Please fix the highlighted fields.') ?>
            </div>

            <form class="profile-form" id="password-form" method="post" action="<?= e(url('pages/profile.php')) ?>" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="form" value="password">

                <div class="form-group">
                    <label class="form-label" for="current-password">Current password</label>
                    <div class="input-with-button">
                        <input class="form-control<?= $invalidClass('current_password') ?>" type="password" id="current-password"
                               name="current_password" autocomplete="current-password" maxlength="72"
                               aria-describedby="current-password-error"<?= $invalidAria('current_password') ?>>
                        <?= passwordToggleButton('current-password') ?>
                    </div>
                    <p class="field-error" id="current-password-error" aria-live="polite"><?= e($errors['current_password'] ?? '') ?></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="new-password">New password</label>
                    <div class="input-with-button">
                        <input class="form-control<?= $invalidClass('new_password') ?>" type="password" id="new-password"
                               name="new_password" autocomplete="new-password" maxlength="72"
                               aria-describedby="new-password-hint new-password-error"<?= $invalidAria('new_password') ?>>
                        <?= passwordToggleButton('new-password') ?>
                    </div>
                    <p class="form-hint" id="new-password-hint">At least 8 characters with an uppercase and a lowercase letter, a number and a special character.</p>
                    <p class="field-error" id="new-password-error" aria-live="polite"><?= e($errors['new_password'] ?? '') ?></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="confirm-new-password">Confirm new password</label>
                    <div class="input-with-button">
                        <input class="form-control<?= $invalidClass('confirm_new_password') ?>" type="password" id="confirm-new-password"
                               name="confirm_new_password" autocomplete="new-password" maxlength="72"
                               aria-describedby="confirm-new-password-error"<?= $invalidAria('confirm_new_password') ?>>
                        <?= passwordToggleButton('confirm-new-password') ?>
                    </div>
                    <p class="field-error" id="confirm-new-password-error" aria-live="polite"><?= e($errors['confirm_new_password'] ?? '') ?></p>
                </div>

                <div class="profile-form__actions">
                    <button class="btn btn--primary" type="submit">Change Password</button>
                </div>
            </form>
        </section>
    </div>

    <aside class="panel profile-side" aria-label="Account summary">
        <span class="avatar avatar--lg" aria-hidden="true"><?= e(getInitials($user['full_name'])) ?></span>
        <p class="profile-card__name"><?= e($user['full_name']) ?></p>
        <p class="profile-card__since">Member since <?= e(date('F Y', strtotime($user['created_at']))) ?></p>
        <p class="profile-side__note">
            <?= icon('lock') ?>
            Your password is stored only as a secure hash. Nobody at Book Easy can see it.
        </p>
    </aside>
</div>

<?php
require __DIR__ . '/../includes/account-layout-end.php';
require __DIR__ . '/../includes/footer.php';
?>
