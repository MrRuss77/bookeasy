<?php
/**
 * Book Easy – handles the profile form (BACKEND)
 * Required by frontend/pages/profile.php when the form is POSTed.
 *
 * 1. Check the CSRF token  2. Check every field in PHP  3. Save, then redirect
 * Returns the values and errors when the form has to be shown again.
 */
function handleProfileForm(array $post, string $redirectUrl): array
{
    if (!isValidCsrfToken($post['csrf_token'] ?? null)) {
        return ['values' => null, 'errors' => ['form' => 'Your session has expired. Please try again.']];
    }

    $result = validateProfile($post);
    if ($result['errors']) {
        return $result;
    }

    saveProfile($result['values']);
    setFlash('success', 'Profile saved for this browser session. It will be saved to your account once login is connected.');
    header('Location: ' . $redirectUrl, true, 303);
    exit;
}
