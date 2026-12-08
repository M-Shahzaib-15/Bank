
<?php
require 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

$message = "";

if(isset($_POST['deposit'])) {
    $account = trim($_POST['account']);
    $amount = filter_var($_POST['amount'], FILTER_VALIDATE_FLOAT);

    if (!$amount || $amount <= 0) {
        $message = "Enter a valid amount.";
    } else {
        $conn->begin_transaction();

        try {
            $stmt = $conn->prepare(
                "SELECT id FROM accounts WHERE account_number=? FOR UPDATE"
            );
            $stmt->bind_param("s",$account);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();

            if (!$row) {
                throw new Exception("Account not found.");
            }

            $id = $row['id'];

            $stmt = $conn->prepare(
                "UPDATE accounts SET balance=balance+? WHERE id=?"
            );
            $stmt->bind_param("di",$amount,$id);
            $stmt->execute();

            $type = "deposit";
            $desc = "Cash deposit";

            $stmt = $conn->prepare(
                "INSERT INTO transactions(account_id,type,amount,description) VALUES(?,?,?,?)"
            );
            $stmt->bind_param("isds",$id,$type,$amount,$desc);
            $stmt->execute();

            $conn->commit();
            $message = "Money deposited successfully!";
        } catch (Exception $e) {
            $conn->rollback();
            $message = $e->getMessage();
        }
    }
}
?>

<h2>Deposit Money</h2>
<p><?= htmlspecialchars($message) ?></p>

<form method="POST">
    <input name="account" placeholder="Account Number" required><br><br>
    <input type="number" name="amount" min="0.01" step="0.01" placeholder="Amount" required><br><br>
    <button name="deposit">Deposit Money</button>
</form>
