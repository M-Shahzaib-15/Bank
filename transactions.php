
<?php
require 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

$result = $conn->query("
SELECT t.*, a.account_number
FROM transactions t
JOIN accounts a ON t.account_id=a.id
ORDER BY t.id DESC
");
?>

<h2>All Bank Transactions</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Account</th>
    <th>Type</th>
    <th>Amount</th>
    <th>Description</th>
    <th>Date</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['account_number']) ?></td>
    <td><?= htmlspecialchars($row['type']) ?></td>
    <td>Rs. <?= number_format($row['amount'],2) ?></td>
    <td><?= htmlspecialchars($row['description']) ?></td>
    <td><?= $row['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>

<br>
<a href="dashboard.php">Back to Dashboard</a>
