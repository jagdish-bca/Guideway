<?php
session_start();
include_once('junk.php');

// ── Redirect logic ──────────────────────────────────────────────────────────
$destination = '';
$redirect_to = 'index.php';

if (isset($_GET['destination']) && !empty(trim($_GET['destination']))) {
    $destination = trim($_GET['destination']);
    $redirect_to = 'guide_details.php?destination=' . urlencode($destination);
} elseif (isset($_GET['redirect']) && !empty(trim($_GET['redirect']))) {
    $allowed   = ['index.php', 'destination.html', 'gallery.html', 'info.php', 'feedback.html'];
    $requested = basename(parse_url(trim($_GET['redirect']), PHP_URL_PATH));
    if (in_array($requested, $allowed)) {
        $redirect_to = $requested;
        $qs = parse_url(trim($_GET['redirect']), PHP_URL_QUERY);
        if ($qs) $redirect_to .= '?' . $qs;
    }
}

// ── Helper: set remember-me cookie + DB token ───────────────────────────────
function set_remember_token($db, $username) {
    $token      = bin2hex(random_bytes(32));
    $expires    = time() + (30 * 24 * 60 * 60);
    $expires_dt = date("Y-m-d H:i:s", $expires);
    $hashed     = hash('sha256', $token);

    $stmt = $db->prepare(
        "INSERT INTO remember_tokens (username, token, expires_at)
        VALUES (?, ?, ?)
        ON DUPLICATE KEY UPDATE token = VALUES(token), expires_at = VALUES(expires_at)"
    );
    $stmt->bind_param("sss", $username, $hashed, $expires_dt);
    $stmt->execute();
    $stmt->close();

    setcookie('remember_me', $username . '|' . $token, [
        'expires'  => $expires,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Strict',
        // 'secure'  => true, // enable on HTTPS
    ]);
}

// ── Auto-login via remember_me cookie ───────────────────────────────────────
$auto_login_user = '';
$auto_login_role = '';
$final_redirect  = '';

if (!isset($_SESSION['logged_in']) && isset($_COOKIE['remember_me'])) {
    $parts = explode('|', $_COOKIE['remember_me'], 2);
    if (count($parts) === 2) {
        [$cookie_user, $cookie_token] = $parts;
        $cookie_user  = trim($cookie_user);
        $hashed_token = hash('sha256', $cookie_token);
        $now          = date("Y-m-d H:i:s");

        $stmt = $db->prepare(
            "SELECT rt.username, c.role
            FROM remember_tokens rt
            JOIN customer c ON c.fname = rt.username
            WHERE rt.username = ? AND rt.token = ? AND rt.expires_at > ?"
        );
        $stmt->bind_param("sss", $cookie_user, $hashed_token, $now);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($db_user, $db_role);
            $stmt->fetch();
            $stmt->close();

            $_SESSION['user']       = $db_user;
            $_SESSION['role']       = $db_role;
            $_SESSION['logged_in']  = true;
            $_SESSION['login_time'] = time();

            // Rotate token for security
            set_remember_token($db, $db_user);

            $auto_login_user = $db_user;
            $auto_login_role = $db_role;
            $final_redirect  = ($db_role === 'admin') ? 'admin.php' : $redirect_to;

        } else {
            $stmt->close();
            setcookie('remember_me', '', [
                'expires' => time() - 3600, 'path' => '/',
                'httponly' => true, 'samesite' => 'Strict'
            ]);
        }
    }
}

// If already logged in via active session (not cookie auto-login), redirect immediately
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] && empty($auto_login_user)) {
    header("Location: " . (($_SESSION['role'] ?? '') === 'admin' ? 'admin.php' : $redirect_to));
    exit();
}

