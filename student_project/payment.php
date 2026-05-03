<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $amount = $_POST['amount'];

    // Start Transaction
    $conn->begin_transaction();

    try {
        // Get user balance
        $result = $conn->query("SELECT balance FROM accounts WHERE name='User'");
        $row = $result->fetch_assoc();
        $user_balance = $row['balance'];

        // Check sufficient balance
        if ($user_balance < $amount) {
            throw new Exception("Insufficient Balance!");
        }

        // Deduct from User
        $conn->query("UPDATE accounts SET balance = balance - $amount WHERE name='User'");

        // Add to Merchant
        $conn->query("UPDATE accounts SET balance = balance + $amount WHERE name='Merchant'");

        // Commit
        $conn->commit();
        $message = "Payment Successful!";

    } catch (Exception $e) {
        // Rollback
        $conn->rollback();
        $message = "Transaction Failed: " . $e->getMessage();
    }
}

// Fetch balances
$result = $conn->query("SELECT * FROM accounts");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment System</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; }
        .container { width: 400px; margin: auto; background: white; padding: 20px; }
        input, button { width: 100%; padding: 10px; margin: 10px 0; }
        .msg { font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>Payment Simulation</h2>

    <form method="POST">
        <input type="number" name="amount" placeholder="Enter Amount" required>
        <button type="submit">Pay</button>
    </form>

    <?php if(isset($message)) echo "<p class='msg'>$message</p>"; ?>

    <h3>Account Balances</h3>

    <?php while($row = $result->fetch_assoc()) { ?>
        <p><?php echo $row['name']; ?>: ₹<?php echo $row['balance']; ?></p>
    <?php } ?>

</div>

</body>
</html>