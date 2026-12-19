<?php
/**
 * Book Easy – handles the two forms on the profile page (BACKEND)
 * Required by frontend/pages/profile.php when a form is POSTed.
 *
 * 1. Check the CSRF token  2. Check every field in PHP  3. Save, then redirect
 * Returns ['form' => which form, 'values' => ..., 'errors' => ...] when the
 * form has to be shown again.
 */
function handleProfileForms(array $user, array $post, string $redirectUrl): array
{
    $form = ($post['form'] ?? '') === 'password' ? 'password' : 'details';

    if (!isValidCsrfToken($post['csrf_token'] ?? null)) {
        return ['form' => $form, 'values' => null, 'errors' => ['form' => 'Your session has expired. Please try again.']];
    }

    if ($form === 'password') {
        $errors = changePassword($user['user_id'], $post);
        if ($errors) {
            return ['form' => 'password', 'values' => null, 'errors' => $errors];
        }
        setFlash('success', 'Your password has been changed.');
        redirectTo($redirectUrl);
    }

    $result = validateProfile($post, $user['user_id']);
    if ($result['errors']) {
        return ['form' => 'details'] + $result;
    }

    saveProfile($user['user_id'], $result['values']);
    setFlash('success', 'Your profile has been saved.');
    redirectTo($redirectUrl);
}
