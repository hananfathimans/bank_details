<?php
include 'db_connect.php';
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $username = $_POST['username'];
  $mobile = $_POST['mobile'];
  $password = $_POST['password'];

  $sql = "INSERT INTO bank_details (name,email,username,mobile,password,balance) 
          VALUES ('$name','$email','$username','$mobile','$password',0)";
  if ($conn->query($sql)) {
    $msg = "<p style='color:lightgreen;'>Registration successful! <a href='login.php'>Login Now</a></p>";
  } else {
    $msg = "<p style='color:red;'>Error: " . $conn->error . "</p>";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register - ABC Bank</title>
  <style>
    body { background:#003366; color:#fff; font-family:Arial; text-align:center; }
    input,button { padding:10px; margin:8px; width:250px; border:none; border-radius:5px; }
    button { background:#ffcc00; font-weight:bold; cursor:pointer; }
    button:hover { background:#e6b800; }
  </style>
</head>
<body>
  <h2>Create Your Account</h2>
  <?php echo $msg; ?>
  <form method="POST">
    <input type="text" name="name" placeholder="Full Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="text" name="mobile" placeholder="Mobile" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Register</button>
  </form>
</body>
</html>
