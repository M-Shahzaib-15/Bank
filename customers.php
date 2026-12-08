
<?php
require 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

$message = "";

if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $account = "100" . random_int(10000000, 99999999);

    $conn->begin_transaction();

    try {
        $stmt = $conn->prepare(
            "INSERT INTO customers(name,email,phone,address) VALUES(?,?,?,?)"
        );
        $stmt->bind_param("ssss",$name,$email,$phone,$address);
        $stmt->execute();

        $customer_id = $conn->insert_id;

        $stmt = $conn->prepare(
            "INSERT INTO accounts(customer_id,account_number) VALUES(?,?)"
        );
        $stmt->bind_param("is",$customer_id,$account);
        $stmt->execute();

        $conn->commit();
        $message = "Customer and account created successfully!";
    } catch (Exception $e) {
        $conn->rollback();
        $message = "Error: Customer could not be created.";
    }
}
?>

<h2>Add New Customer</h2>
<p><?= htmlspecialchars($message) ?></p>

<form method="POST">
    <input name="name" placeholder="Customer Name" required><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>
    <input name="phone" placeholder="Phone Number"><br><br>
    <textarea name="address" placeholder="Address"></textarea><br><br>
    <button name="add">Create Account</button>
</form>

<h2>All Customers</h2>
<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Account Number</th>
    <th>Balance</th>
</tr>

<?php
$result = $conn->query("
SELECT c.*, a.account_number, a.balance
FROM customers c
JOIN accounts a ON c.id=a.customer_id
ORDER BY c.id DESC
");

while($row = $result->fetch_assoc()):
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['name']) ?></td>
<td><?= htmlspecialchars($row['phone']) ?></td>
<td><?= htmlspecialchars($row['account_number']) ?></td>
<td>Rs. <?= number_format($row['balance'],2) ?></td>
</tr>
<?php endwhile; ?>
</table>
