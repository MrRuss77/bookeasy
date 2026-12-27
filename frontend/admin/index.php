<?php
/** /frontend/admin/ opens the admin dashboard (which asks for a login if needed). */
require_once __DIR__ . '/../../backend/config/config.php';
header('Location: ' . BASE_URL . 'admin/dashboard.php');
exit;
