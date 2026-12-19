<?php
/**
 * Book Easy – server-side checks for account forms (BACKEND)
 *
 * The same rules are in frontend/assets/js/validation.js so users see problems
 * straight away, but ONLY these PHP checks decide what is saved: anyone can
 * switch JavaScript off or send a form with a script.
 */

const PASSWORD_MIN_LENGTH = 8;
const PASSWORD_MAX_BYTES  = 72; // password_hash() (bcrypt) ignores anything after 72 bytes

/** Text from a form field, trimmed; '' when missing or not text. */
function formText(array $input, string $key): string
{
    return is_string($input[$key] ?? null) ? trim($input[$key]) : '';
}

/**
 * Name, email and phone (used by register and profile).
 * Returns ['values' => [...], 'errors' => [field => message]].
 */
function validateAccountDetails(array $input): array
{
    $errors = [];

    // Full name: letters in any language (\p{L}) and accent/vowel marks (\p{M});
    // several spaces in a row become one
    $fullName = preg_replace('/\s+/u', ' ', formText($input, 'full_name'));
    if ($fullName === '') {
        $errors['full_name'] = 'Please enter your full name.';
    } elseif (mb_strlen($fullName) < 2) {
        $errors['full_name'] = 'Name must be at least 2 characters.';
    } elseif (mb_strlen($fullName) > 100) {
        $errors['full_name'] = 'Name can be at most 100 characters.';
    } elseif (!preg_match("/^\\p{L}[\\p{L}\\p{M} .'-]*$/u", $fullName)) {
        $errors['full_name'] = 'Use letters, spaces, hyphens (-) or apostrophes (\') only.';
    }

    // Email: PHP's built-in check, plus the column length. Stored in lower case
    // so "Sita@Example.com" and "sita@example.com" are the same account.
    $email = mb_strtolower(formText($input, 'email'));
    if ($email === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (mb_strlen($email) > 150 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Enter a valid email, e.g. name@example.com.';
    }

    // Phone: optional; must match the chosen country's format (config.php)
    $countryCode = formText($input, 'country_code');
    if (!isset(PHONE_FORMATS[$countryCode])) {
        $errors['phone'] = 'Choose a country code from the list.';
        $countryCode = array_key_first(PHONE_FORMATS);
    }
    $phone = preg_replace('/[\s-]/', '', formText($input, 'phone'));
    if ($phone !== '' && !isset($errors['phone'])) {
        $format = PHONE_FORMATS[$countryCode];
        if (!ctype_digit($phone)) {
            $errors['phone'] = 'Phone number can contain digits only.';
        } elseif (!preg_match('/' . $format['pattern'] . '/', $phone)) {
            $errors['phone'] = "For $countryCode: {$format['rule']}.";
        }
    }

    return [
        'values' => ['full_name' => $fullName, 'email' => $email, 'country_code' => $countryCode, 'phone' => $phone],
        'errors' => $errors,
    ];
}

/**
 * A new password and its confirmation. Passwords are NOT trimmed: a space can
 * be part of a password. Returns [field => message] (empty = fine).
 */
function validateNewPassword($password, $confirm, string $field = 'password', string $confirmField = 'confirm_password'): array
{
    $errors   = [];
    $password = is_string($password) ? $password : '';
    $confirm  = is_string($confirm) ? $confirm : '';

    if ($password === '') {
        $errors[$field] = 'Please create a password.';
    } elseif (strlen($password) > PASSWORD_MAX_BYTES) {
        $errors[$field] = 'Password can be at most ' . PASSWORD_MAX_BYTES . ' characters.';
    } else {
        $missing = [];
        if (mb_strlen($password) < PASSWORD_MIN_LENGTH) $missing[] = 'at least ' . PASSWORD_MIN_LENGTH . ' characters';
        if (!preg_match('/[A-Z]/', $password))          $missing[] = 'an uppercase letter';
        if (!preg_match('/[a-z]/', $password))          $missing[] = 'a lowercase letter';
        if (!preg_match('/\d/', $password))             $missing[] = 'a number';
        if (!preg_match('/[^A-Za-z0-9]/', $password))   $missing[] = 'a special character';
        if ($missing) {
            $errors[$field] = 'Password needs ' . implode(', ', $missing) . '.';
        }
    }

    if ($confirm === '') {
        $errors[$confirmField] = 'Please confirm your password.';
    } elseif ($password !== '' && !hash_equals($password, $confirm)) {
        $errors[$confirmField] = 'Passwords do not match.';
    }

    return $errors;
}
