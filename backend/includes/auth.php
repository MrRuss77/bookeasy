<?php
/**
 * Book Easy – accounts: register, log in, log out (BACKEND)
 *
 * How a login works:
 *   - Passwords are stored ONLY as a hash from password_hash(). The real
 *     password cannot be read back, even by us; password_verify() checks it.
 *   - After a successful login the session id is replaced
 *     (session_regenerate_id), so an id someone planted or saw earlier is useless.
 *   - The session only stores the user's id; their details are read from the
 *     database on each page, so changes show at once.
 *   - Wrong email and wrong password give the SAME message, so nobody can use
 *     the login form to find out who has an account.
 *   - After 5 failed tries for one email (or 20 from one computer) within
 *     15 minutes, logging in is paused, which makes guessing passwords very slow.
 */
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/validation.php';

const LOGIN_MAX_FAILS_PER_EMAIL = 5;
const LOGIN_MAX_FAILS_PER_IP    = 20;
const LOGIN_LOCK_MINUTES        = 15;
const SESSION_IDLE_SECONDS      = 7200; // logged out after 2 hours without activity

/* ---------- Who is logged in ---------- */

/**
 * The logged-in user (user_id, full_name, email, country_code, phone, role,
 * created_at), or null for a visitor.
 */
function currentUser(): ?array
{
    static $user = false; // false = not looked up yet in this request
    if ($user !== false) {
        return $user;
    }

    startSecureSession();
    $userId = $_SESSION['user_id'] ?? null;
    if (!is_int($userId)) {
        return $user = null;
    }

    if (time() - ($_SESSION['last_activity'] ?? 0) > SESSION_IDLE_SECONDS) {
        logoutUser();
        setFlash('info', 'You were logged out after 2 hours without activity. Please log in again.');
        return $user = null;
    }
    $_SESSION['last_activity'] = time();

    $row = dbQuery(
        'SELECT user_id, full_name, email, country_code, phone, role, created_at FROM users WHERE user_id = ?',
        [$userId]
    )->fetch();

    if (!$row) {
        logoutUser(); // the account no longer exists
        return $user = null;
    }

    $row['user_id']      = (int) $row['user_id'];
    $row['country_code'] = $row['country_code'] ?? array_key_first(PHONE_FORMATS);
    $row['phone']        = $row['phone'] ?? '';
    return $user = $row;
}

function isLoggedIn(): bool
{
    return currentUser() !== null;
}

/**
 * Pages for logged-in users call this first. Visitors are sent to the login
 * page, which brings them back here afterwards.
 */
function requireLogin(): array
{
    $user = currentUser();
    if ($user === null) {
        setFlash('info', 'Please log in to continue.');
        redirectTo(BASE_URL . 'pages/login.php?next=' . urlencode($_SERVER['REQUEST_URI'] ?? ''));
    }
    // Personal pages must not be kept in the browser cache: after logging out,
    // the Back button should not show someone's bookings.
    header('Cache-Control: no-store, private');
    return $user;
}

/**
 * Only allow "next" links back into this website. Otherwise an attacker could
 * send a link like login.php?next=https://evil.example and use our login page
 * to send people to a fake site (an "open redirect").
 */
function safeNextUrl($next): string
{
    $default = BASE_URL . 'pages/dashboard.php';
    if (!is_string($next) || $next === '' || strlen($next) > 500) {
        return $default;
    }
    $isOurPath = str_starts_with($next, BASE_URL)
        && !str_contains($next, '//')
        && !str_contains($next, '\\')
        && !preg_match('/[\x00-\x1F\x7F]/', $next);
    return $isOurPath ? $next : $default;
}

/** Admins manage the site; everyone else is a customer (users.role in MySQL). */
function isAdmin(?array $user): bool
{
    return ($user['role'] ?? '') === 'admin';
}

/**
 * Where to go after logging in. Admins always land in the admin panel;
 * customers go to the page they wanted, but never to an admin page.
 */
function urlAfterLogin(string $role, string $nextUrl): string
{
    $isAdminPage = str_starts_with($nextUrl, BASE_URL . 'admin/');
    if ($role === 'admin') {
        return $isAdminPage ? $nextUrl : BASE_URL . 'admin/dashboard.php';
    }
    return $isAdminPage ? BASE_URL . 'pages/dashboard.php' : $nextUrl;
}

/** Send the browser to another page and stop. 303 = "now GET this page". */
function redirectTo(string $url): void
{
    header('Location: ' . $url, true, 303);
    exit;
}

/* ---------- Register ---------- */

/**
 * Check the registration form and create the account.
 * Returns ['user_id' => id] on success, or ['errors' => [...], 'values' => [...]].
 */
function registerUser(array $input): array
{
    $result = validateAccountDetails($input);
    $values = $result['values'];
    $errors = $result['errors'] + validateNewPassword($input['password'] ?? null, $input['confirm_password'] ?? null);

    if (($input['terms'] ?? '') !== '1') {
        $errors['terms'] = 'Please accept the Terms & Conditions to continue.';
    }

    if (!isset($errors['email']) && emailIsTaken($values['email'])) {
        $errors['email'] = 'An account with this email already exists. Please log in instead.';
    }

    if ($errors) {
        return ['errors' => $errors, 'values' => $values];
    }

    try {
        dbQuery(
            'INSERT INTO users (full_name, email, password_hash, country_code, phone) VALUES (?, ?, ?, ?, ?)',
            [
                $values['full_name'],
                $values['email'],
                password_hash($input['password'], PASSWORD_DEFAULT),
                $values['phone'] !== '' ? $values['country_code'] : null,
                $values['phone'] !== '' ? $values['phone'] : null,
            ]
        );
    } catch (PDOException $error) {
        // 23000 = the UNIQUE rule on email: someone registered the same email a moment ago
        if ($error->getCode() === '23000') {
            return ['errors' => ['email' => 'An account with this email already exists. Please log in instead.'], 'values' => $values];
        }
        throw $error;
    }

    return ['user_id' => (int) db()->lastInsertId()];
}

