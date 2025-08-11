<?php
require_once __DIR__ . '/classes/SessionManager.php';
SessionManager::start();
header("Location: " . (SessionManager::isLoggedIn() ? "dashboard.php" : "login.php"));
exit;
