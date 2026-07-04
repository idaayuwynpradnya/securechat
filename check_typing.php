<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

include 'koneksi.php';

if(!isset($_SESSION['user'])) exit;

$me = $_SESSION['user'];
$u = $_GET['user'] ?? '';

if(!$u) exit;

/* fetch user data */
$d = $conn->query("SELECT * FROM users WHERE username='$u'")->fetch_assoc();

if(!$d) exit;

/* if last_typing was under 2 seconds ago, show "typing..." */
if($d['typing_to'] == $me && strtotime($d['last_typing']) > time()-2){
    echo "typing...";
}
?>