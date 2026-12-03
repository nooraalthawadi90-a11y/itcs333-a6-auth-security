<?php
declare(strict_types=1);
// ITCS333 A6 starter — registration page. See README rubric.
require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';
session_start();

$message = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $token = $_POST['csrf_token'] ?? null;

  $falg = true;
  $message = "";

  if(!csrf_validate(is_string($token) ? $token : null)){
    $falg = false;
    http_response_code(403);
    $message .= "Invalid CSRF token! <br/>"; 
  }

  if(empty($username) || empty($password)){
    $falg = false;
    http_response_code(422);
    $message .= "Some fields are empty <br/>";
  }

  if(strlen($username) > 50){
    $falg = false;
    http_response_code(422);
    $message .= "Username must be 50 characters or less <br/>";

  }

  if ($falg){
    if(user_create($username, $password)){
      header('location: login.php');
      exit;
    }
    else{
      http_response_code(409);
      $message .= "Username already exists! <br/>";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Register</title></head>
<body>
  <h1>Register</h1>
  <form method="post" action="register.php">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8')?>">
    <label>Username <input name="username" required></label><br>
    <label>Password <input type="password" name="password" required></label><br>
    <button type="submit">Register</button>
  </form>

  <?php if(!empty($message)) 
    echo $message;
    ?>
</body></html>
