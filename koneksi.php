<?php
$conn = new mysqli("localhost","root","","securechat");
if($conn->connect_error) die("DB error");
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>