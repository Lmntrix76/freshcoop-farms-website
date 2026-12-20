<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF']);
$isLoggedIn = isset($_SESSION['customer_id']);

function navClass(string $page, string $current): string {
    return $page === $current ? 'nav-link active' : 'nav-link';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $pageTitle ?? 'FreshCoop Farms' ?></title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="grain-overlay"></div>

<header class="site-nav" id="siteNav">
  <div class="nav-inner">
    <a href="index.php" class="nav-logo">
      <img src="images/logo.png" alt="FreshCoop Farms logo">
      <span>FRESHCOOP <em>FARMS</em></span>
    </a>

    <nav class="nav-links" id="navLinks">
      <a href="index.php" class="<?= navClass('index.php', $currentPage) ?>">Home</a>
      <a href="gallery.php" class="<?= navClass('gallery.php', $currentPage) ?>">Gallery</a>
      <a href="order.php" class="<?= navClass('order.php', $currentPage) ?>">Order</a>
      <a href="about.php" class="<?= navClass('about.php', $currentPage) ?>">About</a>
      <a href="contact.php" class="<?= navClass('contact.php', $currentPage) ?>">Contact</a>
      <?php if ($isLoggedIn): ?>
        <a href="logout.php" class="nav-link">Logout</a>
      <?php else: ?>
        <a href="login.php" class="<?= navClass('login.php', $currentPage) ?>">Login</a>
      <?php endif; ?>
    </nav>

    <a href="<?= $isLoggedIn ? 'order.php' : 'register.php' ?>" class="btn btn-outline nav-cta">
      <?= $isLoggedIn ? 'Place Order' : 'Register' ?>
    </a>

    <button class="hamburger" id="hamburgerBtn" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

<div class="mobile-menu" id="mobileMenu">
  <a href="index.php">Home</a>
  <a href="gallery.php">Gallery</a>
  <a href="order.php">Order</a>
  <a href="about.php">About</a>
  <a href="contact.php">Contact</a>
  <?php if ($isLoggedIn): ?>
    <a href="logout.php">Logout</a>
  <?php else: ?>
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
  <?php endif; ?>
</div>
