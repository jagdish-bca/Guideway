<?php

include_once('infop.php');

// Initialize $result
$result = null;

// Mapping of POST keys to actual place names in your database
$places = [
    'Kathmandu'    => 'Kathmandu',
    'Sudurpaschim' => 'Sudurpaschim',
    'Karnali'      => 'Karnali',
    'Lumbini'      => 'Lumbini',
    'Koshi'        => 'Koshi',
    'Gandaki'      => 'Gandaki',
    'Bagmati'      => 'Bagmati',
    'Chitwan'      => 'Chitwan',
    'Sagarmatha'   => 'Sagarmatha',
    'Janaki'       => 'Janaki',
    'Pokhara'      => 'Pokhara',
    'Birgunj'      => 'Birgunj'
];

// Check if one of the destination buttons was pressed
foreach ($places as $key => $value) {
    if (isset($_POST[$key])) {
        $stmt = $db->prepare("SELECT * FROM information WHERE pname=?");
        $stmt->bind_param("s", $value);
        $stmt->execute();
        $result = $stmt->get_result();
    }
}

// Handle GET place param (from index.html Visit links)
if (isset($_GET['place'])) {
    $place = $_GET['place'];
    $stmt = $db->prepare("SELECT * FROM information WHERE pname=?");
    $stmt->bind_param("s", $place);
    $stmt->execute();
    $result = $stmt->get_result();
}

