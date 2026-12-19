<?php
/**
 * Book Easy – sessions and CSRF protection (BACKEND)
 *
 * A session lets the server remember things between page loads for one browser
 * (who is logged in, a visitor's saved itinerary, one-time messages).
 *
 * CSRF ("cross-site request forgery"): another website could secretly send a form
 * to our site using the visitor's session. Every form that changes data therefore
 * includes a secret random token, and the server rejects the form if it doesn't match.
 */

/** Start the session with safe cookie settings (only once per request). */
function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1'); // ignore session ids the server did not create
    session_set_cookie_params([
        'lifetime' => 0,                                       // ends when the browser closes
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']),              // HTTPS only when the site uses HTTPS
        'httponly' => true,                                    // JavaScript cannot read the cookie
        'samesite' => 'Lax',                                   // not sent with forms from other sites
    ]);
    session_start();
}

/** The CSRF token for this session (created the first time it is needed). */
function csrfToken(): string
{
    startSecureSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** True when a submitted token matches this session's token. */
function isValidCsrfToken($token): bool
{
    startSecureSession();
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token); // compares in constant time
}

/**
 * "Flash" messages survive exactly one redirect, e.g. "Itinerary saved"
 * after Post/Redirect/Get.
 */
function setFlash(string $type, string $message): void
{
    startSecureSession();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function takeFlash(): ?array
{
    startSecureSession();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
