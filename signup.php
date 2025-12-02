<?php
require_once 'includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $username = trim($_POST['username']); 
    $email = trim($_POST['email']); 
    $pass = password_hash($_POST['password'],PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?,?,?)");
    $stmt->bind_param("sss",$username,$email,$pass);
    $stmt->execute();
    header('Location: pages/login.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<body>
<form method="post">
    Username: <input name="username"><br>
    Email: <input name="email"><br>
    Password: <input name="password" type="password"><br>
    <button type="submit">Sign Up</button>
</form>
</body>
</html>