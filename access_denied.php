<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GuideWay — Access Denied</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
<style>
  :root { --accent: #f4a826; --dark: #0d1f1a; --primary: #1a6b4a; }

  * { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--dark);
    min-height: 100vh;
    display: flex; flex-direction: column;
    overflow-x: hidden;
  }

  .bg-scene {
    position: fixed; inset: 0; z-index: 0;
    background:
      radial-gradient(ellipse at 20% 50%, rgba(26,107,74,0.3) 0%, transparent 60%),
      radial-gradient(ellipse at 80% 20%, rgba(244,168,38,0.1) 0%, transparent 55%),
      #0d1f1a;
  }

  /* NAVBAR */
  .navbar-custom {
    position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
    padding: 0 2rem; height: 70px;
    display: flex; align-items: center; justify-content: space-between;
    background: rgba(13,31,26,0.9);
    backdrop-filter: blur(18px);
    border-bottom: 1px solid rgba(255,255,255,0.08);
  }

  .navbar-brand-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }

  .brand-icon {
    width: 36px; height: 36px; background: var(--accent);
    border-radius: 50%; display: flex; align-items: center; justify-content: center;
    animation: spin 6s linear infinite; font-size: 18px;
  }

  .brand-text { font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 700; color: #fff; }
  .brand-text span { color: var(--accent); }

  .nav-links { display: flex; align-items: center; gap: 6px; list-style: none; }
  .nav-links a {
    text-decoration: none; color: rgba(255,255,255,0.8);
    font-size: 0.88rem; font-weight: 500;
    padding: 6px 14px; border-radius: 30px; transition: 0.25s;
  }
  .nav-links a:hover { color: #fff; background: rgba(255,255,255,0.12); }

  /* MAIN */
  .page-wrap {
    flex: 1; position: relative; z-index: 1;
    display: flex; align-items: center; justify-content: center;
    padding: 100px 20px 60px;
  }

  .denied-card {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 24px;
    padding: 60px 50px;
    text-align: center;
    max-width: 520px; width: 100%;
    animation: fadeUp 0.6s ease both;
    box-shadow: 0 30px 80px rgba(0,0,0,0.4);
  }

  .lock-icon {
    width: 80px; height: 80px;
    background: rgba(244,168,38,0.12);
    border: 2px solid rgba(244,168,38,0.25);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 24px;
    font-size: 2rem; color: var(--accent);
    animation: pulse 2s ease-in-out infinite;
  }

  @keyframes pulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(244,168,38,0.2); }
    50%       { box-shadow: 0 0 0 14px rgba(244,168,38,0); }
  }

  .denied-card h2 {
    font-family: 'Playfair Display', serif;
    font-size: 2rem; font-weight: 900; color: #fff; margin-bottom: 10px;
  }

  .denied-card h2 span { color: var(--accent); }

  .denied-card p {
    color: rgba(255,255,255,0.5);
    font-size: 0.95rem; line-height: 1.7;
    max-width: 360px; margin: 0 auto 32px;
  }

  .btn-row {
    display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;
  }

  .btn-signin {
    display: inline-flex; align-items: center; gap: 8px;
    background: var(--accent); color: #000;
    font-weight: 700; font-size: 0.92rem;
    padding: 12px 28px; border-radius: 50px;
    text-decoration: none; transition: 0.3s;
  }

  .btn-signin:hover {
    background: #fff; color: #000;
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(244,168,38,0.25);
  }

  .btn-signup {
    display: inline-flex; align-items: center; gap: 8px;
    background: transparent;
    border: 1.5px solid rgba(255,255,255,0.15);
    color: rgba(255,255,255,0.7);
    font-weight: 500; font-size: 0.92rem;
    padding: 12px 28px; border-radius: 50px;
    text-decoration: none; transition: 0.3s;
  }

  .btn-signup:hover {
    border-color: var(--accent); color: var(--accent);
  }

  .divider-txt {
    color: rgba(255,255,255,0.2); font-size: 0.8rem;
    margin-top: 28px;
  }

  .divider-txt a {
    color: rgba(255,255,255,0.45); text-decoration: none;
    transition: 0.2s;
  }

  .divider-txt a:hover { color: var(--accent); }

  /* FOOTER */
  .footer-section {
    background: #060e0b; padding: 28px 40px;
    position: relative; z-index: 1;
  }

  .footer-bottom {
    display: flex; justify-content: space-between;
    flex-wrap: wrap; gap: 10px;
    font-size: 0.78rem; color: rgba(255,255,255,0.25);
    max-width: 1100px; margin: 0 auto;
  }

  @keyframes spin { 100% { transform: rotate(360deg); } }
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  @media (max-width: 768px) {
    .nav-links { display: none; }
    .denied-card { padding: 44px 28px; }
  }
</style>
</head>
<body>

<div class="bg-scene"></div>

<!-- NAVBAR -->
<nav class="navbar-custom">
  <a href="index.php" class="navbar-brand-logo">
    <div class="brand-icon">🌐</div>
    <span class="brand-text">Guide<span>Way</span></span>
  </a>
  <ul class="nav-links">
    <li><a href="index.php"><i class="bi bi-house me-1"></i>Home</a></li>
    <li><a href="destination.html"><i class="bi bi-compass me-1"></i>Destinations</a></li>
    <li><a href="gallery.html"><i class="bi bi-images me-1"></i>Gallery</a></li>
    <li><a href="feedback.html"><i class="bi bi-chat-dots me-1"></i>Feedback</a></li>
  </ul>
</nav>

<!-- MAIN -->
<div class="page-wrap">
  <div class="denied-card">

    <div class="lock-icon">
      <i class="bi bi-lock-fill"></i>
    </div>

    <h2>Access <span>Restricted</span></h2>

    <p>
      You need to be signed in to contact a local guide.
      Please sign in to your account, or create a free one — it only takes a minute.
    </p>

    <div class="btn-row">
      <a href="signin.php<?php echo isset($_GET['destination']) ? '?destination='.urlencode($_GET['destination']) : ''; ?>" class="btn-signin">
        <i class="bi bi-box-arrow-in-right"></i> Sign In
      </a>
      <a href="signup.html" class="btn-signup">
        <i class="bi bi-person-plus"></i> Create Account
      </a>
    </div>

    <p class="divider-txt">
      Just browsing? <a href="destination.html">Explore destinations</a> or <a href="gallery.html">view the gallery</a>
    </p>

  </div>
</div>

<!-- FOOTER -->
<footer class="footer-section">
  <div class="footer-bottom">
    <span>© 2025 GuideWay. All rights reserved.</span>
    <span>Made with ❤️ for Nepal</span>
  </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
