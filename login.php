<?php
session_start();
include 'db_connect.php';
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = $_POST['password'];
  $result = $conn->query("SELECT * FROM bank_details WHERE username='$username' AND password='$password'");
  if ($result->num_rows > 0) {
    $_SESSION['user'] = $result->fetch_assoc();
    header("Location: profile.php");
    exit();
  } else {
    $msg = "<p style='color:red;'>Invalid login credentials</p>";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login - ABC Bank</title>
  <style>
    body { background:#003366; color:#fff; text-align:center; font-family:Arial; }
    input,button { padding:10px; margin:8px; width:250px; border:none; border-radius:5px; }
    button { background:#ffcc00; font-weight:bold; cursor:pointer; }
    button:hover { background:#e6b800; }
  </style>
</head>
<body>
  <h2>Login to Your Account</h2>
  <?php echo $msg; ?>
  <form method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
  </form>
</body>
</html>
