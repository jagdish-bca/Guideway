<?php
$con = mysqli_connect('localhost', 'root', '', 'guideway');
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$username_taken = false;
$username_available = false;

if (isset($_POST['signup'])) {
    $firstname = $_POST['fname'];
    $firstname = mysqli_real_escape_string($con, $firstname);
    $que = "SELECT `fname` FROM `customer` WHERE fname='$firstname'";
    $result = mysqli_query($con, $que);
    if (mysqli_num_rows($result) > 0) {
        $username_taken = true;
    } else {
        $username_available = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up — GuideWay</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <!-- Bootstrap 5 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

  <style>
  /* ===== VARIABLES ===== */
  :root {
    --primary:  #1a6b4a;
    --accent:   #f4a826;
    --dark:     #0d1f1a;
    --dark2:    #112418;
    --border:   rgba(255,255,255,0.1);
    --radius:   14px;
    --ease:     cubic-bezier(.22,.68,0,1.2);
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

  /* ===== BACKGROUND ===== */
  .bg-scene {
    position: fixed; inset: 0; z-index: 0;
    background:
      radial-gradient(ellipse 80% 60% at 20% 20%, rgba(26,107,74,0.35) 0%, transparent 60%),
      radial-gradient(ellipse 60% 50% at 80% 80%, rgba(244,168,38,0.12) 0%, transparent 55%),
      var(--dark);
  }
  .bg-scene::before {
    content: '';
    position: absolute; inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cg fill='%23ffffff' fill-opacity='0.02'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
  }

  /* ===== NAVBAR ===== */
  .navbar-custom {
    position: fixed; 
    top: 0; 
    left: 0; 
    right: 0; 
    z-index: 1000;
    height: 68px; 
    padding: 0 2rem;
    display: flex; 
    align-items: center; 
    justify-content: space-between; 
    gap: 16px;
    background: rgba(13,31,26,0.96);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid var(--border);
  }

  .brand-logo {
    display: flex; 
    align-items: center; 
    gap: 10px;
    text-decoration: none; 
    flex-shrink: 0;
  }
  .brand-icon {
    width: 34px; 
    height: 34px; 
    background: var(--accent);
    border-radius: 50%; 
    display: flex; 
    align-items: center; 
    justify-content: center;
    font-size: 16px; 
    animation: spin 6s linear infinite; 
    flex-shrink: 0;
  }
  .brand-text {
    font-family: 'Playfair Display', serif;
    font-size: 1.35rem; 
    font-weight: 700; 
    color: #fff;
  }
  .brand-text span { 
    color: var(--accent); 
  }

  .nav-links {
    display: flex; 
    align-items: center; 
    gap: 4px; 
    list-style: none;
  }
  .nav-links a {
    text-decoration: none; 
    color: rgba(255,255,255,0.6);
    font-size: 0.86rem; 
    font-weight: 500;
    padding: 6px 13px; 
    border-radius: 30px; 
    transition: 0.2s;
  }
  .nav-links a:hover { 
    color: #fff; 
    background: rgba(255,255,255,0.1); 
  }
  .nav-links .active a { 
    color: #fff; 
    background: rgba(255,255,255,0.14); 
  }

  .search-form { 
    display: flex; 
    align-items: center; 
    gap: 6px; 
  }
  .search-form input {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.14);
    color: #fff; 
    padding: 7px 16px;
    border-radius: 30px; 
    font-size: 0.84rem;
    outline: none; 
    width: 180px; 
    transition: 0.3s;
    font-family: 'DM Sans', sans-serif;
  }
  .search-form input::placeholder { 
    color: rgba(255,255,255,0.35); 
  }
  .search-form input:focus {
    background: rgba(255,255,255,0.13);
    border-color: var(--accent); width: 220px;
  }
  .search-btn {
    background: none; 
    border: none;
    color: var(--accent); 
    cursor: pointer; 
    font-size: 1.05rem;
  }

  .hamburger {
    display: none; 
    flex-direction: column; 
    gap: 5px;
    cursor: pointer; 
    background: none; 
    border: none; 
    padding: 4px;
  }
  .hamburger span {
    display: block; 
    width: 24px; 
    height: 2px;
    background: #fff; 
    border-radius: 2px;
  }

  .mobile-menu {
    display: none; 
    position: fixed;
    top: 68px; 
    left: 0; 
    right: 0;
    background: rgba(13,31,26,0.98);
    backdrop-filter: blur(20px);
    z-index: 999; 
    padding: 1.2rem 1.5rem 1.8rem;
    flex-direction: column; 
    gap: 4px;
    border-bottom: 1px solid var(--border);
  }
  .mobile-menu.open { 
    display: flex; 
  }
  .mobile-menu a {
    color: rgba(255,255,255,0.75); 
    text-decoration: none;
    padding: 11px 0; 
    border-bottom: 1px solid rgba(255,255,255,0.05);
    font-size: 0.95rem; 
    display: flex; 
    align-items: center; 
    gap: 10px;
    transition: color 0.2s;
  }
  .mobile-menu a:last-child { 
    border: none; 
  }
  .mobile-menu a:hover { 
    color: var(--accent);
  }

  /* ===== PAGE WRAPPER ===== */
  .page-wrap {
    position: relative; z-index: 1;
    min-height: 100vh;
    padding-top: 68px;
    display: flex; 
    align-items: center; 
    justify-content: center;
    padding-bottom: 60px;
  }

  /* ===== SIGNUP CARD ===== */
  .signup-card {
    background: rgba(255,255,255,0.04);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 44px 48px;
    width: 100%; 
    max-width: 520px;
    backdrop-filter: blur(12px);
    box-shadow: 0 30px 80px rgba(0,0,0,0.4);
    animation: fadeUp 0.6s var(--ease) both;
  }

  .signup-header { 
    text-align: center; 
    margin-bottom: 36px; 
  }
  .signup-tag {
    display: inline-flex; 
    align-items: center; 
    gap: 6px;
    background: rgba(244,168,38,0.12); 
    color: var(--accent);
    border: 1px solid rgba(244,168,38,0.25);
    font-size: 0.7rem; 
    font-weight: 700;
    letter-spacing: 2.5px; 
    text-transform: uppercase;
    padding: 5px 14px; 
    border-radius: 30px;
    margin-bottom: 14px;
  }
  .signup-title {
    font-family: 'Playfair Display', serif;
    font-size: 2.2rem; 
    font-weight: 900; 
    color: #fff;
    line-height: 1.15; 
    margin-bottom: 8px;
  }
  .signup-title span { 
    color: var(--accent); 
  }
  .signup-subtitle { 
    font-size: 0.88rem; 
    color: rgba(255,255,255,0.4); 
  }

  /* ===== FORM FIELDS ===== */
  .field-group { 
    margin-bottom: 18px; 
  }

  .field-label {
    display: block; 
    margin-bottom: 7px;
    font-size: 0.78rem; 
    font-weight: 600;
    letter-spacing: 1.5px; 
    text-transform: uppercase;
    color: rgba(255,255,255,0.45);
  }

  .field-wrap {
    position: relative; 
    display: flex; 
    align-items: center;
  }
  .field-icon {
    position: absolute; 
    left: 14px;
    color: rgba(255,255,255,0.3); 
    font-size: 0.95rem;
    pointer-events: none; 
    z-index: 1;
    transition: color 0.2s;
  }
  .field-toggle {
    position: absolute; 
    right: 14px;
    color: rgba(255,255,255,0.3); 
    font-size: 0.95rem;
    cursor: pointer; 
    z-index: 1; 
    transition: color 0.2s;
    background: none; 
    border: none; 
    padding: 0;
  }
  .field-toggle:hover { 
    color: var(--accent); 
  }

  .form-input {
    width: 100%; 
    padding: 12px 14px 12px 40px;
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px; 
    color: #fff;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.92rem; 
    outline: none;
    transition: border-color 0.25s, background 0.25s;
    -webkit-appearance: none;
  }
  .form-input::placeholder { 
    color: rgba(255,255,255,0.25); 
  }
  .form-input:focus {
    border-color: var(--accent);
    background: rgba(244,168,38,0.06);
  }
  .form-input:focus + .field-icon,
  .field-wrap:focus-within .field-icon { 
    color: var(--accent); 
  }

  /* Validation states */
  .form-input.is-valid   { 
    border-color: #4dcc8f; 
  }
  .form-input.is-invalid { 
    border-color: #ff6b6b; 
  }
  .field-feedback {
    font-size: 0.76rem; 
    margin-top: 5px;
    display: flex; 
    align-items: center; 
    gap: 5px;
  }
  .field-feedback.valid   { 
    color: #4dcc8f; }
  .field-feedback.invalid { 
    color: #ff6b6b; }

  /* Username availability badge */
  .username-check {
    display: none; 
    position: absolute; 
    right: 12px;
    font-size: 0.8rem; 
    font-weight: 600;
    padding: 2px 10px; 
    border-radius: 20px;
    pointer-events: none;
  }
  .username-check.taken     { 
    display: inline-block; 
    background: rgba(255,107,107,0.15); 
    color: #ff6b6b; border: 1px solid rgba(255,107,107,0.2); 
  }
  .username-check.available { 
    display: inline-block; 
    background: rgba(77,204,143,0.12); 
    color: #4dcc8f; border: 1px solid rgba(77,204,143,0.2); 
  }

  /* Password strength */
  .strength-bar {
    height: 3px; 
    border-radius: 2px; 
    margin-top: 8px;
    background: rgba(255,255,255,0.08); 
    overflow: hidden;
  }
  .strength-fill {
    height: 100%; 
    border-radius: 2px; 
    width: 0;
    transition: width 0.35s, background 0.35s;
  }
  .strength-label {
    font-size: 0.72rem; 
    color: rgba(255,255,255,0.35);
    margin-top: 4px; 
    text-align: right;
  }

  /* ===== SUBMIT BUTTON ===== */
  .btn-signup {
    width: 100%; 
    padding: 14px;
    background: linear-gradient(135deg, var(--primary), #2a8a62);
    border: 1px solid rgba(255,255,255,0.1);
    color: #fff; 
    border-radius: 12px;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.95rem; 
    font-weight: 700;
    cursor: pointer; 
    transition: 0.25s var(--ease);
    display: flex; 
    align-items: center; 
    justify-content: center; 
    gap: 8px;
    margin-top: 8px; 
    letter-spacing: 0.5px;
  }
  .btn-signup:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(26,107,74,0.5);
    background: linear-gradient(135deg, #238a60, #34c47a);
  }
  .btn-signup:active { transform: translateY(0); }

  /* ===== DIVIDER ===== */
  .divider {
    display: flex; 
    align-items: center; 
    gap: 12px;
    margin: 24px 0; 
    color: rgba(255,255,255,0.2); 
    font-size: 0.78rem;
  }
  .divider::before, .divider::after {
    content: ''; 
    flex: 1; 
    height: 1px;
    background: rgba(255,255,255,0.08);
  }

  /* ===== LOGIN LINK ===== */
  .login-link {
    text-align: center;
    font-size: 0.88rem; 
    color: rgba(255,255,255,0.4);
  }
  .login-link a {
    color: var(--accent); 
    text-decoration: none; 
    font-weight: 600;
    transition: color 0.2s;
  }
  .login-link a:hover { color: #fff; }

  /* ===== TOAST ===== */
  .toast-wrap {
    position: fixed; 
    top: 82px; right: 22px; 
    z-index: 9000;
    display: flex; 
    flex-direction: column; 
    gap: 10px;
  }
  .toast-msg {
    display: flex; 
    align-items: center; 
    gap: 10px;
    padding: 12px 20px; 
    border-radius: 12px; 
    font-size: 0.88rem;
    animation: slideIn 0.35s var(--ease) forwards;
    box-shadow: 0 8px 30px rgba(0,0,0,0.4);
    backdrop-filter: blur(10px); 
    max-width: 320px;
  }
  .toast-msg.success { 
    background: rgba(26,107,74,0.95); 
    border: 1px solid rgba(255,255,255,0.12); 
    color: #fff; 
  }
  .toast-msg.error   { 
    background: rgba(220,53,69,0.95);  
    border: 1px solid rgba(255,255,255,0.12); 
    color: #fff; 
  }

  /* ===== ANIMATIONS ===== */
  @keyframes spin    { 
    100% { transform: rotate(360deg); } 
  }
  @keyframes fadeUp  { 
    from { opacity:0; transform:translateY(24px); } to { opacity:1; transform:translateY(0); } 
  }
  @keyframes slideIn { 
    from { opacity:0; transform:translateX(20px); } to { opacity:1; transform:translateX(0); } 
  }

  /* ===== RESPONSIVE ===== */
  @media (max-width: 768px) {
    .nav-links, .search-form { display: none; }
    .hamburger { display: flex; }
    .signup-card { padding: 32px 24px; margin: 20px; }
    .signup-title { font-size: 1.8rem; }
  }
  </style>
</head>
<body>

<!-- Background -->
<div class="bg-scene"></div>

<!-- ===== NAVBAR ===== -->
<nav class="navbar-custom">
  <a href="index.php" class="brand-logo">
    <div class="brand-icon">🌐</div>
    <span class="brand-text">Guide<span>Way</span></span>
  </a>

  <form class="search-form" method="POST" action="info.php">
    <input type="text" name="search_p" placeholder="Search destinations...">
    <button class="search-btn" type="submit"><i class="bi bi-search"></i></button>
  </form>

  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="destination.html">Destination</a></li>
    <li><a href="gallery.html">Gallery</a></li>
    <li class="active"><a href="signup.php">Sign Up</a></li>
    <li><a href="feedback.html">Feedback</a></li>
  </ul>

  <button class="hamburger" id="hamburger" aria-label="Menu">
    <span></span><span></span><span></span>
  </button>
</nav>

<!-- Mobile menu -->
<div class="mobile-menu" id="mobileMenu">
  <a href="index.php"><i class="bi bi-house"></i>Home</a>
  <a href="destination.html"><i class="bi bi-compass"></i>Destination</a>
  <a href="gallery.html"><i class="bi bi-images"></i>Gallery</a>
  <a href="signup.php"><i class="bi bi-person-plus"></i>Sign Up</a>
  <a href="feedback.html"><i class="bi bi-chat-dots"></i>Feedback</a>
</div>

<!-- ===== TOAST ===== -->
<div class="toast-wrap" id="toastWrap"></div>

<!-- ===== PAGE ===== -->
<div class="page-wrap">
  <div class="signup-card">

    <!-- Header -->
    <div class="signup-header">
      <div class="signup-tag"><i class="bi bi-person-plus-fill"></i> Join Us</div>
      <h1 class="signup-title">Create Your<br><span>Account</span></h1>
      <p class="signup-subtitle">Start exploring Nepal's wonders with GuideWay</p>
    </div>

    <!-- Form -->
    <form action="save.php" method="POST" id="signupForm" novalidate>

      <!-- Username -->
      <div class="field-group">
        <label class="field-label">Username</label>
        <div class="field-wrap">
          <i class="bi bi-person field-icon"></i>
          <input
            type="text"
            class="form-input <?php echo $username_taken ? 'is-invalid' : ($username_available ? 'is-valid' : ''); ?>"
            placeholder="Choose a username"
            id="fname" name="fname"
            value="<?php echo isset($_POST['fname']) ? htmlspecialchars($_POST['fname']) : ''; ?>"
            required autocomplete="username">
          <?php if ($username_taken): ?>
            <span class="username-check taken"><i class="bi bi-x-circle-fill"></i> Taken</span>
          <?php elseif ($username_available): ?>
            <span class="username-check available"><i class="bi bi-check-circle-fill"></i> Available</span>
          <?php endif; ?>
        </div>
        <?php if ($username_taken): ?>
          <div class="field-feedback invalid"><i class="bi bi-exclamation-circle-fill"></i> Username already taken. Choose another.</div>
        <?php elseif ($username_available): ?>
          <div class="field-feedback valid"><i class="bi bi-check-circle-fill"></i> Username is available!</div>
        <?php endif; ?>
      </div>

      <!-- Password -->
      <div class="field-group">
        <label class="field-label">Password</label>
        <div class="field-wrap">
          <i class="bi bi-lock field-icon"></i>
          <input
            type="password"
            class="form-input"
            placeholder="Min 8 chars, upper, lower & number"
            id="password" name="password"
            maxlength="20"
            pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
            title="Must contain at least one number, one uppercase and one lowercase letter, and at least 8 characters"
            required autocomplete="new-password"
            oninput="checkStrength(this.value)">
          <button type="button" class="field-toggle" onclick="togglePassword('password', this)">
            <i class="bi bi-eye"></i>
          </button>
        </div>
        <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
        <div class="strength-label" id="strengthLabel">Password strength</div>
      </div>

      <!-- Email -->
<div class="field-group">
  <label class="field-label">Email Address</label>
  <div class="field-wrap">
    <i class="bi bi-envelope field-icon"></i>
    <input
      type="email"
      class="form-input"
      placeholder="your@email.com"
      id="email" name="email"
      value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
      required autocomplete="email"
      oninput="validateEmail(this)">
  </div>
  <div class="field-feedback" id="emailFeedback" style="display:none;"></div>
</div>

      <!-- City -->
      <div class="field-group">
        <label class="field-label">City</label>
        <div class="field-wrap">
          <i class="bi bi-geo-alt field-icon"></i>
          <input
            type="text"
            class="form-input"
            placeholder="Your city"
            id="city" name="city"
            value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>"
            required>
        </div>
      </div>

      <!-- Phone -->
      <div class="field-group">
        <label class="field-label">Phone Number</label>
        <div class="field-wrap">
          <i class="bi bi-telephone field-icon"></i>
          <input
            type="tel"
            class="form-input"
            placeholder="10-digit phone number"
            id="phone" name="phone"
            value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
            required maxlength="10"
            pattern="([0-9]){10}"
            title="Enter a valid 10-digit phone number"
            onkeypress="return /[0-9]/i.test(event.key)">
        </div>
      </div>

      <!-- Submit -->
      <button type="submit" name="signup" class="btn-signup">
        <i class="bi bi-person-check-fill"></i> Create Account
      </button>

    </form>

    <div class="divider">or</div>

    <div class="login-link">
      Already have an account? <a href="signin.php">Sign in here</a>
    </div>

  </div>
</div>


<!-- Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
/* ===== MOBILE MENU ===== */
document.getElementById('hamburger').addEventListener('click', () => {
  document.getElementById('mobileMenu').classList.toggle('open');
});

/* ===== TOAST ===== */
function showToast(msg, type = 'success') {
  const wrap = document.getElementById('toastWrap');
  const el = document.createElement('div');
  el.className = `toast-msg ${type}`;
  el.innerHTML = `<i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-circle-fill'}"></i> ${msg}`;
  wrap.appendChild(el);
  setTimeout(() => el.remove(), 4500);
}

<?php if ($username_taken): ?>
  showToast('Username already taken. Please choose another.', 'error');
<?php elseif ($username_available): ?>
  showToast('Username is available! Fill in the rest to continue.', 'success');
<?php endif; ?>

/* ===== PASSWORD TOGGLE ===== */
function togglePassword(fieldId, btn) {
  const input = document.getElementById(fieldId);
  const icon = btn.querySelector('i');
  if (input.type === 'password') {
    input.type = 'text';
    icon.className = 'bi bi-eye-slash';
  } else {
    input.type = 'password';
    icon.className = 'bi bi-eye';
  }
}

/* ===== PASSWORD STRENGTH ===== */
function checkStrength(val) {
  const fill  = document.getElementById('strengthFill');
  const label = document.getElementById('strengthLabel');
  let score = 0;
  if (val.length >= 8)          score++;
  if (/[A-Z]/.test(val))        score++;
  if (/[a-z]/.test(val))        score++;
  if (/[0-9]/.test(val))        score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;

  const levels = [
    { pct: '0%',   color: 'transparent', text: 'Password strength' },
    { pct: '25%',  color: '#ff6b6b',     text: 'Weak' },
    { pct: '50%',  color: '#f4a826',     text: 'Fair' },
    { pct: '75%',  color: '#7ab8f5',     text: 'Good' },
    { pct: '90%',  color: '#4dcc8f',     text: 'Strong' },
    { pct: '100%', color: '#4dcc8f',     text: '✓ Very strong' },
  ];

  const lvl = levels[Math.min(score, 5)];
  fill.style.width      = lvl.pct;
  fill.style.background = lvl.color;
  label.textContent     = lvl.text;
  label.style.color     = score > 0 ? lvl.color : 'rgba(255,255,255,0.3)';
}

/* ===== EMAIL VALIDATION ===== */
function validateEmail(input) {
  const feedback = document.getElementById('emailFeedback');
  const val = input.value.trim();

  if (val === '') {
    input.classList.remove('is-valid', 'is-invalid');
    feedback.style.display = 'none';
    return;
  }

  const valid = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val);

  if (!valid) {
    input.classList.add('is-invalid');
    input.classList.remove('is-valid');
    feedback.style.display = 'flex';
    feedback.className = 'field-feedback invalid';
    feedback.innerHTML = '<i class="bi bi-exclamation-circle-fill"></i> Invalid — must include @ and a valid domain (e.g. you@email.com)';
  } else {
    input.classList.add('is-valid');
    input.classList.remove('is-invalid');
    feedback.style.display = 'flex';
    feedback.className = 'field-feedback valid';
    feedback.innerHTML = '<i class="bi bi-check-circle-fill"></i> Looks good!';
  }
}

/* ===== FORM SUBMIT HANDLER ===== */
document.getElementById('signupForm').addEventListener('submit', function (e) {
  let valid = true;

  // Check all required fields are filled
  this.querySelectorAll('input[required]').forEach(input => {
    if (!input.value.trim()) {
      input.classList.add('is-invalid');
      valid = false;
    } else {
      input.classList.remove('is-invalid');
    }
  });

  // Check email specifically for @ and valid format
  const emailInput = document.getElementById('email');
  validateEmail(emailInput);
  if (emailInput.classList.contains('is-invalid')) {
    valid = false;
  }

  if (!valid) {
    e.preventDefault();
    showToast('Please fill in all required fields correctly.', 'error');
  }
});

// Remove invalid class on typing
document.querySelectorAll('.form-input').forEach(input => {
  input.addEventListener('input', () => {
    if (input.id !== 'email') {
      input.classList.remove('is-invalid');
    }
  });
});
</script>
</body>
</html>