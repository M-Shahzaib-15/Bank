
<?php
require 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

$customers = $conn->query("SELECT COUNT(*) total FROM customers")->fetch_assoc()['total'];
$accounts = $conn->query("SELECT COUNT(*) total FROM accounts")->fetch_assoc()['total'];
$balance = $conn->query("SELECT SUM(balance) total FROM accounts")->fetch_assoc()['total'] ?? 0;
$transactions = $conn->query("SELECT COUNT(*) total FROM transactions")->fetch_assoc()['total'];
?>

<h1>Bank Management Dashboard</h1>

<h3>Total Customers: <?= $customers ?></h3>
<h3>Total Accounts: <?= $accounts ?></h3>
<h3>Total Bank Balance: Rs. <?= number_format($balance,2) ?></h3>
<h3>Total Transactions: <?= $transactions ?></h3>

<a href="customers.php">Customers</a> |
<a href="deposit.php">Deposit</a> |
<a href="withdraw.php">Withdraw</a> |
<a href="transfer.php">Transfer</a> |
<a href="transactions.php">Transactions</a> |
<a href="logout.php">Logout</a>
