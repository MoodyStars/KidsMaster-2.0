<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

$type = $_GET['type'] ?? 'videos';

$types = [
    'videos'   => 'Videos',
    'audio'    => 'Audio',
    'images'   => 'Images',
    'software' => 'Software',
    'games'    => 'Games',
    'storage'  => 'Storage',
    'archive'  => 'Archive',
    'channels' => 'Channels',
    'archived_channels' => 'Archive Channels',
];

$categories = [
    'Business','Cars and Vehicles','Cartoon','Comedy','Event and Party','Family','Fashion and Lifestyle','Funny','Games','Howto and DIY','Miscellaneous','Music','News and Politics','People and Blog','Pets and Animals','Science and Technology','Potty','Porn Archive',
    '2000s Nostalgic','TV channels','Klasky Csupo','Mixes','Logos','Nintendo','Commercial','Songs','Record','Sport','Classic video','Arab content','Kids songs','YTP','Animate','2000s Street','Travel and Holiday','Webcam'
];

$sample_users = ['KlaskyYTkid','mememaster','oldgamer12','channel123','TVmemes','Victorious88'];
$popular_tags = ['anime','ytp','meme','klaskycsupo','2025','nostalgia','Y2K','vintage','oldweb','windowsxp','kids','tv','logo','gamecube','commercial','cartoon','zippcast','software','classic'];

function random_timeago() {
    $mins = rand(1,60);
    $hrs  = rand(0,23);
    $days = rand(0,31);
    if ($days)    return "$days day".($days>1 ? 's' : '')." ago";
    if ($hrs)     return "$hrs hour".($hrs>1 ? 's' : '')." ago";
    return "$mins min ago";
}
?>

<div id="browse-main">
    <!-- Left sidebar with classic widgets -->
    <div class="sidepanel">
        <div class="gif-banner">
            <img src="../assets/images/banner.gif" width="95%">
        </div>

        <div class="widget">
            <b>Chat SMS & Country Flags & Emoji</b>
            <div>
                <a href="../chat/chat.php">🌐 Open SMS Chat</a> | <a href="#">🇬🇧🇫🇷🇸🇦🇩🇪🇺🇸</a>
            </div>
            <div>
                <a href="#">Reddit Chat</a> | 
                <span class="emojis">😂 🎵 🧸 🕹️ 💿 📀 🏆</span>
            </div>
        </div>

        <div class="widget">
            <b>Quick Links</b>
            <ul>
                <li><a href="../signup.php">Sign Up</a> | <a href="login.php">Log In</a></li>
                <li><a href="../index.php">Home</a> | <a href="upload.php">Upload</a></li>
                <li><a href="builds.php">Builds</a> | <a href="blogs.php">Blogs</a></li>
                <li><a href="shared.php">My Shared</a></li>
                <li><a href="favorites.php">My Favorites</a></li>
                <li><a href="playlist.php">My Playlist</a></li>
                <li><a href="statistic.php">My Statistic</a></li>
                <li><a href="channels.php">My Channels</a></li>
                <li><a href="accounts.php">My Account</a></li>
            </ul>
        </div>

        <div class="widget">
            <b>Public/Private Content</b>
            <ul>
                <li>Public Videos</li>
                <li>Private Videos</li>
                <li>Public Images</li>
                <li>Public Audio</li>
                <li>Public Software</li>
                <li>Public Storage</li>
            </ul>
        </div>

        <div class="widget">
            <b>Popular Tags</b>
            <div class="tags">
            <?php foreach($popular_tags as $tag) echo "<a href='?tag=$tag'>#$tag</a> "; ?>
            </div>
        </div>

        <div class="widget">
            <b>Last 5 Users Online</b>
            <ul>
            <?php for($i=0;$i<5;$i++): ?>
                <li><a href="channel.php?u=<?=$sample_users[$i]?>"><?=$sample_users[$i]?></a></li>
            <?php endfor; ?>
            </ul>
            <span style="font-size:11px">Members: <?=rand(100,600)?></span>
        </div>

        <div class="widget">
            <b>Events & Contest</b>
            <ul>
                <li>KidsMaster YTP 2025 Round! <span style="color:red">(Active)</span></li>
                <li>Best Classic Logo Week</li>
                <li>Funny Games Marathon</li>
                <li>Archive Fest 2000s</li>
            </ul>
        </div>
        
        <div class="widget">
            <b>Categories</b>
            <ul>
            <?php foreach(array_slice($categories,0,7) as $cat): ?>
                <li><a href="?cat=<?=$cat?>"><?=esc($cat)?></a></li>
            <?php endforeach;?>
                <li><a href="#" style="color:#92f;">All Categories...</a></li>
            </ul>
        </div>
    </div>
    <!-- End sidebar -->

    <div class="browse-mainpanel">
        <div class="tabs">
            <?php foreach ($types as $k=>$v): 
                $sel = ($type==$k) ? "class='selected-tab'" : ""; ?>
                <a href="?type=<?=$k?>" <?=$sel?>><?=$v?></a>
            <?php endforeach; ?>
        </div>
        
        <div class="searchbar">
            <form>
                <input type="text" placeholder="Search <?=$types[$type]?>...">
                <button>Search</button>
                <a href="#" style="margin-left:12px;">Advanced Search</a>
            </form>
        </div>
        
        <?php 
        // Simulated database paging: Replace with your DB query!
        $n = 16;
        ?>
        <div class="gridlist grid-col4">
        <?php for($i=0;$i<$n;$i++): ?>
            <?php
            $user = $sample_users[rand(0,count($sample_users)-1)];
            $cat  = $categories[rand(0,count($categories)-1)];
            $tim  = random_timeago();
            ?>
            <div class="griditem">
                <?php if ($type=='videos'): ?>
                    <a href="watch.php?v=<?=$i+1?>">
                        <img src="../assets/images/thumbnail<?=($i%4)+1?>.jpg" alt="Video" class="thumb">
                    </a>
                <?php elseif ($type=='audio'): ?>
                    <img src="../assets/images/audio.png" class="thumb">
                <?php elseif ($type=='images'): ?>
                    <img src="../assets/images/image.png" class="thumb">
                <?php elseif ($type=='software'): ?>
                    <img src="../assets/images/software.png" class="thumb">
                <?php elseif ($type=='games'): ?>
                    <img src="../assets/images/game.png" class="thumb">
                <?php elseif ($type=='storage'): ?>
                    <img src="../assets/images/storage.png" class="thumb">
                <?php elseif ($type=='archive'): ?>
                    <img src="../assets/images/archive.png" class="thumb">
                <?php elseif ($type=='channels'): ?>
                    <a href="channel.php?u=<?=$user?>">
                        <img src="../assets/images/profile_default.png" class="thumb">
                    </a>
                <?php elseif ($type=='archived_channels'): ?>
                    <a href="channel.php?u=<?=$user?>-arch">
                        <img src="../assets/images/profile_default.png" class="thumb">
                    </a>
                <?php endif;?>
                <div class="meta">
                    <?php if($type==='channels'||$type==='archived_channels'): ?>
                        <b><?=$user?></b><br>
                        <span>Subscribers: <?=rand(10,3000)?></span>
                    <?php else: ?>
                        <b><?=$cat?> <?=$types[$type]?></b><br>
                        <span>By <a href="channel.php?u=<?=$user?>"><?=$user?></a></span><br>
                        <span>Views: <?=rand(50,9000)?></span><br>
                        <span><?=$tim?></span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endfor;?>
        </div>

        <!-- For videos, add extra actions -->
        <?php if($type=='videos'): ?>
        <div class="extra-tabs">
            <a href="?type=videos&sort=most_viewed">Most Viewed</a> | 
            <a href="?type=videos&sort=newest">Newest</a> | 
            <a href="?type=videos&sort=random">Random</a>
        </div>
        <?php endif;?>
        
        <div class="pagination">
            <a href="#">&laquo; Prev</a> | Page 1 of 12 | <a href="#">Next &raquo;</a>
        </div>
        
        <div style="margin-top:3em;font-size:16px;">
            <b>Better than watch television</b> — watch videos which you want, when you want it! <br>
            <span style="color:#394;">Share memes, nostalgia, classic and animation has forever videos with the world.</span>
            <br>Upload, tag and share videos in almost any format. Put videos on your space and watch them here online. Join thousands of retro creators. Free video hosting with 64GB storage!
        </div>
    </div>
