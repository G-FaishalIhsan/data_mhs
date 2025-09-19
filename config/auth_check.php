<?php
// config/auth_check.php
// Script ini untuk memeriksa apakah user sudah login
session_start();

if (!isset($_SESSION['user_id'])) {
    header("location: login.php");
    exit;
}
?>