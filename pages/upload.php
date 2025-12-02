<?php
require_once '../includes/db.php';
session_start();
require_once '../includes/functions.php';
checkLogin();
$msg = "";
if ($_SERVER['REQUEST_METHOD']=="POST" && !empty($_FILES['video']['tmp_name'])) {
    $title = trim($_POST['title']);
    $desc = trim($_POST['description']);
    $user = $_SESSION['user'];
    $info = getUser($user);
    $user_id = $info['id'];
    $videoname = uniqid().basename($_FILES['video']['name']);
    move_uploaded_file($_FILES['video']['tmp_name'], '../assets/videos/' . $videoname);
    $thumbnail = 'default.png';
    // Optionally, allow users to upload a thumbnail.
    $stmt = $conn->prepare("INSERT INTO videos (user_id,title,filename,thumbnail,description) VALUES (?,?,?,?,?)");
    $stmt->bind_param("issss", $user_id, $title, $videoname, $thumbnail, $desc);
    $stmt->execute();
    $msg = "Upload successful!";
}
?>
<h2>Upload Video</h2>
<?php if($msg) echo "<b>$msg</b>"; ?>
<form method="post" enctype="multipart/form-data">
    Title: <input name="title"><br>
    Description: <textarea name="description"></textarea><br>
    Video File: <input type="file" name="video" accept="video/*"><br>
    <button type="submit">Upload</button>
</form>