// ── Handle POST login ────────────────────────────────────────────────────────
$error = '';
if (isset($_POST['submit'])) {
    $username    = trim($_POST['user']    ?? '');
    $password    = trim($_POST['pass']    ?? '');
    $remember    = isset($_POST['remember']);
    $date_time   = date("Y-m-d H:i:s");
    $destination = $_POST['destination'] ?? '';
    $redirect_to = $_POST['redirect_to'] ?? 'index.php';

    $valid = false;
    $role  = '';

    $stmt = $db->prepare("SELECT fname, password, role FROM customer WHERE fname = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($db_user, $db_pass, $db_role);
        $stmt->fetch();

        if (password_verify($password, $db_pass) || $password === $db_pass) {
            $valid = true;
            $role  = $db_role;

            // Upgrade plain-text password to hash
            if ($password === $db_pass) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $upd = $db->prepare("UPDATE customer SET password = ? WHERE fname = ?");
                $upd->bind_param("ss", $newHash, $username);
                $upd->execute();
                $upd->close();
            }
        }
    }
    $stmt->close();

    if ($valid) {
        $_SESSION['user']       = $db_user;
        $_SESSION['role']       = $role;
        $_SESSION['logged_in']  = true;
        $_SESSION['login_time'] = time();

        $log = $db->prepare("INSERT INTO login (user, date_time) VALUES (?, ?)");
        $log->bind_param("ss", $db_user, $date_time);
        $log->execute();
        $log->close();

        if ($remember) {
            set_remember_token($db, $db_user);
        }

        // Determine final redirect
        if ($role === 'admin') {
            $final_redirect = 'admin.php';
        } elseif (!empty($destination)) {
            $final_redirect = 'guide_details.php?destination=' . urlencode($destination);
        } else {
            $allowed = ['index.php', 'destination.html', 'gallery.html', 'info.php', 'feedback.html'];
            $base    = basename(parse_url($redirect_to, PHP_URL_PATH));
            $final_redirect = in_array($base, $allowed) ? $redirect_to : 'index.php';
        }

        $auto_login_user = $db_user;
        $auto_login_role = $role;

    } else {
        $error = "Invalid username or password. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GuideWay — Sign In</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

<style>
:root {
  --primary: #1a6b4a;
  --accent:  #f4a826;
  --dark:    #0d1f1a;
  --border:  rgba(255,255,255,0.09);
  --ease:    cubic-bezier(.22,.68,0,1.2);
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body {
  font-family: 'DM Sans', sans-serif;
  background: var(--dark);
  min-height: 100vh;
  overflow-x: hidden;
  color: #fff;
}

/* BG */
.bg-scene { position: fixed; inset: 0; z-index: 0; overflow: hidden; background: var(--dark); }
.orb { position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.35; animation: float 8s ease-in-out infinite; }
.orb1 { width:500px; height:500px; background:#1a6b4a; top:-120px; left:-120px; animation-delay:0s; }
.orb2 { width:350px; height:350px; background:#f4a826; bottom:-80px; right:-80px; animation-delay:3s; opacity:0.18; }
.orb3 { width:280px; height:280px; background:#0d4a2e; top:50%; left:50%; animation:float3 10s ease-in-out infinite; }
@keyframes float  { 0%,100%{transform:translateY(0) scale(1);}      50%{transform:translateY(-30px) scale(1.04);} }
@keyframes float3 { 0%,100%{transform:translate(-50%,-50%) scale(1);} 50%{transform:translate(-50%,-55%) scale(1.06);} }

/* NAVBAR */
.navbar-custom {
  position:fixed; top:0; left:0; right:0; z-index:1000;
  height:68px; padding:0 2rem;
  display:flex; align-items:center; justify-content:space-between; gap:16px;
  background:rgba(13,31,26,0.92); backdrop-filter:blur(20px);
  border-bottom:1px solid var(--border);
}
.navbar-brand-logo { display:flex; align-items:center; gap:10px; text-decoration:none; }
.brand-icon {
  width:34px; height:34px; background:var(--accent); border-radius:50%;
  display:flex; align-items:center; justify-content:center;
  font-size:16px; animation:spin 6s linear infinite; flex-shrink:0;
}
.brand-text { font-family:'Playfair Display',serif; font-size:1.3rem; font-weight:700; color:#fff; }
.brand-text span { color:var(--accent); }
.nav-links { display:flex; align-items:center; gap:4px; list-style:none; }
.nav-links a {
  text-decoration:none; color:rgba(255,255,255,0.6);
  font-size:0.86rem; font-weight:500; padding:6px 13px;
  border-radius:30px; transition:0.2s;
}
.nav-links a:hover { color:#fff; background:rgba(255,255,255,0.1); }
.hamburger { display:none; flex-direction:column; gap:5px; cursor:pointer; background:none; border:none; padding:4px; }
.hamburger span { display:block; width:24px; height:2px; background:#fff; border-radius:2px; }
.mobile-menu {
  display:none; position:fixed; top:68px; left:0; right:0;
  background:rgba(13,31,26,0.98); backdrop-filter:blur(20px);
  z-index:999; padding:1.2rem 1.5rem 1.8rem;
  flex-direction:column; gap:4px; border-bottom:1px solid var(--border);
}
.mobile-menu.open { display:flex; }
.mobile-menu a {
  color:rgba(255,255,255,0.75); text-decoration:none; padding:11px 0;
  border-bottom:1px solid rgba(255,255,255,0.05);
  font-size:0.95rem; display:flex; align-items:center; gap:10px; transition:color 0.2s;
}
.mobile-menu a:last-child { border:none; }
.mobile-menu a:hover { color:var(--accent); }

/* PAGE WRAP */
.page-wrap {
  position:relative; z-index:1;
  min-height:100vh; padding:88px 20px 60px;
  display:flex; align-items:center; justify-content:center;
}

/* SIGNIN CARD */
.signin-container {
  display:flex; width:100%; max-width:960px;
  background:rgba(255,255,255,0.04); border:1px solid var(--border);
  border-radius:22px; overflow:hidden;
  box-shadow:0 40px 100px rgba(0,0,0,0.5);
  backdrop-filter:blur(12px);
  animation:fadeUp 0.6s var(--ease) both;
}

/* LEFT */
.left-panel {
  flex:1; padding:52px 44px;
  background:linear-gradient(145deg,rgba(26,107,74,0.35) 0%,rgba(13,31,26,0.6) 100%);
  border-right:1px solid var(--border);
  display:flex; flex-direction:column; justify-content:space-between;
  min-width:0;
}
.left-tag {
  display:inline-flex; align-items:center; gap:6px;
  background:rgba(244,168,38,0.12); color:var(--accent);
  border:1px solid rgba(244,168,38,0.25);
  font-size:0.7rem; font-weight:700; letter-spacing:2.5px;
  text-transform:uppercase; padding:5px 14px; border-radius:30px;
  margin-bottom:18px;
}
.left-panel h2 {
  font-family:'Playfair Display',serif;
  font-size:clamp(1.8rem,3vw,2.6rem); font-weight:900;
  color:#fff; line-height:1.2; margin-bottom:14px;
}
.left-panel h2 span {
  color:var(--accent);
}
.left-panel p { 
  font-size:0.9rem; 
  color:rgba(255,255,255,0.5); 
  line-height:1.7; 
  margin-bottom:30px; 
}
.left-features { 
  display:flex; 
  flex-direction:column; 
  gap:12px; 
}
.feature-item { 
  display:flex; 
  align-items:center; 
  gap:12px; 
}
.feature-dot {
  width:32px; 
  height:32px; 
  border-radius:9px; 
  flex-shrink:0;
  background:rgba(244,168,38,0.12); 
  border:1px solid rgba(244,168,38,0.2);
  display:flex; 
  align-items:center; 
  justify-content:center;
  color:var(--accent); 
  font-size:0.9rem;
}
.feature-text { 
  font-size:0.84rem; 
  color:rgba(255,255,255,0.55); 
}
.left-bottom { 
  margin-top:36px; 
}
.left-bottom .signup-link { 
  font-size:0.86rem; 
  color:rgba(255,255,255,0.35); 
}
.left-bottom .signup-link a { 
  color:var(--accent); 
  text-decoration:none; 
  font-weight:600; 
  transition:color 0.2s; 
}
.left-bottom .signup-link a:hover { 
  color:#fff; 
}

/* RIGHT */
.right-panel {
  flex:1.1; 
  padding:52px 48px;
  display:flex; 
  flex-direction:column; 
  justify-content:center; 
  min-width:0;
}
.form-heading { 
  margin-bottom:24px; 
}
.form-heading h3 { 
  font-family:'Playfair Display',serif; 
  font-size:1.65rem; font-weight:700; 
  color:#fff; 
  margin-bottom:6px; 
}
.form-heading p  { 
  font-size:0.86rem; 
  color:rgba(255,255,255,0.4); 
}

/* ALERTS */
.error-alert, .success-alert {
  display:flex; 
  align-items:center; 
  gap:10px;
  border-radius:10px; 
  padding:12px 16px;
  font-size:0.86rem; 
  margin-bottom:18px;
  animation:fadeUp 0.3s var(--ease) both;
}
.error-alert   { 
  background:rgba(220,53,69,0.12);  
  border:1px solid rgba(220,53,69,0.3);    
  color:#ff6b6b; 
}
.success-alert { 
  background:rgba(77,204,143,0.1);  
  border:1px solid rgba(77,204,143,0.25);  
  color:#4dcc8f; 
}
.dest-banner {
  display:flex; 
  align-items:center; 
  gap:10px;
  background:rgba(244,168,38,0.08); 
  border:1px solid rgba(244,168,38,0.2);
  border-radius:10px; 
  padding:11px 14px;
  font-size:0.84rem; 
  color:rgba(255,255,255,0.65); 
  margin-bottom:20px;
}
.dest-banner i { 
  color:var(--accent); 
  flex-shrink:0; 
}

/* FIELDS */
.field-group { 
  margin-bottom:16px; 
}
.field-group label {
  display:block; 
  margin-bottom:7px;
  font-size:0.75rem; 
  font-weight:600; 
  letter-spacing:1.5px;
  text-transform:uppercase; 
  color:rgba(255,255,255,0.4);
}
.field-wrap { 
  position:relative; 
  display:flex; 
  align-items:center; 
}
.field-icon {
  position:absolute; 
  left:13px; 
  color:rgba(255,255,255,0.28);
  font-size:0.95rem; 
  pointer-events:none; 
  z-index:1; 
  transition:color 0.2s;
}
.field-wrap:focus-within .field-icon { 
  color:var(--accent); 
}
.field-input {
  width:100%; 
  padding:12px 14px 12px 38px;
  background:rgba(255,255,255,0.07); 
  border:1px solid rgba(255,255,255,0.1);
  border-radius:10px; 
  color:#fff;
  font-family:'DM Sans',sans-serif; 
  font-size:0.92rem;
  outline:none; 
  transition:border-color 0.25s, background 0.25s;
}
.field-input::placeholder { 
  color:rgba(255,255,255,0.22); 
}
.field-input:focus { 
  border-color:var(--accent); 
  background:rgba(244,168,38,0.06); 
}
.pass-toggle {
  position:absolute; 
  right:12px; 
  background:none; 
  border:none;
  color:rgba(255,255,255,0.3); 
  cursor:pointer; 
  font-size:0.95rem;
  padding:4px; 
  transition:color 0.2s;
}
.pass-toggle:hover { 
  color:var(--accent); 
}

/* REMEMBER ME */
.remember-row {
  display:flex; 
  align-items:center; 
  justify-content:space-between;
  margin:2px 0 22px; 
  flex-wrap:wrap; gap:8px;
}
.remember-label {
  display:flex; 
  align-items:center; 
  gap:9px;
  cursor:pointer; 
  font-size:0.86rem;
  color:rgba(255,255,255,0.55); 
  user-select:none;
}
.remember-label input[type="checkbox"] {
  appearance:none; 
  -webkit-appearance:none;
  width:18px; 
  height:18px; 
  border-radius:5px;
  border:1.5px solid rgba(255,255,255,0.2);
  background:rgba(255,255,255,0.07);
  cursor:pointer; 
  transition:0.2s; 
  flex-shrink:0; 
  position:relative;
}
.remember-label input[type="checkbox"]:checked { 
  background:var(--accent); 
  border-color:var(--accent); 
}
.remember-label input[type="checkbox"]:checked::after {
  content:'✓'; 
  position:absolute; 
  top:-1px; 
  left:2px;
  font-size:12px; 
  font-weight:700; 
  color:#000;
}
.remember-hint { 
  font-size:0.75rem; 
  color:rgba(255,255,255,0.28); 
  display:flex; align-items:center; 
  gap:5px; 
}
.remember-hint i { 
  color:var(--accent); 
  font-size:0.7rem; 
}

/* SUBMIT */
.submit-btn {
  width:100%; 
  padding:13px;
  background:linear-gradient(135deg,var(--primary),#2a8a62);
  border:1px solid rgba(255,255,255,0.1);
  color:#fff; 
  border-radius:12px;
  font-family:'DM Sans',sans-serif; 
  font-size:0.95rem;
  font-weight:700;
  cursor:pointer; 
  transition:0.25s var(--ease);
  display:flex; 
  align-items:center; 
  justify-content:center; 
  gap:9px;
}
.submit-btn:hover { 
  transform:translateY(-2px); 
  box-shadow:0 10px 28px rgba(26,107,74,0.5); 
  background:linear-gradient(135deg,#238a60,#34c47a); 
}
.submit-btn:active { 
  transform:translateY(0); 
}

/* DIVIDER */
.form-divider { 
  display:flex; 
  align-items:center; 
  gap:12px; margin:22px 0; 
  color:rgba(255,255,255,0.18); 
  font-size:0.78rem; 
}
.form-divider span { 
  flex:1; height:1px; 
  background:rgba(255,255,255,0.07); 
}
.form-divider p { 
  white-space:nowrap; 
}

/* SIGNUP BTN */
.signup-link-btn {
  width:100%; 
  padding:12px;
  background:rgba(255,255,255,0.05); 
  border:1px solid rgba(255,255,255,0.1);
  color:rgba(255,255,255,0.7); 
  border-radius:12px;
  font-family:'DM Sans',sans-serif; 
  font-size:0.9rem; 
  font-weight:600;
  text-decoration:none; 
  text-align:center; 
  transition:0.2s;
  display:flex; 
  align-items:center; 
  justify-content:center; 
  gap:8px;
}
.signup-link-btn:hover { 
  background:rgba(255,255,255,0.1); 
  border-color:rgba(255,255,255,0.2); 
  color:#fff; 
}

/* FOOTER */
.footer-section {
  position:relative; 
  z-index:1;
  background:#060e0b; 
  padding:28px 40px;
  border-top:1px solid var(--border);
}
.footer-brand { 
  font-family:'Playfair Display',serif; 
  font-size:1.4rem; color:#fff; 
  font-weight:700; 
}
.footer-brand span { 
  color:var(--accent); 
}
.footer-divider { 
  border-color:rgba(255,255,255,0.05); 
  margin:14px 0; 
}
.footer-bottom { 
  display:flex; 
  justify-content:space-between; 
  flex-wrap:wrap; 
  gap:8px; 
  font-size:0.78rem; 
  color:rgba(255,255,255,0.25); 
}

/* ANIMATIONS */
@keyframes spin    { 
  100%{transform:rotate(360deg);} 
}
@keyframes fadeUp  { 
  from{opacity:0;transform:translateY(20px);} to{opacity:1;transform:translateY(0);} 
}
@keyframes shake   { 
  0%,100%{transform:translateX(0);} 20%{transform:translateX(-8px);} 40%{transform:translateX(8px);} 60%{transform:translateX(-5px);} 80%{transform:translateX(5px);} 
}

/* RESPONSIVE */
@media(max-width:768px) {
  .nav-links { display:none; }
  .hamburger { display:flex; }
  .signin-container { flex-direction:column; }
  .left-panel { border-right:none; border-bottom:1px solid var(--border); padding:36px 28px; }
  .right-panel { padding:36px 28px; }
}
@media(max-width:480px) {
  .left-panel, .right-panel { padding:28px 20px; }
  .page-wrap { padding:80px 12px 40px; }
}
</style>
</head>
<body>

<div class="bg-scene">
  <div class="orb orb1"></div>
  <div class="orb orb2"></div>
  <div class="orb orb3"></div>
</div>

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
  <button class="hamburger" id="hamburger"><span></span><span></span><span></span></button>
</nav>

<div class="mobile-menu" id="mobileMenu">
  <a href="index.php"><i class="bi bi-house"></i>Home</a>
  <a href="destination.html"><i class="bi bi-compass"></i>Destinations</a>
  <a href="gallery.html"><i class="bi bi-images"></i>Gallery</a>
  <a href="feedback.html"><i class="bi bi-chat-dots"></i>Feedback</a>
</div>

<!-- PAGE -->
<div class="page-wrap">
  <div class="signin-container">

    <!-- LEFT -->
    <div class="left-panel">
      <div>
        <?php if (!empty($destination)): ?>
          <div class="left-tag">🔒 Guide Access</div>
          <h2>One step to<br>meet your<br><span>Guide</span></h2>
          <p>Sign in to contact a local expert guide for
            <strong style="color:#fff;"><?= htmlspecialchars($destination) ?></strong>
            and plan your perfect trip.</p>
        <?php elseif (isset($_GET['redirect']) && str_contains($_GET['redirect'], 'feedback')): ?>
          <div class="left-tag">💬 Feedback</div>
          <h2>Share your<br><span>Experience</span></h2>
          <p>Sign in to leave feedback and help us improve GuideWay for every traveler in Nepal.</p>
        <?php else: ?>
          <div class="left-tag">Welcome Back</div>
          <h2>Your Nepal<br>Adventure<br><span>Awaits</span></h2>
          <p>Sign in to explore destinations, browse the gallery, leave feedback, and connect with expert local guides.</p>
        <?php endif; ?>

        <div class="left-features">
          <div class="feature-item">
            <div class="feature-dot"><i class="bi bi-shield-check"></i></div>
            <div class="feature-text">Secure &amp; verified accounts</div>
          </div>
          <div class="feature-item">
            <div class="feature-dot"><i class="bi bi-person-badge"></i></div>
            <div class="feature-text">Access certified local guides</div>
          </div>
          <div class="feature-item">
            <div class="feature-dot"><i class="bi bi-map"></i></div>
            <div class="feature-text">Explore all 7 provinces</div>
          </div>
          <div class="feature-item">
            <div class="feature-dot"><i class="bi bi-toggle-on"></i></div>
            <div class="feature-text">Stay signed in across visits</div>
          </div>
        </div>
      </div>
      <div class="left-bottom">
        <p class="signup-link">New to GuideWay? <a href="signup.php">Create a free account →</a></p>
      </div>
    </div>

    <!-- RIGHT -->
    <div class="right-panel">

      <div class="form-heading">
        <?php if (!empty($destination)): ?>
          <h3>Sign in to continue</h3>
          <p>You need an account to contact guides</p>
        <?php elseif (isset($_GET['redirect']) && str_contains($_GET['redirect'], 'feedback')): ?>
          <h3>Sign in to give feedback</h3>
          <p>Only registered users can submit feedback</p>
        <?php else: ?>
          <h3>Sign In</h3>
          <p>Enter your credentials to continue</p>
        <?php endif; ?>
      </div>

      <!-- Auto-login welcome notice -->
      <?php if (!empty($auto_login_user) && empty($error)): ?>
      <div class="success-alert">
        <i class="bi bi-check-circle-fill"></i>
        Welcome back, <strong><?= htmlspecialchars($auto_login_user) ?></strong>! Redirecting…
      </div>
      <?php endif; ?>

      <!-- Error -->
      <?php if (!empty($error)): ?>
      <div class="error-alert">
        <i class="bi bi-exclamation-circle-fill"></i>
        <?= htmlspecialchars($error) ?>
      </div>
      <?php endif; ?>

      <!-- Destination / feedback context banner -->
      <?php if (!empty($destination)): ?>
      <div class="dest-banner">
        <i class="bi bi-geo-alt-fill"></i>
        <span>Sign in to contact a guide for
          <strong style="color:#fff;"><?= htmlspecialchars($destination) ?></strong>
        </span>
      </div>
      <?php elseif (isset($_GET['redirect']) && str_contains($_GET['redirect'], 'feedback')): ?>
      <div class="dest-banner" style="border-color:rgba(255,255,255,0.12);background:rgba(255,255,255,0.04);">
        <i class="bi bi-chat-dots-fill" style="color:#fff;"></i>
        <span>You must be signed in to submit feedback</span>
      </div>
      <?php endif; ?>

      <!-- FORM -->
      <form name="myForm" action="signin.php" method="POST" id="signinForm">
        <input type="hidden" name="destination" value="<?= htmlspecialchars($destination) ?>">
        <input type="hidden" name="redirect_to"  value="<?= htmlspecialchars($redirect_to) ?>">

        <div class="field-group">
          <label>Username</label>
          <div class="field-wrap">
            <i class="bi bi-person field-icon"></i>
            <input type="text" name="user" class="field-input"
              placeholder="Enter your username"
              value="<?= isset($_POST['user']) ? htmlspecialchars($_POST['user']) : '' ?>"
              required autocomplete="username">
          </div>
        </div>

        <div class="field-group">
          <label>Password</label>
          <div class="field-wrap">
            <i class="bi bi-lock field-icon"></i>
            <input type="password" name="pass" id="passInput" class="field-input"
              placeholder="Enter your password"
              required autocomplete="current-password">
            <button type="button" class="pass-toggle" onclick="togglePass()">
              <i class="bi bi-eye" id="passEyeIcon"></i>
            </button>
          </div>
        </div>

        <!-- REMEMBER ME -->
        <div class="remember-row">
          <label class="remember-label">
            <input type="checkbox" name="remember" id="rememberMe">
            <span>Remember me</span>
          </label>
          <span class="remember-hint">
            <i class="bi bi-clock-fill"></i> Stays signed in for 30 days
          </span>
        </div>

        <button type="submit" name="submit" class="submit-btn">
          <i class="bi bi-box-arrow-in-right"></i> Sign In
        </button>
      </form>

      <div class="form-divider"><span></span><p>or</p><span></span></div>

      <a href="signup.php" class="signup-link-btn">
        <i class="bi bi-person-plus"></i> Create a new account
      </a>

    </div>
  </div>
</div>

<!-- FOOTER -->
<footer class="footer-section">
  <div style="max-width:1100px;margin:0 auto;">
    <div class="footer-brand">Guide<span>Way</span></div>
    <hr class="footer-divider">
    <div class="footer-bottom">
      <span>© 2025 GuideWay. All rights reserved.</span>
      <span>Made with ❤️ for Nepal</span>
    </div>
  </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
/* =======================================================
  localStorage SYNC
  Every page that includes this script block will keep
  localStorage in perfect sync with the PHP session.
  Copy this <script> block to index.php, gallery.html,
  destination.html, feedback.html, etc.
======================================================= */
(function syncAuth() {
  <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
    // PHP session active → write to localStorage
    localStorage.setItem('isLoggedIn', 'true');
    localStorage.setItem('username', '<?= addslashes(htmlspecialchars($_SESSION['user'])) ?>');
  <?php else: ?>
    // No active PHP session
    // Only clear localStorage if no remember_me cookie exists
    // (if cookie exists, auto-login will fire on next page load)
    const hasCookie = document.cookie.split(';').some(c => c.trim().startsWith('remember_me='));
    if (!hasCookie) {
      localStorage.removeItem('isLoggedIn');
      localStorage.removeItem('username');
    }
  <?php endif; ?>
})();

/* =======================================================
  NAVBAR AUTH RENDER
  Use this same renderAuthBtn() on every page so the
  navbar always shows the correct logged-in/out state.
======================================================= */
function isLoggedIn() {
  return localStorage.getItem('isLoggedIn') === 'true';
}

function logout() {
  localStorage.removeItem('isLoggedIn');
  localStorage.removeItem('username');
  window.location.href = 'logout.php';
}

function renderAuthBtn() {
  const navBtn    = document.getElementById('nav-auth-btn');
  const mobileBtn = document.getElementById('mobile-auth-btn');
  const signinUrl = 'signin.php';

  if (isLoggedIn()) {
    const user = localStorage.getItem('username') || '';

    if (navBtn) {
      navBtn.innerHTML = `
        <span style="color:rgba(255,255,255,0.5);font-size:0.82rem;margin-right:6px;">
          <i class="bi bi-person-check" style="color:var(--accent);"></i> ${user}
        </span>
        <a href="#" class="btn-auth" onclick="logout();return false;">
          <i class="bi bi-box-arrow-right"></i> Logout
        </a>`;
    }
    if (mobileBtn) {
      mobileBtn.innerHTML = `<i class="bi bi-box-arrow-right me-2"></i>Logout`;
      mobileBtn.onclick = e => { e.preventDefault(); logout(); };
    }
  } else {
    if (navBtn) {
      navBtn.innerHTML = `<a href="${signinUrl}" class="btn-auth">
        <i class="bi bi-person" style="margin-right:5px;"></i>Sign In</a>`;
    }
    if (mobileBtn) {
      mobileBtn.innerHTML = `<i class="bi bi-person me-2"></i>Sign In`;
      mobileBtn.href = signinUrl;
    }
  }
}

// Run on page load if nav-auth-btn exists
if (document.getElementById('nav-auth-btn')) renderAuthBtn();

/* =======================================================
  AUTO-REDIRECT after successful login / cookie auto-login
======================================================= */
<?php if (!empty($auto_login_user) && empty($error)): ?>
  localStorage.setItem('isLoggedIn', 'true');
  localStorage.setItem('username', '<?= addslashes(htmlspecialchars($auto_login_user)) ?>');
  // Short delay so user sees the "Welcome back" green message
  setTimeout(() => {
    window.location.href = '<?= addslashes($final_redirect) ?>';
  }, 1200);
<?php endif; ?>

/* ===== PASSWORD TOGGLE ===== */
function togglePass() {
  const input = document.getElementById('passInput');
  const icon  = document.getElementById('passEyeIcon');
  input.type  = input.type === 'password' ? 'text' : 'password';
  icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}

/* ===== MOBILE MENU ===== */
document.getElementById('hamburger').addEventListener('click', () => {
  document.getElementById('mobileMenu').classList.toggle('open');
});
document.addEventListener('click', e => {
  const menu = document.getElementById('mobileMenu');
  const btn  = document.getElementById('hamburger');
  if (menu.classList.contains('open') && !menu.contains(e.target) && !btn.contains(e.target)) {
    menu.classList.remove('open');
  }
});

/* ===== FORM VALIDATION SHAKE ===== */
document.getElementById('signinForm').addEventListener('submit', function (e) {
  const user = this.querySelector('[name="user"]').value.trim();
  const pass = this.querySelector('[name="pass"]').value.trim();
  if (!user || !pass) {
    e.preventDefault();
    this.style.animation = 'none';
    this.offsetHeight;
    this.style.animation = 'shake 0.4s ease';
  }
});
</script>
</body>
</html>