
<?php
require 'config.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = hash('sha256', $_POST['password']);

    $stmt = $conn->prepare(
        "SELECT id FROM admins WHERE username=? AND password=?"
    );
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid Login Details";
    }
}
?>

<h2>Bank Management System</h2>

<form method="POST">
    <input type="text" name="username"
    placeholder="Username" required><br><br>

    <input type="password" name="password"
    placeholder="Password" required><br><br>

    <button name="login">Login</button>
</form>

<?php if(isset($error)) echo $error; ?>
