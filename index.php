<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GuideWay — Explore Nepal</title>

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

<!-- Bootstrap 5 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
<link  rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar-custom" id="navbar">
  <a href="index.php" class="navbar-brand-logo">
    <div class="brand-icon">🌐</div>
    <span class="brand-text">Guide<span>Way</span></span>
  </a>

  <!-- Desktop Search -->
  <form class="search-form" method="POST" action="info.php">
    <input type="text" name="search_p" placeholder="Search destinations...">
    <button class="search-btn" type="submit"><i class="bi bi-search"></i></button>
  </form>

  <!-- Desktop Nav Links -->
  <ul class="nav-links">
    <li class="active"><a href="index.php">Home</a></li>
    <li><a href="destination.html">Destination</a></li>
    <li><a href="gallery.html">Gallery</a></li>
    <li><a href="feedback.html">Feedback</a></li>
    <!-- Auth button: shown dynamically -->
    <li id="nav-auth-btn"></li>
  </ul>

  <!-- Hamburger (mobile) -->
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


<!-- ===== HERO ===== -->
<section class="hero">

  <div class="slide active">
    <img src="images/front3.jpg" alt="Nepal">
  </div>
  <div class="slide">
    <img src="images/front2.jpg" alt="Nepal">
  </div>
  <div class="slide">
    <img src="images/front1.jpg" alt="Nepal">
  </div>

  <div class="hero-overlay"></div>

  <div class="hero-content">
    <div class="hero-tag">🏔 Discover Nepal</div>
    <h1 class="hero-title">Explore Nepal<br>with <span>GuideWay</span></h1>
    <p class="hero-sub">From the peaks of the Himalayas to the jungles of Chitwan — your adventure starts here.</p>
    <div class="hero-cta">
      <a href="destination.html" class="btn-primary-custom">Browse Destinations</a>
      <a href="gallery.html" class="btn-ghost">View Gallery</a>
    </div>
  </div>

  <div class="slide-dots">
    <div class="sdot active" onclick="goToSlide(0)"></div>
    <div class="sdot" onclick="goToSlide(1)"></div>
    <div class="sdot" onclick="goToSlide(2)"></div>
  </div>

  <div class="slide-arrows">
    <button class="arrow-btn" onclick="changeSlide(-1)"><i class="bi bi-chevron-left"></i></button>
    <button class="arrow-btn" onclick="changeSlide(1)"><i class="bi bi-chevron-right"></i></button>
  </div>

</section>


<!-- ===== STATS BAR ===== -->
<div class="stats-bar">
  <div class="stat-item">
    <span class="stat-num">75+</span>
    <span class="stat-label">Destinations</span>
  </div>
  <div class="stat-item">
    <span class="stat-num">10K+</span>
    <span class="stat-label">Happy Travelers</span>
  </div>
  <div class="stat-item">
    <span class="stat-num">8848m</span>
    <span class="stat-label">Highest Peak</span>
  </div>
  <div class="stat-item">
    <span class="stat-num">7</span>
    <span class="stat-label">Provinces</span>
  </div>
</div>


<!-- ===== DESTINATIONS ===== -->
<section class="destinations">
  <div style="text-align:center; margin-bottom: 0;">
    <span class="section-label">Top Picks</span>
    <h2 class="section-heading">Popular Destinations</h2>
  </div>

  <div class="dest-grid">

    <div class="dest-card">
      <img src="images/destination/kathmandu1.jpg" alt="Kathmandu">
      <div class="dest-overlay"></div>
      <div class="dest-info">
        <div>
          <div class="dest-name">Kathmandu</div>
          <div class="dest-tag">Cultural Capital</div>
        </div>
        <a href="info.php?place=kathmandu" class="dest-btn"><i class="bi bi-arrow-right"></i></a>
      </div>
    </div>

    <div class="dest-card">
      <img src="images/destination/sudurpaschim1.jpg" alt="Sudurpaschim">
      <div class="dest-overlay"></div>
      <div class="dest-info">
        <div>
          <div class="dest-name">Sudurpaschim</div>
          <div class="dest-tag">Far West Province</div>
        </div>
        <a href="info.php?place=sudurpaschim" class="dest-btn"><i class="bi bi-arrow-right"></i></a>
      </div>
    </div>

    <div class="dest-card">
      <img src="images/destination/rara1.jpg" alt="Karnali">
      <div class="dest-overlay"></div>
      <div class="dest-info">
        <div>
          <div class="dest-name">Karnali</div>
          <div class="dest-tag">Rara Lake Region</div>
        </div>
        <a href="info.php?place=karnali" class="dest-btn"><i class="bi bi-arrow-right"></i></a>
      </div>
    </div>

    <div class="dest-card">
      <img src="images/destination/lumbini1.jpg" alt="Lumbini">
      <div class="dest-overlay"></div>
      <div class="dest-info">
        <div>
          <div class="dest-name">Lumbini</div>
          <div class="dest-tag">Birthplace of Buddha</div>
        </div>
        <a href="info.php?place=lumbini" class="dest-btn"><i class="bi bi-arrow-right"></i></a>
      </div>
    </div>

  </div>

  <div class="view-all-wrap">
    <a href="destination.html" class="btn-outline-primary-custom">View All Destinations <i class="bi bi-arrow-right ms-1"></i></a>
  </div>
