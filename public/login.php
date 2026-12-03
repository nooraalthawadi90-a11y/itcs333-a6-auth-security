<?php
declare(strict_types=1);
// ITCS333 A6 starter — login page. See README rubric.
require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';
session_start();

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $token = $_POST['csrf_token'] ?? null;

  $flag = true;
  $message = "";

  if (!csrf_validate(is_string($token) ? $token : null)) {
    $flag = false;
    http_response_code(403);
    $message .= "Invalid CSRF token! <br/>";
  }

  if (empty($username) || empty($password)) {
    $flag = false;
    http_response_code(422);
    $message .= "Some fields are empty <br/>";
  }

  if ($flag) {
    $row = user_find($username);

    if ($row && password_verify($password, $row['password_hash'])) {
      session_regenerate_id(true);

      $_SESSION['user_id'] = (int) $row['id'];
      $_SESSION['username'] = $row['username'];

      header('Location: dashboard.php');
      exit;
    } else {
      http_response_code(401);
      $message .= "Invalid username or password! <br/>";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Login</title></head>
<body>
  <h1>Login</h1>
  <form method="post" action="login.php">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
    <label>Username <input name="username" required></label><br>
    <label>Password <input type="password" name="password" required></label><br>
    <button type="submit">Login</button>
  </form>

  <?php if (!empty($message))
  echo $message;
  ?>
</body></html>

