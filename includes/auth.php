<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /mediatheque/public/login.php');
    exit;
}