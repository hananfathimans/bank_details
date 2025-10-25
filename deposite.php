<?php
session_start();
include 'db_connect.php';

// Check login
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$message = "";

// Handle deposit form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $amount = floatval($_POST['amount']);

    if ($amount > 0) {
        // Update balance in database
        $new_balance = $user['balance'] + $amount;
        $update = $conn->query("UPDATE bank_details SET balance = $new_balance WHERE id = " . $user['id']);

        if ($update) {
            $_SESSION['user']['balance'] = $new_balance;
            $message = "<p style='color:lightgreen;'>₹$amount deposited successfully! New balance: ₹$new_balance</p>";
        } else {
            $message = "<p style='color:red;'>Database error: " . $conn->error . "</p>";
        }
    } else {
        $message = "<p style='color:red;'>Please enter a valid amount greater than 0.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Deposit Money - ABC Bank</title>
  <style>
    body { background:#002147; color:beige; font-family:Arial; text-align:center; }
    .container { background:#003366; display:inline-block; padding:25px; border-radius:10px; margin-top:50px; }
    input {
      padding:10px; margin:10px; width:250px; border-radius:5px;
      border:none; text-align:center;
    }
    button {
      padding:10px 20px; background:beige; border:none;
      border-radius:5px; font-weight:bold; cursor:pointer;
      color:#002147;
    }
    a {
      color:beige; text-decoration:none; display:inline-block; margin-top:10px;
    }
  </style>
</head>
<body>
  <h2>Deposit Money</h2>

  <div class="container">
    <p><b>Current Balance:</b> ₹<?php echo number_format($_SESSION['user']['balance'], 2); ?></p>
    <?php echo $message; ?>

    <form method="POST">
      <input type="number" name="amount" placeholder="Enter amount to deposit" required min="1" step="0.01"><br>
      <button type="submit">Deposit</button>
    </form>
    <a href="profile.php">⬅ Back to Profile</a>
  </div>
</body>
</html>