// Handle search input (POST from search form)
if (isset($_POST['search_p']) && !empty(trim($_POST['search_p']))) {
    $search = $_POST['search_p'];
    $stmt = $db->prepare("SELECT * FROM information WHERE pname=?");
    $stmt->bind_param("s", $search);
    $stmt->execute();
    $result = $stmt->get_result();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GuideWay — Place Information</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<!-- Bootstrap 5 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
<link  rel="stylesheet" href="css/info.css">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar-custom">
  <a href="index.php" class="navbar-brand-logo">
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
    <li><a href="feedback.html">Feedback</a></li>
    <li id="nav-auth-btn"></li>
  </ul>

  <button class="hamburger" id="hamburger" aria-label="Menu">
    <span></span><span></span><span></span>
  </button>
</nav>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
  <a href="index.php"><i class="bi bi-house me-2"></i>Home</a>
  <a href="destination.html"><i class="bi bi-compass me-2"></i>Destination</a>
  <a href="gallery.html"><i class="bi bi-images me-2"></i>Gallery</a>
  <a href="feedback.html"><i class="bi bi-chat-dots me-2"></i>Feedback</a>
  <a href="#" id="mobile-auth-btn" style="color: #f4a826; font-weight:600;"></a>
</div>


<!-- ===== PAGE HERO ===== -->
<section class="page-hero">
  <div class="page-hero-tag">📍 Place Details</div>
  <h1>Discover <span>Nepal</span></h1>
  <p>In-depth information, photos, and guides for your next adventure.</p>
</section>


<!-- ===== MAIN CONTENT ===== -->
<div class="content-wrap">

  <?php if ($result && $result->num_rows > 0): ?>

    <?php while ($rows = $result->fetch_assoc()): ?>

    <div class="place-card">

      <!-- Hero image with name overlay -->
      <div class="place-hero-wrap">
        <span class="place-badge">Nepal</span>
        <img
          src="<?php echo htmlspecialchars($rows['pi_main']); ?>"
          alt="<?php echo htmlspecialchars($rows['pname']); ?>"
          class="place-hero-img"
        >
        <div class="place-name-overlay">
          <h2><?php echo htmlspecialchars($rows['pname']); ?></h2>
          <div class="breadcrumb-txt">
            <i class="bi bi-geo-alt-fill" style="color:var(--accent);"></i>
            Nepal &rsaquo; <?php echo htmlspecialchars($rows['pname']); ?>
          </div>
        </div>
      </div>

      <!-- Body: description + chips + button -->
      <div class="place-body">

        <!-- Info chips -->
        <div class="info-chips">
          <div class="chip"><i class="bi bi-geo-alt"></i> Nepal</div>
          <div class="chip"><i class="bi bi-camera"></i> Tourism Destination</div>
          <div class="chip"><i class="bi bi-calendar3"></i> Open Year Round</div>
          <div class="chip"><i class="bi bi-translate"></i> Nepali / English</div>
        </div>

        <!-- Description -->
        <p class="place-desc">
          <?php echo nl2br(htmlspecialchars($rows['pdescription'])); ?>
        </p>

        <!-- Contact Guide CTA -->
        <a
          href="signin.php?destination=<?php echo urlencode($rows['pname']); ?>"
          class="contact-btn"
          id="contactBtn_<?php echo htmlspecialchars($rows['pname']); ?>"
          data-destination="<?php echo htmlspecialchars($rows['pname']); ?>"
          onclick="handleContactGuide(event, this)"
        >
          <i class="bi bi-person-badge"></i> Contact a Guide
        </a>

      </div>

      <!-- Photo strip label -->
      <div class="photo-strip-label">More Photos</div>
<!-- 3-photo strip -->
<div class="photo-strip">

  <div class="photo-strip-item" onclick="openLb('<?php echo htmlspecialchars($rows['pi1']); ?>')">
    <img src="<?php echo htmlspecialchars($rows['pi1']); ?>" alt="Photo 1">
    <div class="zoom-overlay"><i class="bi bi-zoom-in"></i></div>
    <div class="photo-region-badge">
      <i class="bi bi-geo-alt-fill"></i> Nepal
    </div>
    <div class="photo-label">
      <div class="photo-label-name"><?php echo htmlspecialchars($rows['pi1_name']); ?></div>
      <div class="photo-label-loc">
        <i class="bi bi-geo-alt-fill"></i>
        <?php echo htmlspecialchars($rows['pname']); ?>, Nepal
      </div>
    </div>
  </div>

  <div class="photo-strip-item" onclick="openLb('<?php echo htmlspecialchars($rows['pi2']); ?>')">
    <img src="<?php echo htmlspecialchars($rows['pi2']); ?>" alt="Photo 2">
    <div class="zoom-overlay"><i class="bi bi-zoom-in"></i></div>
    <div class="photo-region-badge">
      <i class="bi bi-geo-alt-fill"></i> Nepal
    </div>
    <div class="photo-label">
      <div class="photo-label-name"><?php echo htmlspecialchars($rows['pi2_name']); ?></div>
      <div class="photo-label-loc">
        <i class="bi bi-geo-alt-fill"></i>
        <?php echo htmlspecialchars($rows['pname']); ?>, Nepal
      </div>
    </div>
  </div>

  <div class="photo-strip-item" onclick="openLb('<?php echo htmlspecialchars($rows['pi3']); ?>')">
    <img src="<?php echo htmlspecialchars($rows['pi3']); ?>" alt="Photo 3">
    <div class="zoom-overlay"><i class="bi bi-zoom-in"></i></div>
    <div class="photo-region-badge">
      <i class="bi bi-geo-alt-fill"></i> Nepal
    </div>
    <div class="photo-label">
      <div class="photo-label-name"><?php echo htmlspecialchars($rows['pi3_name']); ?></div>
      <div class="photo-label-loc">
        <i class="bi bi-geo-alt-fill"></i>
        <?php echo htmlspecialchars($rows['pname']); ?>, Nepal
      </div>
    </div>
  </div>

</div>
    </div><!-- /.place-card -->

    <?php endwhile; ?>

  <?php else: ?>

    <!-- Empty / no results state -->
    <div class="empty-state">
      <div class="empty-icon"><i class="bi bi-compass"></i></div>
      <h3>No destination found</h3>
      <p>Try searching for a place name, or browse all destinations.</p>
      <a href="destination.html" class="browse-btn">
        <i class="bi bi-map"></i> Browse Destinations
      </a>
    </div>

  <?php endif; ?>

</div>


<!-- ===== FOOTER ===== -->
<footer class="footer-section">
  <div style="max-width:1200px; margin:0 auto;">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="footer-brand">Guide<span>Way</span></div>
        <p class="footer-tagline">Your trusted companion for exploring Nepal's wonders.</p>
        <div class="social-links">
          <a href="https://www.facebook.com/" class="social-link" target="_blank"><i class="bi bi-facebook"></i></a>
          <a href="https://www.instagram.com/" class="social-link" target="_blank"><i class="bi bi-instagram"></i></a>
          <a href="https://twitter.com/" class="social-link" target="_blank"><i class="bi bi-twitter-x"></i></a>
        </div>
      </div>
      <div class="col-md-4">
        <h5 style="color:#fff; margin-bottom:16px; font-family:'Playfair Display',serif;">Quick Links</h5>
        <div style="display:flex; flex-direction:column; gap:8px;">
          <a href="index.php" style="color:rgba(255,255,255,0.5); text-decoration:none; font-size:0.9rem;" onmouseover="this.style.color='#f4a826'" onmouseout="this.style.color='rgba(255,255,255,0.5)'">Home</a>
          <a href="destination.html" style="color:rgba(255,255,255,0.5); text-decoration:none; font-size:0.9rem;" onmouseover="this.style.color='#f4a826'" onmouseout="this.style.color='rgba(255,255,255,0.5)'">Destinations</a>
          <a href="gallery.html" style="color:rgba(255,255,255,0.5); text-decoration:none; font-size:0.9rem;" onmouseover="this.style.color='#f4a826'" onmouseout="this.style.color='rgba(255,255,255,0.5)'">Gallery</a>
          <a href="feedback.html" style="color:rgba(255,255,255,0.5); text-decoration:none; font-size:0.9rem;" onmouseover="this.style.color='#f4a826'" onmouseout="this.style.color='rgba(255,255,255,0.5)'">Feedback</a>
        </div>
      </div>
      <div class="col-md-4">
        <h5 style="color:#fff; margin-bottom:16px; font-family:'Playfair Display',serif;">Contact Us</h5>
        <div class="contact-info">
          <p>Ishwor Bist — <a href="mailto:ishworbist99@gmail.com">ishworbist99@gmail.com</a></p>
          <p>Jagdish Bhatt — <a href="mailto:jagdishbhatt140@gmail.com">jagdishbhatt140@gmail.com</a></p>
        </div>
      </div>
    </div>
    <hr class="footer-divider">
    <div class="footer-bottom">
      <span>© 2025 GuideWay. All rights reserved.</span>
      <span>Made with ❤️ for Nepal</span>
    </div>
  </div>
</footer>


<!-- ===== LIGHTBOX ===== -->
<div class="lightbox" id="lightbox" onclick="if(event.target===this)closeLb()">
  <button class="lb-close" onclick="closeLb()"><i class="bi bi-x-lg"></i></button>
  <img id="lb-img" src="" alt="Full view">
</div>


<!-- Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

<script>
  // ===== AUTH =====
  function isLoggedIn() {
    return localStorage.getItem('isLoggedIn') === 'true'; 
  }

  function logout() {
    sessionStorage.removeItem('isLoggedIn');
    sessionStorage.removeItem('username');
    window.location.href = 'logout.php';
  }

  function renderAuthBtn() {
    const d = document.getElementById('nav-auth-btn');
    const m = document.getElementById('mobile-auth-btn');
    // Pass current page so user returns here after sign-in
    const currentPage = 'info.php' + window.location.search;
    const signinUrl   = 'signin.php?redirect=' + encodeURIComponent(currentPage);
    if (isLoggedIn()) {
      const user = sessionStorage.getItem('username') || '';
      d.innerHTML = `<span style="color:rgba(255,255,255,0.55);font-size:0.82rem;margin-right:6px;"><i class="bi bi-person-check" style="color:var(--accent);"></i> ${user}</span><a href="#" class="btn-auth" onclick="logout();return false;"><i class="bi bi-box-arrow-right" style="margin-right:5px;"></i>Logout</a>`;
      m.innerHTML = `<i class="bi bi-box-arrow-right me-2"></i>Logout`;
      m.onclick = e => { e.preventDefault(); logout(); };
    } else {
      d.innerHTML = `<a href="${signinUrl}" class="btn-auth"><i class="bi bi-person" style="margin-right:5px;"></i>Sign In</a>`;
      m.innerHTML = `<i class="bi bi-person me-2"></i>Sign In`;
      m.href = signinUrl;
    }
  }
  renderAuthBtn();

  // ===== MOBILE MENU =====
  document.getElementById('hamburger').addEventListener('click', () => {
    document.getElementById('mobileMenu').classList.toggle('open');
  });

  // ===== CONTACT GUIDE SMART ROUTING =====
  // Already signed in → go straight to guide_details (skip signin entirely)
  // Guest → go to signin with destination, auto-redirect to guide_details after login
  function handleContactGuide(e, btn) {
    e.preventDefault();
    const destination = btn.getAttribute('data-destination');
    if (isLoggedIn()) {
      window.location.href = 'guide_details.php?destination=' + encodeURIComponent(destination);
    } else {
      window.location.href = 'signin.php?destination=' + encodeURIComponent(destination);
    }
  }

  // ===== LIGHTBOX =====
  function openLb(src) {
    const lb = document.getElementById('lightbox');
    document.getElementById('lb-img').src = src;
    lb.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeLb() {
    document.getElementById('lightbox').classList.remove('open');
    document.body.style.overflow = '';
  }

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeLb();
  });
</script>

</body>
</html>