</section>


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
          <a href="index.html" style="color:rgba(255,255,255,0.5); text-decoration:none; font-size:0.9rem; transition:0.2s;" onmouseover="this.style.color='#f4a826'" onmouseout="this.style.color='rgba(255,255,255,0.5)'">Home</a>
          <a href="destination.html" style="color:rgba(255,255,255,0.5); text-decoration:none; font-size:0.9rem; transition:0.2s;" onmouseover="this.style.color='#f4a826'" onmouseout="this.style.color='rgba(255,255,255,0.5)'">Destinations</a>
          <a href="gallery.html" style="color:rgba(255,255,255,0.5); text-decoration:none; font-size:0.9rem; transition:0.2s;" onmouseover="this.style.color='#f4a826'" onmouseout="this.style.color='rgba(255,255,255,0.5)'">Gallery</a>
          <a href="feedback.html" style="color:rgba(255,255,255,0.5); text-decoration:none; font-size:0.9rem; transition:0.2s;" onmouseover="this.style.color='#f4a826'" onmouseout="this.style.color='rgba(255,255,255,0.5)'">Feedback</a>
        </div>
      </div>

      <div class="col-md-4">
        <h5 style="color:#fff; margin-bottom:16px; font-family:'Playfair Display',serif;">Contact Us</h5>
        <div class="contact-info">
          <p>Ishwor Bist — <a href="/cdn-cgi/l/email-protection#cda4bea5baa2bfafa4beb9f4f48daaa0aca4a1e3aea2a0"><span class="__cf_email__" data-cfemail="7f160c1708100d1d160c0b46463f18121e1613511c1012">ishworbist99@gmail.com</span></a></p>
          <p>Jagdish Bhatt — <a href="/cdn-cgi/l/email-protection#13797274777a607b717b72676722272353747e727a7f3d707c7e"><span class="__cf_email__" data-cfemail="462c2721222f352e242e27323277727606212b272f2a6825292b">jagdishbhatt140@gmail.com</span></a></p>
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


<!-- Bootstrap JS -->
<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

<script>
  // ===== AUTH STATE =====
  // Check login: reads 'isLoggedIn' from sessionStorage.
  // Set sessionStorage.setItem('isLoggedIn','true') on your login success page (signin.php).
  // Set sessionStorage.removeItem('isLoggedIn') on logout.

  function isLoggedIn() {
    return localStorage.getItem('isLoggedIn') === 'true'; 
  }

  function logout() {
    sessionStorage.removeItem('isLoggedIn');
    sessionStorage.removeItem('username');
    window.location.href = 'logout.php';
  }

  function renderAuthBtn() {
    const desktopBtn = document.getElementById('nav-auth-btn');
    const mobileBtn  = document.getElementById('mobile-auth-btn');
    // Pass current page so user returns here after sign-in
    const signinUrl  = 'signin.php?redirect=index.php';

    if (isLoggedIn()) {
      const user = sessionStorage.getItem('username') || '';
      desktopBtn.innerHTML = `
        <span style="color:rgba(255,255,255,0.55);font-size:0.82rem;margin-right:6px;">
          <i class="bi bi-person-check" style="color:var(--accent);"></i> ${user}
        </span>
        <a href="#" class="btn-auth" onclick="logout(); return false;">
          <i class="bi bi-box-arrow-right" style="margin-right:5px;"></i>Logout
        </a>`;
      mobileBtn.innerHTML = `<i class="bi bi-box-arrow-right me-2"></i>Logout`;
      mobileBtn.onclick = function(e){ e.preventDefault(); logout(); };
    } else {
      desktopBtn.innerHTML = `<a href="${signinUrl}" class="btn-auth">
        <i class="bi bi-person" style="margin-right:5px;"></i>Sign In
      </a>`;
      mobileBtn.innerHTML = `<i class="bi bi-person me-2"></i>Sign In`;
      mobileBtn.href = signinUrl;
    }
  }

  renderAuthBtn();

  // ===== SLIDESHOW =====
  let current = 0;
  const slides = document.querySelectorAll('.slide');
  const dots   = document.querySelectorAll('.sdot');

  function goToSlide(n) {
    slides[current].classList.remove('active');
    dots[current].classList.remove('active');
    current = (n + slides.length) % slides.length;
    slides[current].classList.add('active');
    dots[current].classList.add('active');
  }

  function changeSlide(dir) { goToSlide(current + dir); }

  // Fix this last part: Actual slideshow timer
  let slideshowTimer = setInterval(() => {
    changeSlide(1);
  }, 4000);

  // Optional: Pause slideshow on hover
  const heroSection = document.querySelector('.hero');
  if (heroSection) {
    heroSection.addEventListener('mouseenter', () => clearInterval(slideshowTimer));
    heroSection.addEventListener('mouseleave', () => {
      slideshowTimer = setInterval(() => {
        changeSlide(1);
      }, 4000);
    });
  }
</script>
</body>
</html>