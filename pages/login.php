<?php
require_once '../includes/db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $username = $_POST['username'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $user = $res->fetch_assoc()) {
        if (password_verify($_POST['password'], $user['password'])) {
            $_SESSION['user'] = $user['username'];
            header('Location: ../index.php');
            exit();
        }
    }
    echo "<p style='color:red'>Login Failed</p>";
}
?>
<form method="post">
    Username: <input name="username"><br>
    Password: <input name="password" type="password"><br>
    <button type="submit">Login</button>
</form>