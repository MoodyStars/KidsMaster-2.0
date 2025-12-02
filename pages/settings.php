<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
session_start();
checkLogin();
$user = $_SESSION['user'];
$info = getUser($user);

if ($_SERVER['REQUEST_METHOD']==="POST") {
    $targetDir = "../assets/images/";
    if (isset($_FILES['banner']['tmp_name']) && $_FILES['banner']['tmp_name']) {
        $banner = uniqid().basename($_FILES['banner']['name']);
        move_uploaded_file($_FILES['banner']['tmp_name'],$targetDir.$banner);
        $conn->query("UPDATE users SET banner='$banner' WHERE username='$user'");
    }
    if (isset($_FILES['background']['tmp_name']) && $_FILES['background']['tmp_name']) {
        $bg = uniqid().basename($_FILES['background']['name']);
        move_uploaded_file($_FILES['background']['tmp_name'],$targetDir.$bg);
        $conn->query("UPDATE users SET background='$bg' WHERE username='$user'");
    }
    header("Location: settings.php");
    exit();
}
?>
<form method="post" enctype="multipart/form-data">
    Change Banner: <input type="file" name="banner"><br>
    Change Background: <input type="file" name="background"><br>
    <button type="submit">Save Changes</button>
</form>