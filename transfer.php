
<?php
require 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

$message = "";

if(isset($_POST['transfer'])) {
    $from = trim($_POST['from_account']);
    $to = trim($_POST['to_account']);
    $amount = filter_var($_POST['amount'], FILTER_VALIDATE_FLOAT);

    if (!$amount || $amount <= 0 || $from === $to) {
        $message = "Enter valid accounts and amount.";
    } else {
        $conn->begin_transaction();

        try {
            $stmt = $conn->prepare(
                "SELECT id,balance FROM accounts WHERE account_number IN (?,?) ORDER BY id FOR UPDATE"
            );
            $stmt->bind_param("ss",$from,$to);
            $stmt->execute();
            $result = $stmt->get_result();

            $accounts = [];
            while($row = $result->fetch_assoc()) {
                $accounts[$row['id']] = $row;
            }

            $stmt = $conn->prepare(
                "SELECT id FROM accounts WHERE account_number=?"
            );
            $stmt->bind_param("s",$from);
            $stmt->execute();
            $source = $stmt->get_result()->fetch_assoc();

            $stmt->bind_param("s",$to);
            $stmt->execute();
            $destination = $stmt->get_result()->fetch_assoc();

            if (!$source || !$destination) {
                throw new Exception("Account not found.");
            }

            $source_id = $source['id'];
            $destination_id = $destination['id'];

            if ($accounts[$source_id]['balance'] < $amount) {
                throw new Exception("Insufficient balance.");
            }

            $stmt = $conn->prepare(
                "UPDATE accounts SET balance=balance-? WHERE id=?"
            );
            $stmt->bind_param("di",$amount,$source_id);
            $stmt->execute();

            $stmt = $conn->prepare(
                "UPDATE accounts SET balance=balance+? WHERE id=?"
            );
            $stmt->bind_param("di",$amount,$destination_id);
            $stmt->execute();

            $type = "transfer_out";
            $desc = "Transfer to " . $to;

            $stmt = $conn->prepare(
                "INSERT INTO transactions(account_id,type,amount,description) VALUES(?,?,?,?)"
            );
            $stmt->bind_param("isds",$source_id,$type,$amount,$desc);
            $stmt->execute();

            $type = "transfer_in";
            $desc = "Transfer from " . $from;

            $stmt->bind_param("isds",$destination_id,$type,$amount,$desc);
            $stmt->execute();

            $conn->commit();
            $message = "Money transferred successfully!";
        } catch (Exception $e) {
            $conn->rollback();
            $message = $e->getMessage();
        }
    }
}
?>

<h2>Money Transfer</h2>
<p><?= htmlspecialchars($message) ?></p>

<form method="POST">
    <input name="from_account" placeholder="From Account" required><br><br>
    <input name="to_account" placeholder="To Account" required><br><br>
    <input type="number" name="amount" min="0.01" step="0.01" placeholder="Amount" required><br><br>
    <button name="transfer">Transfer Money</button>
</form>
