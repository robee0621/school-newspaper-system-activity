<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$config = require dirname(__DIR__,2) . '/config.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>School Newspaper</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/modern_theme.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light mb-4 p-3">
  <div class="container">
    <a class="navbar-brand" href="index.php"><span class="school-badge">School News</span></a>
    <div>
      <?php if(isset($_SESSION['user'])): ?>
        <span class="me-3">Hi, <?=htmlspecialchars($_SESSION['user']['full_name'])?></span>
        <a class="btn btn-sm btn-outline-light me-2" href="index.php?controller=article&action=create">New Article</a>
        <a class="btn btn-sm btn-outline-light me-2" href="index.php?controller=article&action=shared">Shared Articles</a>
        <a class="btn btn-sm btn-outline-light" href="index.php?controller=auth&action=logout">Logout</a>
      <?php else: ?>
        <a class="btn btn-sm btn-outline-light me-2" href="index.php?controller=auth&action=login">Login</a>
        <a class="btn btn-sm btn-outline-light" href="index.php?controller=auth&action=register">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="container">
