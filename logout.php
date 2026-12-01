<?php
session_start();
include_once('junk.php'); // needed for $db to delete remember_me token

// ── 1. Delete remember_me token from DB BEFORE session is destroyed ─────────
if (isset($_SESSION['user'])) {
    $stmt = $db->prepare("DELETE FROM remember_tokens WHERE username = ?");
    $stmt->bind_param("s", $_SESSION['user']);
    $stmt->execute();
    $stmt->close();
}

// ── 2. Clear remember_me cookie ─────────────────────────────────────────────
setcookie('remember_me', '', [
    'expires'  => time() - 3600,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Strict',
]);

// ── 3. Clear PHP session cookie ─────────────────────────────────────────────
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// ── 4. Destroy the PHP session ───────────────────────────────────────────────
$_SESSION = [];
session_unset();
session_destroy();

// ── 5. Serve the HTML page — JS will clear localStorage then redirect ────────
// (We cannot use header("Location:") here because we need JS to run first
//  to wipe localStorage before the browser navigates away)
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Signing Out — GuideWay</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
<style>
  :root { --accent: #f4a826; --dark: #0d1f1a; }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background: var(--dark);
    display: flex; align-items: center; justify-content: center;
    min-height: 100vh;
    font-family: 'DM Sans', sans-serif;
    overflow: hidden;
  }

  /* Background orbs */
  .bg-scene { position: fixed; inset: 0; z-index: 0; overflow: hidden; }
  .orb {
    position: absolute; border-radius: 50%;
    filter: blur(80px); opacity: 0.25;
  }
  .orb1 { width: 400px; height: 400px; background: #1a6b4a; top: -100px; left: -100px; }
  .orb2 { width: 300px; height: 300px; background: #f4a826; bottom: -80px; right: -80px; opacity: 0.12; }

  /* Card */
  .logout-card {
    position: relative; z-index: 1;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 20px;
    padding: 48px 52px;
    text-align: center;
    max-width: 380px; width: 100%;
    box-shadow: 0 30px 80px rgba(0,0,0,0.5);
    backdrop-filter: blur(14px);
    animation: fadeUp 0.5s ease both;
  }

  /* Brand */
  .brand {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem; font-weight: 700;
    color: #fff; margin-bottom: 32px;
    display: inline-block;
  }
  .brand span { color: var(--accent); }

  /* Spinner */
  .spinner-wrap {
    width: 64px; height: 64px;
    margin: 0 auto 24px;
    position: relative;
  }
  .spinner-ring {
    width: 64px; height: 64px;
    border: 3px solid rgba(255,255,255,0.07);
    border-top-color: var(--accent);
    border-radius: 50%;
    animation: spin 0.85s linear infinite;
    position: absolute; inset: 0;
  }
  .spinner-icon {
    position: absolute; inset: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; color: rgba(255,255,255,0.25);
  }

  /* Text */
  .logout-title {
    font-size: 1.15rem; font-weight: 600;
    color: #fff; margin-bottom: 8px;
  }
  .logout-sub {
    font-size: 0.84rem; color: rgba(255,255,255,0.35);
    line-height: 1.6;
  }

  /* Progress bar */
  .progress-bar-wrap {
    margin-top: 28px;
    height: 3px; border-radius: 2px;
    background: rgba(255,255,255,0.07); overflow: hidden;
  }
  .progress-bar-fill {
    height: 100%; width: 0;
    background: linear-gradient(90deg, #1a6b4a, var(--accent));
    border-radius: 2px;
    animation: progress 1.0s ease forwards;
  }

  /* Animations */
  @keyframes spin     { to { transform: rotate(360deg); } }
  @keyframes fadeUp   { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
  @keyframes progress { from { width:0; } to { width:100%; } }
</style>
</head>
<body>

<div class="bg-scene">
  <div class="orb orb1"></div>
  <div class="orb orb2"></div>
</div>

<div class="logout-card">
  <div class="brand">Guide<span>Way</span></div>

  <div class="spinner-wrap">
    <div class="spinner-ring"></div>
    <div class="spinner-icon">👋</div>
  </div>

  <div class="logout-title">Signing you out…</div>
  <div class="logout-sub">
    Your session has been cleared.<br>
    See you on your next adventure!
  </div>

  <div class="progress-bar-wrap">
    <div class="progress-bar-fill"></div>
  </div>
</div>

<script>
  // ── Clear ALL frontend auth state ──────────────────────────────────────────
  localStorage.removeItem('isLoggedIn');
  localStorage.removeItem('username');
  sessionStorage.removeItem('isLoggedIn');
  sessionStorage.removeItem('username');

  // ── Redirect to home once progress bar finishes (matches CSS animation) ────
  setTimeout(() => {
    window.location.href = 'index.php';
  }, 1050);
</script>
</body>
</html>