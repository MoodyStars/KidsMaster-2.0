<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
$id = intval($_GET['v'] ?? 1);
$stmt = $conn->prepare("SELECT videos.*, users.username FROM videos JOIN users ON videos.user_id = users.id WHERE videos.id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$video = $stmt->get_result()->fetch_assoc();
if (!$video) { echo "Video not found"; exit; }

// Handle comments
session_start();
if ($_SERVER['REQUEST_METHOD']=="POST" && isset($_SESSION['user'])) {
    $userInfo = getUser($_SESSION['user']);
    $comment = trim($_POST['comment']);
    $stmt = $conn->prepare("INSERT INTO comments (video_id, user_id, comment) VALUES (?,?,?)");
    $stmt->bind_param("iis",$id, $userInfo['id'],$comment);
    $stmt->execute();
}
?>
<div id="watch-page">
    <div id="video-player">
        <video width="640" height="360" controls>
            <source src="../assets/videos/<?=$video['filename']?>" type="video/mp4">
        </video>
    </div>
    <div id="video-details">
        <h2><?=esc($video['title'])?></h2>
        <p>By <a href="channel.php?u=<?= esc($video['username']) ?>"><?=esc($video['username'])?></a></p>
        <p><?=esc($video['description'])?></p>
        <hr>
        <h3>Comments</h3>
        <?php if(isset($_SESSION['user'])): ?>
        <form method="post">
            <textarea name="comment"></textarea><br>
            <button>Post Comment</button>
        </form>
        <?php else: ?>
            <em><a href="login.php">Log in</a> to comment.</em>
        <?php endif; ?>

        <?php
        $res = $conn->query("SELECT comments.*,users.username FROM comments JOIN users ON comments.user_id=users.id WHERE video_id=$id ORDER BY created DESC");
        while($c = $res->fetch_assoc()): ?>
            <div class="comment"><b><?=esc($c['username'])?></b>: <?=esc($c['comment'])?></div>
        <?php endwhile; ?>
    </div>
</div>