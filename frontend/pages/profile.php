<?php
/**
 * Book Easy – Profile (view and edit your details)
 * URL: http://localhost/bookeasy/frontend/pages/profile.php
 *
 * The form is checked in JavaScript (profile.js) for quick feedback and
 * ALWAYS again in PHP (backend/handlers/profile.php) before anything is saved.
 * PREVIEW: changes are kept in this browser session until Phase 8.
 */
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../../backend/includes/packages.php';
require_once __DIR__ . '/../../backend/includes/session.php';
require_once __DIR__ . '/../../backend/includes/account.php';
require_once __DIR__ . '/../../backend/handlers/profile.php';

startSecureSession();

$user   = getCurrentUser();
$values = $user;   // what the form shows
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Redirects on success; otherwise returns the errors to show
    $result = handleProfileForm($_POST, url('pages/profile.php'));
    $errors = $result['errors'];
    if ($result['values'] !== null) {
        $values = $result['values'];
    }
}

$flash = takeFlash();

/** Extra attributes for an input that has a server-side error. */
$invalid = fn(string $field) => isset($errors[$field]) ? ' is-invalid' : '';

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
    <section class="panel" aria-labelledby="profile-form-title">
        <h2 class="panel__title" id="profile-form-title">Personal details</h2>

        <?php if ($flash): ?>
            <div class="form-message form-message--<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <div class="form-message form-message--error" id="profile-message" role="alert" <?= $errors ? '' : 'hidden' ?>>
            <?= isset($errors['form']) ? e($errors['form']) : 'Please fix the highlighted fields.' ?>
        </div>

        <form class="profile-form" id="profile-form" method="post" action="<?= e(url('pages/profile.php')) ?>" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

            <div class="form-group">
                <label class="form-label" for="full-name">Full name</label>
                <input class="form-control<?= $invalid('full_name') ?>" type="text" id="full-name" name="full_name"
                       value="<?= e($values['full_name']) ?>" autocomplete="name" maxlength="100"
                       aria-describedby="full-name-error" <?= isset($errors['full_name']) ? 'aria-invalid="true"' : '' ?>>
                <p class="field-error" id="full-name-error" aria-live="polite"><?= e($errors['full_name'] ?? '') ?></p>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email address</label>
                <input class="form-control<?= $invalid('email') ?>" type="email" id="email" name="email"
                       value="<?= e($values['email']) ?>" autocomplete="email" maxlength="150"
                       aria-describedby="email-error" <?= isset($errors['email']) ? 'aria-invalid="true"' : '' ?>>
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
                    <input class="form-control<?= $invalid('phone') ?>" type="tel" id="phone" name="phone"
                           value="<?= e($values['phone']) ?>" autocomplete="tel-national" inputmode="numeric" maxlength="15"
                           placeholder="<?= e(PHONE_FORMATS[$values['country_code']]['example']) ?>"
                           aria-describedby="phone-hint phone-error" <?= isset($errors['phone']) ? 'aria-invalid="true"' : '' ?>>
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

    <aside class="panel profile-side" aria-label="Account summary">
        <span class="avatar avatar--lg" aria-hidden="true"><?= e(getInitials($user['full_name'])) ?></span>
        <p class="profile-card__name"><?= e($user['full_name']) ?></p>
        <p class="profile-card__since">Member since <?= e(date('F Y', strtotime($user['created_at']))) ?></p>
        <p class="profile-side__note">
            <?= icon('lock') ?>
            Password changes will be added with secure login in Phase 8.
        </p>
    </aside>
</div>

<?php
require __DIR__ . '/../includes/account-layout-end.php';
require __DIR__ . '/../includes/footer.php';
?>
