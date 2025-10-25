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
    // Fixed student fee amount
    $fee_amount = 25000.00;

    if ($user['balance'] >= $fee_amount) {
        $new_balance = $user['balance'] - $fee_amount;

        // Update user balance
        $update_sql = "UPDATE bank_details SET balance=$new_balance WHERE id={$user['id']}";
        $conn->query($update_sql);

        // Record transaction
        $action_text = "Student Fee Payment ₹$fee_amount";
        $conn->query("INSERT INTO transactions (user_id, action, amount, new_balance) 
                      VALUES ({$user['id']}, '$action_text', -$fee_amount, $new_balance)");

        // Update session balance
        $_SESSION['user']['balance'] = $new_balance;

        $message = "<p style='color:lightgreen;'>✅ Fee payment of ₹25,000 successful! Your new balance is ₹" . number_format($new_balance, 2) . ".</p>";
    } else {
        $message = "<p style='color:red;'>❌ Insufficient balance! You need ₹25,000 to make this payment.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Student Fee Payment - Bank Details</title>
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
    <h2>🎓 Student Fee Payment</h2>
    <p>Fee Amount: <b>₹25,000</b></p>
    <?php echo $message; ?>
    <form method="POST">
      <button type="submit">Pay ₹25,000</button>
    </form>
    <a href="profile.php">⬅ Back to Profile</a>
  </div>
</body>
</html>
