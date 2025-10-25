<?php
session_start();
include 'db_connect.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// Get user info from session
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Profile - Bank Details</title>
  <style>
    body {
      background-color: #002147;
      color: beige;
      font-family: Arial, sans-serif;
      text-align: center;
      margin: 0;
      padding: 50px;
    }
    .container {
      background-color: #003366;
      padding: 30px;
      border-radius: 15px;
      display: inline-block;
      text-align: left;
      min-width: 400px;
      box-shadow: 0 0 10px rgba(0,0,0,0.3);
    }
    h1 { text-align: center; }
    p { font-size: 18px; }
    .btn {
      display: inline-block;
      background-color: beige;
      color: #003366;
      padding: 10px 20px;
      margin: 10px;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
      transition: 0.3s;
    }
    .btn:hover {
      background-color: #cccccc;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?> 👋</h1>
    <p><b>Email:</b> <?php echo htmlspecialchars($user['email']); ?></p>
    <p><b>Mobile:</b> <?php echo htmlspecialchars($user['mobile']); ?></p>
    <p><b>Username:</b> <?php echo htmlspecialchars($user['username']); ?></p>
    <p><b>Current Balance:</b> ₹<?php echo number_format($user['balance'], 2); ?></p>

    <hr>
    <h3>Banking Services</h3>

    <a href="deposit.php" class="btn">💰 Deposit Money</a>
    <a href="fee_payment.php" class="btn">🎓 Pay Student Fee</a>
    <a href="student_loan.php" class="btn">🏦 Apply for Student Loan</a>

    <hr>
    <a href="logout.php" class="btn" style="background-color: #ff6666;">🚪 Logout</a>
  </div>
</body>
</html>
