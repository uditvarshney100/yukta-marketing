<?php

declare(strict_types=1);

require __DIR__ . '/lib/bootstrap.php';

$isLoggedIn = isset($_SESSION['user_email']);
$userEmail = $_SESSION['user_email'] ?? '';
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
$basePath = $basePath === '.' ? '' : $basePath;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ShubhSugandh | Premium Dhoopbatti & Agarbatti</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
  <header class="topbar">
    <div class="container nav-wrap">
      <div class="logo">🪔 ShubhSugandh</div>
      <nav>
        <a href="#products">Products</a>
        <a href="#about">About</a>
        <a href="#contact">Contact</a>
      </nav>
      <div>
        <?php if ($isLoggedIn): ?>
          <span class="welcome">Namaste, <?= htmlspecialchars($userEmail) ?></span>
          <a class="btn secondary" href="logout.php">Logout</a>
        <?php else: ?>
          <button class="btn" id="openLogin">Login with OTP</button>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <section class="hero">
    <div class="container hero-grid">
      <div>
        <p class="tag">Traditional • Pure • Divine Fragrance</p>
        <h1>Bring Divine Positivity to Every Corner of Your Home</h1>
        <p class="sub">Shop handcrafted dhoopbatti, agarbatti, camphor, diya essentials and complete pooja samagri — made for peaceful rituals and mindful living.</p>
        <a href="#products" class="btn">Explore Collection</a>
      </div>
      <div class="hero-card">
        <h3>Festive Offer</h3>
        <p>Get <strong>20% OFF</strong> on the Pooja Starter Box</p>
        <ul>
          <li>Natural Rose Agarbatti</li>
          <li>Sandal Dhoop Sticks</li>
          <li>Pure Camphor Tablets</li>
          <li>Cotton Wicks + Ghee Diya</li>
        </ul>
      </div>
    </div>
  </section>

  <section id="products" class="products container">
    <h2>Our Bestselling Pooja Essentials</h2>
    <div class="cards">
      <article class="card"><h3>Royal Sandal Dhoopbatti</h3><p>Slow-burning, soothing aroma for morning & evening pooja.</p></article>
      <article class="card"><h3>Mogra Agarbatti</h3><p>Long-lasting floral fragrance perfect for daily rituals.</p></article>
      <article class="card"><h3>Havan Samagri Mix</h3><p>Traditional blend prepared from sacred herbs and ingredients.</p></article>
      <article class="card"><h3>Premium Camphor</h3><p>Smokeless, clean-burning kapoor for aarti and meditation.</p></article>
    </div>
  </section>

  <section id="about" class="about">
    <div class="container">
      <h2>Why Families Choose ShubhSugandh</h2>
      <p>We source authentic ingredients and craft products that honor heritage while meeting modern quality standards.</p>
    </div>
  </section>

  <footer id="contact">
    <div class="container">
      <p>📍 Ships across India • 📧 support@shubhsugandh.in • ☎ +91 98765 43210</p>
      <p>© <?= date('Y') ?> ShubhSugandh. All rights reserved.</p>
    </div>
  </footer>

  <div class="modal hidden" id="loginModal">
    <div class="modal-content">
      <button class="close" id="closeLogin">×</button>
      <h3>Email OTP Login</h3>
      <p>Enter your email to receive a secure one-time password.</p>
      <form id="otpRequestForm">
        <input type="email" id="email" placeholder="you@example.com" required />
        <button class="btn" type="submit">Send OTP</button>
      </form>

      <form id="otpVerifyForm" class="hidden">
        <input type="text" id="otp" maxlength="6" placeholder="Enter 6-digit OTP" required />
        <button class="btn" type="submit">Verify & Login</button>
      </form>
      <p id="status" class="status"></p>
    </div>
  </div>

  <script>window.APP_BASE_PATH = <?= json_encode($basePath, JSON_UNESCAPED_SLASHES) ?>;</script>
  <script src="assets/app.js"></script>
</body>
</html>
