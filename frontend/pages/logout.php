<?php
/**
 * Book Easy – Log out
 * Only accepts the POST form from the menu (with its CSRF token), so another
 * website cannot log people out with a hidden link or image.
 */
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../../backend/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    logoutUser();
    startSecureSession();               // a new, empty session just for the message
    setFlash('success', 'You have been logged out.');
    redirectTo(BASE_URL . 'pages/login.php');
}

redirectTo(BASE_URL . 'index.php');
