<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
$user = $_GET['u'] ?? 'guest';
$userinfo = getUser($user);
if (!$userinfo) {echo "Channel not found"; exit;}

// Handle pfp/banner/background upload settings
session_start();
if (isset($_SESSION['user']) && $_SESSION['user'] === $user) {
    if ($_SERVER['REQUEST_METHOD']==="POST") {
        $targetDir = "../assets/images/";
        if (isset($_FILES['pfp']['tmp_name']) && $_FILES['pfp']['tmp_name']) {
            $pfp = uniqid().basename($_FILES['pfp']['name']);
            move_uploaded_file($_FILES['pfp']['tmp_name'],$targetDir.$pfp);
            $conn->query("UPDATE users SET pfp='$pfp' WHERE username='$user'");
        }
        // Similar for banner/background if wanted...
    }
}
?>
<div id="channel-header" <?php if($userinfo['background']) echo "style=\"background:url('../assets/images/".esc($userinfo['background'])."');\""; ?>>
    <img src="../assets/images/<?=esc($userinfo['pfp'])?>" id="pfp" alt="<?=$user?>'s Avatar" style="border-radius:50%;width:90px;">
    <h1><?=esc($user)?>'s Channel</h1>
    <?php if(isset($_SESSION['user']) && $_SESSION['user']===$user): ?>
    <form method="post" enctype="multipart/form-data">
        Change Profile Pic: <input name="pfp" type="file"><button>Save</button>
    </form>
    <?php endif; ?>
</div>
<h2>Videos</h2>
<div class="video-grid">
<?php
$uid = $userinfo['id'];
$res = $conn->query("SELECT * FROM videos WHERE user_id=$uid ORDER BY uploaded DESC");
while($v = $res->fetch_assoc()):
?>
    <div class="video">
        <a href="watch.php?v=<?=$v['id']?>"><img src="../assets/images/thumbnail1.jpg"></a>
        <div class="v-title"><?=esc($v['title'])?></div>
    </div>
<?php endwhile; ?>
</div>