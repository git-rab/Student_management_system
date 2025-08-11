<?php
require_once __DIR__ . '/classes/SessionManager.php';
SessionManager::requireLogin();
$u = SessionManager::currentUser();
?><!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Dashboard</title></head>
<body>
<h2>Welcome, <?php echo htmlspecialchars($u['name']); ?></h2>
<p>
  <a href="students.php?view=list">Students</a> |
  <a href="logout.php">Logout</a>
</p>
<hr>
<p>Use the Students page to add, edit, delete, search, sort, and paginate records. Data is stored in <code>data/students.json</code>.</p>
</body></html>
