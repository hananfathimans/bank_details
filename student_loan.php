<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Fixed loan amount
    $loan_amount = 50000.00;

    $new_balance = $user['balance'] + $loan_amount;

    // Update balance in database
    $update_sql = "UPDATE bank_details SET balance=$new_balance WHERE id={$user['id']}";
    $conn->query($update_sql);

    // Record transaction
    $action_text = "Student Loan Credit ₹$loan_amount";
    $conn->query("INSERT INTO transactions (user_id, action, amount, new_balance) 
                  VALUES ({$user['id']}, '$action_text', $loan_amount, $new_balance)");

    // Update session balance
    $_SESSION['user']['balance'] = $new_balance;

    $message = "<p style='color:lightgreen;'>✅ Student loan of ₹50,000 credited! New balance: ₹" . number_format($new_balance, 2) . ".</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Student Loan - Bank Details</title>
  <style>
    body {
      background-color: #002147;
      color: beige;
      font-family: Arial, sans-serif;
      text-align: center;
      margin: 0;
      padding: 50px;
    }
    .box {
      background-color: #003366;
      display: inline-block;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.4);
    }
    h2 { margin-bottom: 20px; }
    button {
      padding: 10px 25px;
      background-color: beige;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      color: #003366;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover { background-color: #cccccc; }
    a {
      color: beige;
      display: inline-block;
      margin-top: 20px;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <div class="box">
    <h2>🏦 Student Loan</h2>
    <p>Loan Amount: <b>₹50,000</b></p>
    <?php echo $message; ?>
    <form method="POST">
      <button type="submit">Apply for Loan</button>
    </form>
    <a href="profile.php">⬅ Back to Profile</a>
  </div>
</body>
</html>
