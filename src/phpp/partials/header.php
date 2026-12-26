<?php
require_once __DIR__ . '/../../config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akhbar — News Portal</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<nav>
    <div class="container nav-container">
        <a href="<?= htmlspecialchars(ROOT_URL, ENT_QUOTES, 'UTF-8') ?>index.php" class="nav-logo">Akhbar.com</a>
        <ul class="nav-items">
            <li><a href="<?= htmlspecialchars(ROOT_URL, ENT_QUOTES, 'UTF-8') ?>index.php">Home</a></li>
            <li><a href="<?= htmlspecialchars(ROOT_URL, ENT_QUOTES, 'UTF-8') ?>blog.php">Blog</a></li>
            <li><a href="<?= htmlspecialchars(ROOT_URL, ENT_QUOTES, 'UTF-8') ?>about.php">About</a></li>
            <li><a href="<?= htmlspecialchars(ROOT_URL, ENT_QUOTES, 'UTF-8') ?>services.php">Services</a></li>
            <li><a href="<?= htmlspecialchars(ROOT_URL, ENT_QUOTES, 'UTF-8') ?>contact.php">Contact</a></li>
            <li><a href="<?= htmlspecialchars(ROOT_URL, ENT_QUOTES, 'UTF-8') ?>signin.php">Sign in</a></li>
            <li><a href="<?= htmlspecialchars(ROOT_URL, ENT_QUOTES, 'UTF-8') ?>signup.php">Sign up</a></li>
        </ul>
    </div>
</nav>
