# KidsMaster 2.0 – Released!

KidsMaster is a retro-inspired, modernized 2010-style video sharing portal for memes, classic media, animation, gaming, audio, image, and archiving!  
**Version 2.0 is now released.&nbsp;*Now supporting XAMPP out of the box!***

## How to install on XAMPP

1. **Download and unzip folder into `htdocs/` directory of your XAMPP installation.**
2. Start Apache and MySQL with the XAMPP Control Panel.
3. Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin), import `kidsmaster_schema.sql` to create the database & tables.
4. Edit `includes/db.php` if needed:  
   ```php
   $DB_HOST = "localhost";
   $DB_USER = "root";
   $DB_PASS = "";
   $DB_NAME = "kidsmaster";
   ```
   (Leave password blank for local XAMPP unless you set your own.)
5. Visit [http://localhost/kidsmaster/](http://localhost/kidsmaster/) to sign up and start sharing!
6. **Video uploads, profile changes, and chatting are all ready out-of-the-box** (No further editing is required for XAMPP!)

---

## New in 2.0

- Multi-format upload: Videos, Audio, Images, Software, Games, Archives!
- Profile & Channel pages, GIF banners, PFP editing, channel backgrounds
- Emoji chat, online user list, country flags, event widgets, live pagination
- New categories, nostalgic design, "Most Viewed", favorites, playlist, subscription channels support!
- XAMPP/local dev support: instant launch, zero config for beginners and retro webmasters

---

**Enjoy KidsMaster 2.0!**