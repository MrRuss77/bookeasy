<?php
/**
 * Book Easy – handles the register and login forms (BACKEND)
 * Required by frontend/pages/register.php and login.php when POSTed.
 *
 * Each returns what the page needs to show the form again, or logs the user in
 * and redirects (Post/Redirect/Get).
 */

function handleRegisterForm(array $post, string $nextUrl): array
{
    if (!isValidCsrfToken($post['csrf_token'] ?? null)) {
        return ['errors' => ['form' => 'Your session has expired. Please try again.'], 'values' => []];
    }

    $result = registerUser($post);
    if (isset($result['errors'])) {
        return $result;
    }

    loginUser($result['user_id']);
    setFlash('success', 'Welcome to Book Easy! Your account has been created.');
    redirectTo($nextUrl);
}

function handleLoginForm(array $post, string $nextUrl): array
{
    if (!isValidCsrfToken($post['csrf_token'] ?? null)) {
        return ['error' => 'Your session has expired. Please try again.'];
    }

    $email    = formText($post, 'email');
    $password = is_string($post['password'] ?? null) ? $post['password'] : '';
    if ($email === '' || $password === '') {
        return ['error' => 'Please enter your email and password.'];
    }

    $result = attemptLogin($email, $password);
    if (isset($result['error'])) {
        return $result;
    }

    loginUser($result['user_id']);
    setFlash('success', 'Welcome back! You are logged in.');
    $role = (string) dbQuery('SELECT role FROM users WHERE user_id = ?', [$result['user_id']])->fetchColumn();
    redirectTo(urlAfterLogin($role, $nextUrl)); // admins go to the admin panel
}
