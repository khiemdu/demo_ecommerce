<!doctype html>
<html lang="en" class="light-theme">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="assets/images/favicon-32x32.webp" type="image/webp" />
  <link href="assets/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
  <link rel="stylesheet" type="text/css" href="assets/plugins/slick/slick.css" />
  <link rel="stylesheet" type="text/css" href="assets/plugins/slick/slick-theme.css" />
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/dark-theme.css" rel="stylesheet">
  <title>Shopingo - eCommerce HTML Template</title>
</head>

<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
?>
<body>
  <div class="loader-wrapper">
    <div class="d-flex justify-content-center align-items-center position-absolute top-50 start-50 translate-middle">
      <div class="spinner-border text-dark" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>
  </div>
  <header class="top-header">
    <nav class="navbar navbar-expand-xl w-100 navbar-dark container gap-3">
      <a class="navbar-brand d-none d-xl-inline" href="index.php"><img src="assets/images/logo.webp" class="logo-img" alt=""><span style="color:#357a38;font-weight:bold;font-size:1.5rem;vertical-align:middle;margin-left:8px;"><i class="bi bi-flower1 me-1"></i>Bonsai Garden</span></a>
      <a class="mobile-menu-btn d-inline d-xl-none" href="javascript:;" data-bs-toggle="offcanvas"
        data-bs-target="#offcanvasNavbar">
        <i class="bi bi-list"></i>
      </a>
      <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar">
        <div class="offcanvas-header">
          <div class="offcanvas-logo"><img src="assets/images/logo.webp" class="logo-img" alt="">
          </div>
          <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body primary-menu">
          <ul class="navbar-nav justify-content-start flex-grow-1 gap-1">
            <li class="nav-item">
              <a class="nav-link" href="index.php" style="color:#357a38;"><i class="bi bi-house-door me-1"></i>Home</a>
            </li>
            <?php
            require_once 'config/database.php';
            try {
              $stmt = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");
              while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo '<li class="nav-item">';
                echo '<a class="nav-link" href="categories.php?category_id=' . htmlspecialchars($row['id']) . '" style="color:#357a38;"><i class="bi bi-flower1 me-1"></i>' . htmlspecialchars($row['name']) . '</a>';
                echo '</li>';
              }
            } catch (Exception $e) {
              // Optionally log error
              echo '<li class="nav-item"><span class="nav-link text-danger">Category error</span></li>';
            }
            ?>
            <li class="nav-item">
              <a class="nav-link" href="contact-us.php" style="color:#357a38;"><i class="bi bi-envelope me-1"></i>Contact</a>
            </li>
          </ul>
        </div>
      </div>
      <ul class="navbar-nav secondary-menu flex-row">
        
        <li class="nav-item">
          <a class="nav-link position-relative" href="cart.php" style="color:#357a38;">
            <div class="cart-badge" style="background:#357a38;">2</div>
            <i class="bi bi-basket2"></i>
          </a>
        </li>
        <?php if (isset($_SESSION['user_id'])): ?>
          <li class="nav-item">
            <a class="nav-link d-flex align-items-center gap-1" href="account-profile.php" style="color:#357a38;">
              <i class="bi bi-person-circle"></i> My Bonsai Account
            </a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="authentication-login.php" style="color:#357a38;"><i class="bi bi-box-arrow-in-right me-1"></i>Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="authentication-register.php" style="color:#357a38;"><i class="bi bi-person-plus me-1"></i>Register</a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>