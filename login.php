<?php
require_once __DIR__ . '/classes/SessionManager.php';
require_once __DIR__ . '/classes/User.php';
SessionManager::start();
$error = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $user = (new User(__DIR__.'/data/users.json'))->authenticate($email,$password);
    if ($user) { SessionManager::login($user); header("Location: dashboard.php"); exit; }
    else $error = "Invalid email or password.";
}
?><!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Login</title></head>
<body>
<h2>Student Management – Login</h2>
<?php if ($error): ?><p><b style="color:red;"><?php echo htmlspecialchars($error); ?></b></p><?php endif; ?>
<form method="post" action="login.php">
  <p><label>Email: <input type="email" name="email" required placeholder="admin@example.com"></label></p>
  <p><label>Password: <input type="password" name="password" required placeholder="admin123"></label></p>
  <p><button type="submit">Login</button></p>
</form>
<p><small>Demo: admin@example.com / admin123</small></p>
</body></html>
