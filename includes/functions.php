<?php
require_once "db.php";

function getUser($username) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function checkLogin() {
    if (!isset($_SESSION['user'])) {
        header('Location: /pages/login.php');
        exit();
    }
}

function esc($str) { return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); }
?>