/** True when another account (not $exceptUserId) already uses this email. */
function emailIsTaken(string $email, int $exceptUserId = 0): bool
{
    return (bool) dbQuery('SELECT 1 FROM users WHERE email = ? AND user_id <> ?', [$email, $exceptUserId])->fetchColumn();
}

/* ---------- Log in ---------- */

/**
 * Check an email and password.
 * Returns ['user_id' => id] on success, or ['error' => message].
 */
function attemptLogin(string $email, string $password): array
{
    $email = mb_strtolower(trim($email));
    $ip    = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    if (isLoginLocked($email, $ip)) {
        return ['error' => 'Too many failed attempts. Please wait ' . LOGIN_LOCK_MINUTES . ' minutes and try again.'];
    }

    $user = dbQuery('SELECT user_id, password_hash FROM users WHERE email = ?', [$email])->fetch();

    // When the email is unknown we still run password_verify() against a dummy
    // hash, so the answer takes the same time either way (no timing clue).
    $hash = $user['password_hash'] ?? dummyPasswordHash();
    $passwordIsRight = password_verify($password, $hash);

    if (!$user || !$passwordIsRight) {
        dbQuery('INSERT INTO login_attempts (email, ip_address) VALUES (?, ?)', [mb_substr($email, 0, 150), $ip]);
        return ['error' => 'Incorrect email or password.'];
    }

    // If PHP's recommended hashing gets stronger in future, upgrade this hash now
    if (password_needs_rehash($hash, PASSWORD_DEFAULT)) {
        dbQuery('UPDATE users SET password_hash = ? WHERE user_id = ?', [password_hash($password, PASSWORD_DEFAULT), $user['user_id']]);
    }

    dbQuery('DELETE FROM login_attempts WHERE email = ?', [$email]);
    return ['user_id' => (int) $user['user_id']];
}

function isLoginLocked(string $email, string $ip): bool
{
    // Old attempts are not needed any more
    dbQuery('DELETE FROM login_attempts WHERE attempted_at < NOW() - INTERVAL 1 DAY');

    $sinceSql = 'attempted_at > NOW() - INTERVAL ' . LOGIN_LOCK_MINUTES . ' MINUTE';
    $byEmail = (int) dbQuery("SELECT COUNT(*) FROM login_attempts WHERE email = ? AND $sinceSql", [$email])->fetchColumn();
    $byIp    = (int) dbQuery("SELECT COUNT(*) FROM login_attempts WHERE ip_address = ? AND $sinceSql", [$ip])->fetchColumn();

    return $byEmail >= LOGIN_MAX_FAILS_PER_EMAIL || $byIp >= LOGIN_MAX_FAILS_PER_IP;
}

function dummyPasswordHash(): string
{
    static $hash = null;
    return $hash ??= password_hash('not-a-real-password', PASSWORD_DEFAULT);
}

/**
 * Remember the user in the session. Called after register and login.
 * Itineraries customised before logging in are moved into the account.
 */
function loginUser(int $userId): void
{
    startSecureSession();
    session_regenerate_id(true);           // new session id: stops "session fixation"
    $_SESSION['user_id']       = $userId;
    $_SESSION['last_activity'] = time();
    unset($_SESSION['csrf_token']);        // a fresh CSRF token for the new login

    moveSessionItinerariesToAccount($userId);
}

/** Forget the user completely: session data, session cookie and session file. */
function logoutUser(): void
{
    startSecureSession();
    $_SESSION = [];
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 3600,
        'path'     => $cookie['path'],
        'secure'   => $cookie['secure'],
        'httponly' => $cookie['httponly'],
        'samesite' => $cookie['samesite'],
    ]);
    session_destroy();
}

/* ---------- Password change (profile page) ---------- */

/** Returns [field => message]; empty means the password was changed. */
function changePassword(int $userId, array $input): array
{
    $current = is_string($input['current_password'] ?? null) ? $input['current_password'] : '';
    $hash    = (string) dbQuery('SELECT password_hash FROM users WHERE user_id = ?', [$userId])->fetchColumn();

    $errors = [];
    if ($current === '') {
        $errors['current_password'] = 'Please enter your current password.';
    } elseif (!password_verify($current, $hash)) {
        $errors['current_password'] = 'Your current password is not correct.';
    }
    $errors += validateNewPassword($input['new_password'] ?? null, $input['confirm_new_password'] ?? null, 'new_password', 'confirm_new_password');

    if (!$errors && password_verify($input['new_password'], $hash)) {
        $errors['new_password'] = 'Choose a password different from your current one.';
    }
    if ($errors) {
        return $errors;
    }

    dbQuery('UPDATE users SET password_hash = ? WHERE user_id = ?', [password_hash($input['new_password'], PASSWORD_DEFAULT), $userId]);
    session_regenerate_id(true);
    return [];
}

// Needed by loginUser(); itinerary.php also uses currentUser() from this file
require_once __DIR__ . '/itinerary.php';