</div>

<style>
#browse-main { display: flex; min-height: 700px;}
.sidepanel { width:240px; background:#e7e9ea; border-radius:9px; padding:10px 0 0 10px; margin-right:18px;}
.widget { background:#f7f7fd;padding:7px 9px;margin-bottom:13px; border-radius:7px;}
.widget ul { margin: 4px 0 0 0; padding-left:16px;}
.gif-banner { padding:12px 0 10px 0;}
.browse-mainpanel {flex:1;}
.tabs a { color:#222; background:#ececec; border-radius:7px 7px 0 0; padding:7px 22px; margin-right:3px; text-decoration:none; font-weight:bold;}
.tabs .selected-tab { color:#d12; background:#f7f7fd; border-bottom:2px solid #fff;}
.searchbar { margin:12px 0 17px 1px;}
.searchbar input[type=text] { width:280px; border-radius:5px; border:1px solid #bcb;}
.gridlist { display: flex; flex-wrap:wrap; gap:18px;}
.grid-col4 .griditem { width:210px; background:#fff; border-radius:8px; padding:7px 9px; box-shadow:0 2px 8px #dadada; margin-bottom:14px;}
.griditem .thumb { width: 196px; height:110px; background:#dde; border-radius:6px;}
.griditem .meta { padding:3px 0 3px 3px;}
.tags a { background:#f0f0ea; color:#345;border-radius:5px; padding:2px 9px;font-size:13px; text-decoration:none; margin:0 5px 5px 0;}
.emojis { display:inline-block;padding:2px 2px 2px 6px;}
.extra-tabs { margin:14px 0 14px 0; font-size:15px;}
.pagination {margin:23px 0 0 0;}
@media(max-width:970px) {
    #browse-main{display:block;}
    .sidepanel { width:99vw;}
    .grid-col4 .griditem { width:100%;}
}
</style>