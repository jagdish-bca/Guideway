<?php
session_start();
include_once("junk.php"); // Database connection

// ==========================
// CHECK LOGIN
// ==========================
if (!isset($_SESSION['user'])) {
    if (isset($_GET['destination']) && !empty($_GET['destination'])) {
        $destination = urlencode($_GET['destination']);
        header("Location: signin.php?destination=" . $destination);
    } else {
        header("Location: signin.php");
    }
    exit();
}

// ==========================
// CHECK DESTINATION
// ==========================
if (!isset($_GET['destination']) || empty($_GET['destination'])) {
    die("No destination selected.");
}

$destination = $_GET['destination'];

// ==========================
// FETCH CUSTOMER PROFILE
// ==========================
$username    = $_SESSION['user'];
$profileStmt = $db->prepare("SELECT * FROM customer WHERE fname = ?");
$profileStmt->bind_param("s", $username);
$profileStmt->execute();
$profileResult = $profileStmt->get_result();
$profile       = $profileResult->num_rows > 0 ? $profileResult->fetch_assoc() : null;
$profileCity   = $profile ? htmlspecialchars($profile['city']) : '';
$profileName   = $profile ? htmlspecialchars($profile['fname']) : $username;

// ==========================
// PICKUP CITY — from POST or profile default
// ==========================
$pickupCity = isset($_POST['pickup_city']) && !empty($_POST['pickup_city'])
    ? htmlspecialchars($_POST['pickup_city'])
    : $profileCity;

// ==========================
// FETCH GUIDES
// ==========================
$guideStmt = $db->prepare("SELECT * FROM guide WHERE gcity = ?");
$guideStmt->bind_param("s", $destination);
$guideStmt->execute();
$guideResult = $guideStmt->get_result();

// ==========================
// FETCH HOTELS
// ==========================
$hotelStmt = $db->prepare("SELECT * FROM hotels WHERE hcity = ?");
$hotelStmt->bind_param("s", $destination);
$hotelStmt->execute();
$hotelResult = $hotelStmt->get_result();

// ==========================
// CHECK IF CUSTOMER ALREADY SENT A REQUEST FOR THIS DESTINATION
// ==========================
$alreadySent = false;
if ($profile) {
    $customer_id_check = (int)$profile['id'];
    $dupCheckStmt = $db->prepare("SELECT id FROM user_requests WHERE customer_id = ? AND destination = ?");
    $dupCheckStmt->bind_param("is", $customer_id_check, $destination);
    $dupCheckStmt->execute();
    $dupCheckResult = $dupCheckStmt->get_result();
    $alreadySent    = $dupCheckResult->num_rows > 0;
}

// ==========================
// HANDLE SEND REQUEST
// ==========================
$requestSuccess = false;
$requestError   = false;

if (isset($_POST['send_request'])) {

    if ($alreadySent) {
        // Block duplicate — already sent for this destination
        $requestError = false;
        $requestSuccess = false;
    } else {
        $custStmt = $db->prepare("SELECT id, fname, email, phone, city FROM customer WHERE fname = ?");
        $custStmt->bind_param("s", $username);
        $custStmt->execute();
        $custResult = $custStmt->get_result();

        if ($custResult->num_rows > 0) {
            $customer       = $custResult->fetch_assoc();
            $customer_id    = (int)$customer['id'];
            $customer_name  = $customer['fname'];
            $customer_email = $customer['email'];
            $customer_phone = $customer['phone'];
            $customer_city  = $pickupCity;
            $message        = "Send Request";

            // Double-check no duplicate (race-condition safety)
            $safeCheck = $db->prepare("SELECT id FROM user_requests WHERE customer_id = ? AND destination = ?");
            $safeCheck->bind_param("is", $customer_id, $destination);
            $safeCheck->execute();
            $safeResult = $safeCheck->get_result();

            if ($safeResult->num_rows > 0) {
                // Already exists — mark as already sent
                $alreadySent = true;
            } else {
                // Insert new request
                $reqStmt = $db->prepare("INSERT INTO user_requests 
                    (customer_id, customer_name, email, phone, destination, pickup_city, message)
                    VALUES (?, ?, ?, ?, ?, ?, ?)");
                $reqStmt->bind_param("issssss",
                    $customer_id,
                    $customer_name,
                    $customer_email,
                    $customer_phone,
                    $destination,
                    $customer_city,
                    $message
                );
                $requestSuccess = $reqStmt->execute();

                // Mark as sent so UI updates immediately
                if ($requestSuccess) {
                    $alreadySent = true;
                }

                // ✅ Auto-increment tourists_guided when guide request is sent
                if ($requestSuccess && !empty($_POST['guide_id'])) {
                    $guide_id = (int)$_POST['guide_id'];
                    $incStmt  = $db->prepare("UPDATE guide SET tourists_guided = tourists_guided + 1 WHERE gid = ?");
                    $incStmt->bind_param("i", $guide_id);
                    $incStmt->execute();

                    // ✅ Auto-increment price by 500 for every 10 tourists guided
                    $fetchStmt = $db->prepare("SELECT tourists_guided FROM guide WHERE gid = ?");
                    $fetchStmt->bind_param("i", $guide_id);
                    $fetchStmt->execute();
                    $fetchResult = $fetchStmt->get_result();

                    if ($fetchRow = $fetchResult->fetch_assoc()) {
                        $currentTourists = (int)$fetchRow['tourists_guided'];
                        if ($currentTourists > 0 && $currentTourists % 10 === 0) {
                            $priceStmt = $db->prepare("UPDATE guide SET price = price + 500 WHERE gid = ?");
                            $priceStmt->bind_param("i", $guide_id);
                            $priceStmt->execute();
                        }
                    }
                }

                if (!$requestSuccess) $requestError = true;
            }
        } else {
            $requestError = true;
        }
    }
}

// Specialization icon map
$specIcons = [
    'Trekking'       => 'bi-signpost-2-fill',
    'Cultural Tour'  => 'bi-building-fill',
    'Wildlife Tour'  => 'bi-tree-fill',
    'Adventure Tour' => 'bi-lightning-fill',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Guides & Hotels — <?php echo htmlspecialchars($destination); ?> | GuideWay</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="css/guide.css">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar-custom">
  <a href="index.php" class="brand-logo">
    <div class="brand-icon">🌐</div>
    <span class="brand-text">Guide<span>Way</span></span>
  </a>

  <div class="nav-pickup" title="Change pickup city">
    <i class="bi bi-geo-alt-fill"></i>
    <div>
      <div class="nav-pickup-label">Pickup from</div>
      <div class="nav-pickup-city" id="navPickupDisplay"><?php echo $pickupCity ?: 'Select city'; ?></div>
    </div>
    <i class="bi bi-chevron-down" style="font-size:0.7rem;color:rgba(255,255,255,0.35);margin-left:4px;"></i>
    <select id="navPickupSelect" onchange="updatePickupCity(this.value)" title="Select pickup city">
      <option value="">-- Select City --</option>
      <?php
      $cities = ['Kathmandu','Pokhara','Chitwan','Lumbini','Janakpur','Dharan','Biratnagar',
                 'Butwal','Bharatpur','Birgunj','Dang','Surkhet','Jumla','Nepalgunj','Dhangadhi'];
      foreach ($cities as $c) {
          $sel = ($pickupCity === $c) ? 'selected' : '';
          echo "<option value=\"$c\" $sel>$c</option>";
      }
      ?>
    </select>
  </div>

  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="destination.html">Destination</a></li>
    <li><a href="gallery.html">Gallery</a></li>
    <li><a href="feedback.html">Feedback</a></li>
  </ul>

  <div class="profile-btn" tabindex="0">
    <div class="profile-avatar"><?php echo strtoupper(substr($profileName, 0, 1)); ?></div>
    <span class="profile-name"><?php echo $profileName; ?></span>
    <i class="bi bi-chevron-down" style="font-size:0.7rem;color:rgba(255,255,255,0.35);margin-left:2px;"></i>
    <div class="profile-dropdown">
      <div class="profile-dropdown-header">
        <div class="pd-name"><?php echo $profileName; ?></div>
        <div class="pd-email"><?php echo $profile ? htmlspecialchars($profile['email']) : ''; ?></div>
      </div>
      <a href="#" onclick="openProfileModal(); return false;"><i class="bi bi-person-circle"></i> View Profile</a>
      <a href="destination.html"><i class="bi bi-compass"></i> Destinations</a>
      <a href="gallery.html"><i class="bi bi-images"></i> Gallery</a>
      <a href="logout.php" class="danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>
  </div>

  <button class="hamburger" id="hamburger" aria-label="Menu">
    <span></span><span></span><span></span>
  </button>
</nav>

<!-- Mobile menu -->
<div class="mobile-menu" id="mobileMenu">
  <a href="index.php"><i class="bi bi-house"></i>Home</a>
  <a href="destination.html"><i class="bi bi-compass"></i>Destination</a>
  <a href="gallery.html"><i class="bi bi-images"></i>Gallery</a>
  <a href="feedback.html"><i class="bi bi-chat-dots"></i>Feedback</a>
  <a href="logout.php" style="color:#ff6b6b;"><i class="bi bi-box-arrow-right"></i>Logout</a>
</div>

<!-- ===== TOAST ===== -->
<div class="toast-wrap" id="toastWrap"></div>

<!-- ===== PAGE HERO ===== -->
<section class="page-hero">
  <div class="hero-breadcrumb">
    <a href="index.php">Home</a>
    <i class="bi bi-chevron-right"></i>
    <a href="destination.html">Destinations</a>
    <i class="bi bi-chevron-right"></i>
    <span><?php echo htmlspecialchars($destination); ?></span>
  </div>

  <div class="hero-tag"><i class="bi bi-pin-map-fill"></i> Guides &amp; Hotels</div>

  <h1 class="hero-title">Explore <span><?php echo htmlspecialchars($destination); ?></span></h1>
  <p class="hero-subtitle">Find trusted local guides and comfortable hotels for your journey.</p>

  <form method="POST" id="pickupForm">
    <input type="hidden" name="destination" value="<?php echo htmlspecialchars($destination); ?>">
    <div class="pickup-bar">
      <span class="pickup-bar-label"><i class="bi bi-geo-alt-fill"></i> Your pickup city</span>
      <div class="pickup-select-wrap">
        <select name="pickup_city" id="pickupSelect" class="pickup-select"
                onchange="document.getElementById('pickupForm').submit()">
          <option value="">-- Select City --</option>
          <?php foreach ($cities as $c) {
              $sel = ($pickupCity === $c) ? 'selected' : '';
              echo "<option value=\"$c\" $sel>$c</option>";
          } ?>
        </select>
        <i class="bi bi-chevron-down"></i>
      </div>
      <?php if ($pickupCity): ?>
      <span style="font-size:0.8rem;color:rgba(255,255,255,0.4);">
        <i class="bi bi-check-circle-fill" style="color:#4dcc8f;"></i>
        Pickup set to <strong style="color:#fff;"><?php echo $pickupCity; ?></strong>
      </span>
      <?php endif; ?>
    </div>
  </form>

  <div class="hero-stats">
    <div class="stat-chip"><i class="bi bi-person-badge"></i><strong><?php echo $guideResult ? $guideResult->num_rows : 0; ?></strong> Guides</div>
    <div class="stat-chip"><i class="bi bi-building"></i><strong><?php echo $hotelResult ? $hotelResult->num_rows : 0; ?></strong> Hotels</div>
    <?php if ($pickupCity): ?>
    <div class="stat-chip"><i class="bi bi-geo-alt-fill"></i>Pickup: <strong style="color:var(--accent);"><?php echo $pickupCity; ?></strong></div>
    <?php endif; ?>
    <?php if ($alreadySent): ?>
    <div class="stat-chip" style="background:rgba(77,204,143,0.15);border-color:rgba(77,204,143,0.3);">
      <i class="bi bi-check-circle-fill" style="color:#4dcc8f;"></i>
      <span style="color:#4dcc8f;">Request Already Sent</span>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- ===== TABS ===== -->
<div class="tabs-wrap">
  <div class="tabs">
    <button class="tab-btn active" data-tab="guides" onclick="switchTab('guides')">
      <i class="bi bi-person-badge"></i> Guides
      <span class="tab-badge"><?php echo $guideResult ? $guideResult->num_rows : 0; ?></span>
    </button>
    <button class="tab-btn" data-tab="hotels" onclick="switchTab('hotels')">
      <i class="bi bi-building"></i> Hotels
      <span class="tab-badge"><?php echo $hotelResult ? $hotelResult->num_rows : 0; ?></span>
    </button>
  </div>
</div>

<!-- ===== GUIDES TAB ===== -->
<div class="tab-content active" id="tab-guides">
  <div class="cards-grid">
    <?php
    $guideStmt2 = $db->prepare("SELECT * FROM guide WHERE gcity = ?");
    $guideStmt2->bind_param("s", $destination);
    $guideStmt2->execute();
    $guideResult2 = $guideStmt2->get_result();

    if ($guideResult2 && $guideResult2->num_rows > 0):
        while ($guide = $guideResult2->fetch_assoc()):
            $initial   = strtoupper(substr($guide['gname'], 0, 1));
            $spec      = !empty($guide['specialization']) ? $guide['specialization'] : '';
            $specSlug  = strtolower(str_replace(' ', '-', explode(' ', $spec)[0]));
            $specClass = in_array($specSlug, ['trekking','cultural','wildlife','adventure']) ? $specSlug : '';
            $specIcon  = $specIcons[$spec] ?? 'bi-compass-fill';
            $badgeClass= 'badge-' . $specClass;
            $langs     = !empty($guide['languages']) ? array_map('trim', explode(',', $guide['languages'])) : [];
            $bio       = !empty($guide['bio']) ? $guide['bio'] : '';
            $bioShort  = mb_strlen($bio) > 180 ? mb_substr($bio, 0, 180) . '…' : $bio;
            $tourists  = isset($guide['tourists_guided']) ? (int)$guide['tourists_guided'] : 0;
            $price     = !empty($guide['price']) ? $guide['price'] : null;
    ?>
      <div class="info-card">
        <div class="card-spec-banner <?php echo $specClass; ?>"></div>

        <div class="card-body">
          <!-- Header -->
          <div class="card-header-row">
            <div class="card-avatar">
              <?php echo $initial; ?>
              <div class="avatar-verified"><i class="bi bi-check"></i></div>
            </div>
            <div class="card-header-info">
              <div class="card-name"><?php echo htmlspecialchars($guide['gname']); ?></div>
              <div class="card-badges">
                <span class="card-type-badge badge-guide"><i class="bi bi-patch-check-fill"></i> Local Guide</span>
                <?php if ($specClass): ?>
                <span class="card-type-badge <?php echo $badgeClass; ?>">
                  <i class="bi <?php echo $specIcon; ?>"></i>
                  <?php echo htmlspecialchars($spec); ?>
                </span>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Price block -->
          <?php if ($price): ?>
          <div class="card-price-block">
            <div>
              <div class="price-label">Daily Rate</div>
              <div class="price-value">Rs. <?php echo number_format($price); ?></div>
              <div class="price-unit">per day / per person</div>
            </div>
            <?php if ($tourists > 0): ?>
            <div class="tourist-counter">
              <i class="bi bi-people-fill"></i>
              <?php echo $tourists; ?> tourist<?php echo $tourists != 1 ? 's' : ''; ?> guided
            </div>
            <?php endif; ?>
          </div>
          <?php elseif ($tourists > 0): ?>
          <div style="margin-bottom:14px;">
            <div class="tourist-counter" style="display:inline-flex;">
              <i class="bi bi-people-fill"></i>
              <?php echo $tourists; ?> tourist<?php echo $tourists != 1 ? 's' : ''; ?> guided
            </div>
          </div>
          <?php endif; ?>

          <!-- Bio -->
          <?php if ($bioShort): ?>
          <div class="card-bio">
            <p><?php echo nl2br(htmlspecialchars($bioShort)); ?></p>
          </div>
          <?php endif; ?>

          <!-- Details -->
          <div class="card-details">
            <div class="card-detail">
              <i class="bi bi-envelope-fill"></i>
              <span class="detail-label">Email</span>
              <span><?php echo htmlspecialchars($guide['gemail']); ?></span>
            </div>
            <div class="card-detail">
              <i class="bi bi-telephone-fill"></i>
              <span class="detail-label">Phone</span>
              <span><?php echo htmlspecialchars($guide['gphone']); ?></span>
            </div>
            <div class="card-detail">
              <i class="bi bi-geo-alt-fill"></i>
              <span class="detail-label">Based in</span>
              <span><?php echo htmlspecialchars($guide['gcity']); ?></span>
            </div>
            <?php if (!empty($langs)): ?>
            <div class="card-detail" style="align-items:flex-start;">
              <i class="bi bi-translate" style="margin-top:3px;"></i>
              <span class="detail-label">Languages</span>
              <div class="lang-chips">
                <?php foreach ($langs as $lang): ?>
                <span class="lang-chip"><?php echo htmlspecialchars($lang); ?></span>
                <?php endforeach; ?>
              </div>
            </div>
            <?php endif; ?>
          </div>

          <div class="card-divider"></div>

          <!-- Pickup row -->
          <?php if ($pickupCity): ?>
          <div class="card-pickup-row">
            <i class="bi bi-send-fill"></i>
            <span class="cpu-label">Pickup from</span>
            <span class="cpu-city"><?php echo $pickupCity; ?></span>
            <i class="bi bi-arrow-right" style="color:rgba(255,255,255,0.2);margin-left:auto;"></i>
            <span style="color:rgba(255,255,255,0.5);"><?php echo htmlspecialchars($destination); ?></span>
          </div>
          <?php endif; ?>

          <!-- View button -->
          <button class="btn-view" onclick="openGuideModal(<?php echo (int)($guide['gid'] ?? 0); ?>)">
            <i class="bi bi-eye-fill"></i> View Full Profile
          </button>

          <!-- Request button — disabled if already sent -->
          <form method="POST" class="request-form">
            <input type="hidden" name="pickup_city" value="<?php echo htmlspecialchars($pickupCity); ?>">
            <input type="hidden" name="guide_id"   value="<?php echo (int)($guide['gid'] ?? 0); ?>">
            <?php if ($alreadySent): ?>
            <button type="button" class="btn-request btn-request-sent" disabled>
              <i class="bi bi-check-circle-fill"></i> Request Already Sent
            </button>
            <?php else: ?>
            <button type="submit" name="send_request" class="btn-request">
              <i class="bi bi-send-fill"></i> Send Request
            </button>
            <?php endif; ?>
          </form>

        </div><!-- /.card-body -->
      </div><!-- /.info-card -->
    <?php
        endwhile;
    else: ?>
      <div class="no-data-box">
        <i class="bi bi-person-x"></i>
        <p>No guides available for <strong><?php echo htmlspecialchars($destination); ?></strong> yet.</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- ===== HOTELS TAB ===== -->
<div class="tab-content" id="tab-hotels">
  <div class="cards-grid">
    <?php
    $hotelStmt2 = $db->prepare("SELECT * FROM hotels WHERE hcity = ?");
    $hotelStmt2->bind_param("s", $destination);
    $hotelStmt2->execute();
    $hotelResult2 = $hotelStmt2->get_result();

    if ($hotelResult2 && $hotelResult2->num_rows > 0):
        while ($hotel = $hotelResult2->fetch_assoc()):
            $initial     = strtoupper(substr($hotel['hname'], 0, 1));
            $hRating     = isset($hotel['rating'])      ? (int)$hotel['rating']      : 0;
            $hPrice      = isset($hotel['price'])       ? $hotel['price']            : null;
            $hRooms      = !empty($hotel['room_types']) ? array_map('trim', explode(',', $hotel['room_types'])) : [];
            $hFacilities = !empty($hotel['facilities']) ? array_map('trim', explode(',', $hotel['facilities'])) : [];
            $hBio        = !empty($hotel['description'])? $hotel['description']      : '';
            $hBioShort   = mb_strlen($hBio) > 160 ? mb_substr($hBio, 0, 160) . '…' : $hBio;
            $hAddress    = !empty($hotel['address'])    ? $hotel['address']          : '';
            $roomIcons   = ['Single'=>'bi-person','Double'=>'bi-people','Deluxe'=>'bi-stars'];
    ?>
      <div class="info-card">
        <div class="card-spec-banner" style="background:linear-gradient(90deg,#0d2240,#2a6ab8);"></div>
        <div class="card-body">

          <!-- Header -->
          <div class="card-header-row">
            <div class="card-avatar hotel-avatar"><?php echo $initial; ?></div>
            <div class="card-header-info">
              <div class="card-name"><?php echo htmlspecialchars($hotel['hname']); ?></div>
              <div class="card-badges" style="gap:6px;">
                <span class="card-type-badge badge-hotel"><i class="bi bi-building"></i> Hotel</span>
                <?php if ($hRating > 0): ?>
                <span class="hotel-stars">
                  <?php for ($s = 1; $s <= 5; $s++): ?>
                    <i class="bi bi-star-fill <?php echo $s <= $hRating ? 'star-filled' : 'star-empty'; ?>"></i>
                  <?php endfor; ?>
                </span>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Price block -->
          <?php if ($hPrice): ?>
          <div class="hotel-price-block">
            <div>
              <div class="price-label">Price Per Day</div>
              <div class="hotel-price-value">Rs. <?php echo number_format($hPrice); ?></div>
              <div class="price-unit">per room / per night</div>
            </div>
            <?php if (!empty($hRooms)): ?>
            <div style="text-align:right;">
              <div class="price-label" style="margin-bottom:5px;">Room Types</div>
              <div class="room-chips" style="justify-content:flex-end;">
                <?php foreach (array_slice($hRooms, 0, 3) as $r): ?>
                <span class="room-chip"><i class="bi <?php echo $roomIcons[$r] ?? 'bi-door-open'; ?>"></i><?php echo htmlspecialchars($r); ?></span>
                <?php endforeach; ?>
              </div>
            </div>
            <?php endif; ?>
          </div>
          <?php endif; ?>

          <!-- Bio -->
          <?php if ($hBioShort): ?>
          <div class="card-hotel-bio"><?php echo nl2br(htmlspecialchars($hBioShort)); ?></div>
          <?php endif; ?>

          <!-- Details -->
          <div class="card-details">
            <div class="card-detail">
              <i class="bi bi-telephone-fill"></i>
              <span class="detail-label">Phone</span>
              <span><?php echo htmlspecialchars($hotel['hphone']); ?></span>
            </div>
            <?php if ($hAddress): ?>
            <div class="card-detail">
              <i class="bi bi-map-fill"></i>
              <span class="detail-label">Address</span>
              <span><?php echo htmlspecialchars($hAddress); ?></span>
            </div>
            <?php endif; ?>
            <div class="card-detail">
              <i class="bi bi-send-fill"></i>
              <span class="detail-label">Pickup</span>
              <span><?php echo htmlspecialchars($hotel['hpickup_city'] ?? 'Not specified'); ?></span>
            </div>
            <?php if (!empty($hFacilities)): ?>
            <div class="card-detail" style="align-items:flex-start;">
              <i class="bi bi-grid-fill" style="margin-top:3px;"></i>
              <span class="detail-label">Facilities</span>
              <div class="facility-chips">
                <?php foreach (array_slice($hFacilities, 0, 4) as $f): ?>
                <span class="facility-chip"><i class="bi bi-check2"></i><?php echo htmlspecialchars($f); ?></span>
                <?php endforeach; ?>
                <?php if (count($hFacilities) > 4): ?>
                <span class="facility-chip">+<?php echo count($hFacilities) - 4; ?> more</span>
                <?php endif; ?>
              </div>
            </div>
            <?php endif; ?>
          </div>

          <div class="card-divider"></div>

          <!-- Pickup row -->
          <?php if ($pickupCity): ?>
          <div class="card-pickup-row">
            <i class="bi bi-send-fill"></i>
            <span class="cpu-label">Pickup from</span>
            <span class="cpu-city"><?php echo $pickupCity; ?></span>
            <i class="bi bi-arrow-right" style="color:rgba(255,255,255,0.2);margin-left:auto;"></i>
            <span style="color:rgba(255,255,255,0.5);"><?php echo htmlspecialchars($destination); ?></span>
          </div>
          <?php endif; ?>

          <!-- View button -->
          <button class="btn-view" style="border-color:rgba(74,144,217,0.3);color:#7ab8f5;"
            onclick="openHotelModal(<?php echo (int)($hotel['hid'] ?? 0); ?>)">
            <i class="bi bi-eye-fill"></i> View Hotel Details
          </button>

          <!-- Request button — disabled if already sent -->
          <form method="POST" class="request-form">
            <input type="hidden" name="pickup_city" value="<?php echo htmlspecialchars($pickupCity); ?>">
            <?php if ($alreadySent): ?>
            <button type="button" class="btn-request btn-request-sent"
              style="background:rgba(77,204,143,0.15);border:1px solid rgba(77,204,143,0.3);
                     color:#4dcc8f;cursor:not-allowed;opacity:0.85;" disabled>
              <i class="bi bi-check-circle-fill"></i> Request Already Sent
            </button>
            <?php else: ?>
            <button type="submit" name="send_request" class="btn-request"
              style="background:linear-gradient(135deg,#1a3d6e,#2a6ab8);">
              <i class="bi bi-send-fill"></i> Send Request
            </button>
            <?php endif; ?>
          </form>

        </div>
      </div>
    <?php
        endwhile;
    else: ?>
      <div class="no-data-box">
        <i class="bi bi-building-x"></i>
        <p>No hotels available for <strong><?php echo htmlspecialchars($destination); ?></strong> yet.</p>
      </div>
    <?php endif; ?>
  </div>
</div>

<!-- ===== BACK BUTTON ===== -->
<div style="max-width:1200px;margin:0 auto;padding:0 40px 60px;display:flex;gap:12px;">
  <a href="destination.html" style="
    display:inline-flex;align-items:center;gap:8px;
    padding:11px 24px;border-radius:10px;
    background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.12);
    color:rgba(255,255,255,0.7);text-decoration:none;
    font-size:0.88rem;font-weight:500;transition:0.2s;
  " onmouseover="this.style.background='rgba(255,255,255,0.12)';this.style.color='#fff'"
    onmouseout="this.style.background='rgba(255,255,255,0.07)';this.style.color='rgba(255,255,255,0.7)'">
    <i class="bi bi-arrow-left"></i> Back to Destinations
  </a>
</div>

<!-- ===== FOOTER ===== -->
<footer class="footer-section">
  <div style="max-width:1200px;margin:0 auto;">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="footer-brand">Guide<span>Way</span></div>
        <p class="footer-tagline">Your trusted companion for exploring Nepal's wonders.</p>
        <div class="social-links">
          <a href="https://www.facebook.com/"  class="social-link" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a>
          <a href="https://www.instagram.com/" class="social-link" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a>
          <a href="https://twitter.com/"       class="social-link" target="_blank" rel="noopener"><i class="bi bi-twitter-x"></i></a>
        </div>
      </div>
      <div class="col-md-4">
        <h5 style="color:#fff;margin-bottom:14px;font-family:'Playfair Display',serif;">Quick Links</h5>
        <div class="footer-links">
          <a href="index.php">Home</a>
          <a href="destination.html">Destinations</a>
          <a href="gallery.html">Gallery</a>
          <a href="feedback.html">Feedback</a>
        </div>
      </div>
      <div class="col-md-4">
        <h5 style="color:#fff;margin-bottom:14px;font-family:'Playfair Display',serif;">Contact Us</h5>
        <div style="font-size:0.85rem;line-height:2;color:rgba(255,255,255,0.5);">
          <p>Ishwor Bist — <a href="#" style="color:var(--accent);text-decoration:none;">ishworbist99@gmail.com</a></p>
          <p>Jagdish Bhatt — <a href="#" style="color:var(--accent);text-decoration:none;">jagdishbhatt140@gmail.com</a></p>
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

<!-- ===== GUIDE FULLSCREEN MODAL ===== -->
<div class="guide-modal-overlay" id="guideModal">
  <div class="guide-modal" id="guideModalBox">
    <button class="gm-close" onclick="closeGuideModal()"><i class="bi bi-x-lg"></i></button>

    <div class="gm-hero">
      <div class="gm-hero-bg" id="gmHeroBg"></div>
      <div class="gm-hero-content">
        <div style="display:flex;align-items:flex-end;gap:20px;">
          <div class="gm-avatar-wrap">
            <div class="gm-avatar" id="gmAvatar"></div>
            <div class="gm-avatar-badge"><i class="bi bi-check"></i></div>
          </div>
          <div>
            <div class="gm-hero-title" id="gmName"></div>
            <div class="gm-hero-badges" id="gmBadges"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="gm-body">
      <div class="gm-stats-row" id="gmStatsRow"></div>

      <div id="gmBioSection" style="display:none;">
        <div class="gm-section-title"><i class="bi bi-quote"></i> About This Guide</div>
        <div class="gm-bio-full" id="gmBioFull"></div>
      </div>

      <div id="gmLangSection" style="display:none;">
        <div class="gm-section-title"><i class="bi bi-translate"></i> Languages Spoken</div>
        <div class="gm-lang-chips" id="gmLangChips"></div>
      </div>

      <div class="gm-section-title"><i class="bi bi-info-circle"></i> Guide Details</div>
      <div class="gm-info-grid" id="gmInfoGrid"></div>

      <div class="gm-actions">
        <?php if ($alreadySent): ?>
        <button type="button" class="gm-btn-request"
          style="flex:1;background:rgba(77,204,143,0.15);border:1px solid rgba(77,204,143,0.4);
                 color:#4dcc8f;cursor:not-allowed;" disabled>
          <i class="bi bi-check-circle-fill"></i> Request Already Sent for <?php echo htmlspecialchars($destination); ?>
        </button>
        <?php else: ?>
        <form method="POST" style="flex:1;margin:0;" id="gmRequestForm">
          <input type="hidden" name="pickup_city" value="<?php echo htmlspecialchars($pickupCity); ?>">
          <input type="hidden" name="guide_id" id="gmGuideIdInput" value="">
          <button type="submit" name="send_request" class="gm-btn-request">
            <i class="bi bi-send-fill"></i> Send Request to This Guide
          </button>
        </form>
        <?php endif; ?>
        <button class="gm-btn-close-action" onclick="closeGuideModal()">
          <i class="bi bi-x-circle"></i> Close
        </button>
      </div>
    </div>
  </div>
</div>

<?php
$guideDataStmt = $db->prepare("SELECT * FROM guide WHERE gcity = ?");
$guideDataStmt->bind_param("s", $destination);
$guideDataStmt->execute();
$guideDataResult = $guideDataStmt->get_result();
$guidesJS = [];
while ($g = $guideDataResult->fetch_assoc()) {
    $guidesJS[] = [
        'gid'             => (int)($g['gid'] ?? 0),
        'gname'           => $g['gname'],
        'gemail'          => $g['gemail'],
        'gphone'          => $g['gphone'],
        'gcity'           => $g['gcity'],
        'price'           => $g['price'] ? (float)$g['price'] : null,
        'specialization'  => $g['specialization'] ?? '',
        'languages'       => $g['languages'] ?? '',
        'bio'             => $g['bio'] ?? '',
        'tourists_guided' => (int)($g['tourists_guided'] ?? 0),
    ];
}
?>
<script>
const GUIDES_DATA   = <?php echo json_encode($guidesJS, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
const ALREADY_SENT  = <?php echo $alreadySent ? 'true' : 'false'; ?>;
const DESTINATION   = <?php echo json_encode($destination, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

const SPEC_SLUG  = { 'Trekking':'trekking','Cultural Tour':'cultural','Wildlife Tour':'wildlife','Adventure Tour':'adventure' };
const SPEC_ICON  = { 'Trekking':'bi-signpost-2-fill','Cultural Tour':'bi-building-fill','Wildlife Tour':'bi-tree-fill','Adventure Tour':'bi-lightning-fill' };
const SPEC_COLOR = { 'trekking':'#2ecc71','cultural':'#e056fd','wildlife':'#f39c12','adventure':'#ff6b6b' };
const BADGE_CLASS= { 'Trekking':'badge-trekking','Cultural Tour':'badge-cultural','Wildlife Tour':'badge-wildlife','Adventure Tour':'badge-adventure' };

function openGuideModal(gid) {
  const g = GUIDES_DATA.find(x => x.gid === gid);
  if (!g) return;

  const specSlug  = SPEC_SLUG[g.specialization]  || '';
  const specIcon  = SPEC_ICON[g.specialization]  || 'bi-compass-fill';
  const specColor = SPEC_COLOR[specSlug] || '#f4a826';
  const initial   = (g.gname || '?')[0].toUpperCase();

  document.getElementById('gmHeroBg').className  = 'gm-hero-bg ' + specSlug;
  document.getElementById('gmAvatar').textContent = initial;
  document.getElementById('gmName').textContent   = g.gname;

  let badgesHTML = `<span class="card-type-badge badge-guide"><i class="bi bi-patch-check-fill"></i> Local Guide</span>`;
  if (g.specialization) {
    badgesHTML += `<span class="card-type-badge ${BADGE_CLASS[g.specialization] || ''}">
      <i class="bi ${specIcon}"></i> ${g.specialization}
    </span>`;
  }
  document.getElementById('gmBadges').innerHTML = badgesHTML;

  const tourists = g.tourists_guided || 0;
  const price    = g.price ? 'Rs. ' + Number(g.price).toLocaleString() : 'On Request';
  document.getElementById('gmStatsRow').innerHTML = `
    <div class="gm-stat-card">
      <div class="gm-stat-icon" style="color:${specColor}"><i class="bi bi-people-fill"></i></div>
      <div class="gm-stat-value">${tourists}</div>
      <div class="gm-stat-label">Tourists Guided</div>
    </div>
    <div class="gm-stat-card">
      <div class="gm-stat-icon" style="color:var(--accent)"><i class="bi bi-currency-exchange"></i></div>
      <div class="gm-stat-value" style="font-size:${g.price ? '1.25rem' : '1rem'}">${price}</div>
      <div class="gm-stat-label">Daily Rate</div>
    </div>
    <div class="gm-stat-card">
      <div class="gm-stat-icon" style="color:#7ab8f5"><i class="bi bi-geo-alt-fill"></i></div>
      <div class="gm-stat-value" style="font-size:1rem">${g.gcity}</div>
      <div class="gm-stat-label">Based In</div>
    </div>
  `;

  if (g.bio && g.bio.trim()) {
    document.getElementById('gmBioSection').style.display = 'block';
    document.getElementById('gmBioFull').textContent = g.bio;
  } else {
    document.getElementById('gmBioSection').style.display = 'none';
  }

  const langs = g.languages ? g.languages.split(',').map(l => l.trim()).filter(Boolean) : [];
  if (langs.length > 0) {
    document.getElementById('gmLangSection').style.display = 'block';
    document.getElementById('gmLangChips').innerHTML = langs
      .map(l => `<span class="gm-lang-chip"><i class="bi bi-translate"></i>${l}</span>`)
      .join('');
  } else {
    document.getElementById('gmLangSection').style.display = 'none';
  }

  document.getElementById('gmInfoGrid').innerHTML = `
    <div class="gm-info-item">
      <i class="bi bi-envelope-fill"></i>
      <div>
        <div class="gm-info-item-label">Email Address</div>
        <div class="gm-info-item-value">${g.gemail}</div>
      </div>
    </div>
    <div class="gm-info-item">
      <i class="bi bi-telephone-fill"></i>
      <div>
        <div class="gm-info-item-label">Phone Number</div>
        <div class="gm-info-item-value">${g.gphone}</div>
      </div>
    </div>
    <div class="gm-info-item">
      <i class="bi bi-compass-fill"></i>
      <div>
        <div class="gm-info-item-label">Specialization</div>
        <div class="gm-info-item-value">${g.specialization || 'General Guide'}</div>
      </div>
    </div>
    <div class="gm-info-item">
      <i class="bi bi-geo-alt-fill"></i>
      <div>
        <div class="gm-info-item-label">Operating City</div>
        <div class="gm-info-item-value">${g.gcity}</div>
      </div>
    </div>
  `;

  const inp = document.getElementById('gmGuideIdInput');
  if (inp) inp.value = g.gid;

  document.getElementById('guideModal').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeGuideModal() {
  document.getElementById('guideModal').classList.remove('open');
  document.body.style.overflow = '';
}
document.getElementById('guideModal').addEventListener('click', e => {
  if (e.target === document.getElementById('guideModal')) closeGuideModal();
});
</script>

<!-- ===== HOTEL FULLSCREEN MODAL ===== -->
<div class="hotel-modal-overlay" id="hotelModal">
  <div class="hotel-modal" id="hotelModalBox">
    <button class="hm-close" onclick="closeHotelModal()"><i class="bi bi-x-lg"></i></button>

    <div class="hm-hero">
      <div class="hm-hero-content">
        <div class="hm-avatar" id="hmAvatar"></div>
        <div>
          <div class="hm-hero-title" id="hmName"></div>
          <div class="hm-hero-meta"  id="hmMeta"></div>
        </div>
      </div>
    </div>

    <div class="hm-body">
      <div class="hm-stats-row" id="hmStatsRow"></div>

      <div id="hmDescSection" style="display:none;">
        <div class="hm-section-title"><i class="bi bi-info-circle"></i> About This Hotel</div>
        <div class="hm-description" id="hmDesc"></div>
      </div>

      <div id="hmRoomsSection" style="display:none;">
        <div class="hm-section-title"><i class="bi bi-door-open"></i> Available Room Types</div>
        <div class="hm-rooms-grid" id="hmRoomsGrid"></div>
      </div>

      <div id="hmFacSection" style="display:none;">
        <div class="hm-section-title"><i class="bi bi-grid-fill"></i> Facilities & Amenities</div>
        <div class="hm-facilities-grid" id="hmFacGrid"></div>
      </div>

      <div class="hm-section-title"><i class="bi bi-building"></i> Hotel Information</div>
      <div class="hm-info-grid" id="hmInfoGrid"></div>

      <div class="hm-actions">
        <?php if ($alreadySent): ?>
        <button type="button" class="hm-btn-request"
          style="flex:1;background:rgba(77,204,143,0.15);border:1px solid rgba(77,204,143,0.4);
                 color:#4dcc8f;cursor:not-allowed;" disabled>
          <i class="bi bi-check-circle-fill"></i> Request Already Sent for <?php echo htmlspecialchars($destination); ?>
        </button>
        <?php else: ?>
        <form method="POST" style="flex:1;margin:0;" id="hmRequestForm">
          <input type="hidden" name="pickup_city" value="<?php echo htmlspecialchars($pickupCity); ?>">
          <button type="submit" name="send_request" class="hm-btn-request">
            <i class="bi bi-send-fill"></i> Send Request to This Hotel
          </button>
        </form>
        <?php endif; ?>
        <button class="hm-btn-close-action" onclick="closeHotelModal()">
          <i class="bi bi-x-circle"></i> Close
        </button>
      </div>
    </div>
  </div>
</div>

<?php
$hotelDataStmt = $db->prepare("SELECT * FROM hotels WHERE hcity = ?");
$hotelDataStmt->bind_param("s", $destination);
$hotelDataStmt->execute();
$hotelDataResult = $hotelDataStmt->get_result();
$hotelsJS = [];
while ($h = $hotelDataResult->fetch_assoc()) {
    $hotelsJS[] = [
        'hid'          => (int)($h['hid'] ?? 0),
        'hname'        => $h['hname'],
        'hphone'       => $h['hphone'],
        'hcity'        => $h['hcity'],
        'hpickup_city' => $h['hpickup_city'] ?? '',
        'rating'       => isset($h['rating'])      ? (int)$h['rating']      : 0,
        'price'        => isset($h['price'])        ? (float)$h['price']    : null,
        'room_types'   => $h['room_types']    ?? '',
        'facilities'   => $h['facilities']    ?? '',
        'description'  => $h['description']   ?? '',
        'address'      => $h['address']       ?? '',
    ];
}
?>
<script>
const HOTELS_DATA = <?php echo json_encode($hotelsJS, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

const ROOM_ICONS = { 'Single':'bi-person','Double':'bi-people','Deluxe':'bi-stars' };
const ROOM_SUBS  = { 'Single':'Ideal for solo travelers','Double':'Perfect for couples','Deluxe':'Premium experience' };
const FAC_ICONS  = {
  'WiFi':'bi-wifi','Parking':'bi-p-circle-fill','Restaurant':'bi-cup-hot-fill',
  'Pool':'bi-droplet-fill','Gym':'bi-lightning-fill','Bar':'bi-glass-fill',
  'Spa':'bi-flower1','AC':'bi-thermometer-half','Laundry':'bi-basket-fill',
  'Room Service':'bi-bell-fill','Airport Transfer':'bi-airplane-fill',
  'Conference Hall':'bi-people-fill','Garden':'bi-tree-fill',
  'CCTV':'bi-camera-video-fill','Safe':'bi-shield-lock-fill',
};

function openHotelModal(hid) {
  const h = HOTELS_DATA.find(x => x.hid === hid);
  if (!h) return;

  const initial = (h.hname || '?')[0].toUpperCase();

  document.getElementById('hmAvatar').textContent = initial;
  document.getElementById('hmName').textContent   = h.hname;

  let starsHTML = '<span class="card-type-badge badge-hotel" style="font-size:0.75rem;"><i class="bi bi-building"></i> Hotel</span>';
  if (h.rating > 0) {
    starsHTML += '<span style="display:flex;align-items:center;gap:3px;">';
    for (let s = 1; s <= 5; s++) {
      starsHTML += `<i class="bi bi-star-fill" style="color:${s <= h.rating ? '#f4a826' : 'rgba(255,255,255,0.2)'};font-size:0.9rem;"></i>`;
    }
    starsHTML += `<span style="font-size:0.82rem;color:rgba(255,255,255,0.6);margin-left:4px;">${h.rating}-Star Hotel</span></span>`;
  }
  document.getElementById('hmMeta').innerHTML = starsHTML;

  const price = h.price ? 'Rs. ' + Number(h.price).toLocaleString() : 'On Request';
  const rooms = h.room_types ? h.room_types.split(',').map(r => r.trim()).filter(Boolean) : [];
  const facs  = h.facilities  ? h.facilities.split(',').map(f => f.trim()).filter(Boolean)  : [];

  document.getElementById('hmStatsRow').innerHTML = `
    <div class="hm-stat-card">
      <div class="hm-stat-icon"><i class="bi bi-star-fill" style="color:#f4a826;"></i></div>
      <div class="hm-stat-value">${h.rating > 0 ? h.rating + '★' : 'N/A'}</div>
      <div class="hm-stat-label">Star Rating</div>
    </div>
    <div class="hm-stat-card">
      <div class="hm-stat-icon"><i class="bi bi-currency-exchange"></i></div>
      <div class="hm-stat-value" style="font-size:${h.price ? '1.1rem' : '0.95rem'}">${price}</div>
      <div class="hm-stat-label">Per Night</div>
    </div>
    <div class="hm-stat-card">
      <div class="hm-stat-icon"><i class="bi bi-door-open"></i></div>
      <div class="hm-stat-value">${rooms.length > 0 ? rooms.length : '—'}</div>
      <div class="hm-stat-label">Room Types</div>
    </div>
    <div class="hm-stat-card">
      <div class="hm-stat-icon"><i class="bi bi-grid-fill"></i></div>
      <div class="hm-stat-value">${facs.length > 0 ? facs.length : '—'}</div>
      <div class="hm-stat-label">Facilities</div>
    </div>
  `;

  if (h.description && h.description.trim()) {
    document.getElementById('hmDescSection').style.display = 'block';
    document.getElementById('hmDesc').textContent = h.description;
  } else {
    document.getElementById('hmDescSection').style.display = 'none';
  }

  if (rooms.length > 0) {
    document.getElementById('hmRoomsSection').style.display = 'block';
    document.getElementById('hmRoomsGrid').innerHTML = rooms.map(r => `
      <div class="hm-room-card">
        <div class="hm-room-icon"><i class="bi ${ROOM_ICONS[r] || 'bi-door-open'}"></i></div>
        <div class="hm-room-name">${r}</div>
        <div class="hm-room-sub">${ROOM_SUBS[r] || 'Available'}</div>
      </div>
    `).join('');
  } else {
    document.getElementById('hmRoomsSection').style.display = 'none';
  }

  if (facs.length > 0) {
    document.getElementById('hmFacSection').style.display = 'block';
    document.getElementById('hmFacGrid').innerHTML = facs.map(f => `
      <div class="hm-facility-item">
        <i class="bi ${FAC_ICONS[f] || 'bi-check-circle-fill'}"></i>
        <span>${f}</span>
      </div>
    `).join('');
  } else {
    document.getElementById('hmFacSection').style.display = 'none';
  }

  document.getElementById('hmInfoGrid').innerHTML = `
    <div class="hm-info-item">
      <i class="bi bi-telephone-fill"></i>
      <div>
        <div class="hm-info-item-label">Phone Number</div>
        <div class="hm-info-item-value">${h.hphone}</div>
      </div>
    </div>
    <div class="hm-info-item">
      <i class="bi bi-geo-alt-fill"></i>
      <div>
        <div class="hm-info-item-label">City</div>
        <div class="hm-info-item-value">${h.hcity}</div>
      </div>
    </div>
    ${h.address ? `
    <div class="hm-info-item" style="grid-column:1/-1;">
      <i class="bi bi-map-fill"></i>
      <div>
        <div class="hm-info-item-label">Full Address</div>
        <div class="hm-info-item-value">${h.address}</div>
      </div>
    </div>` : ''}
    <div class="hm-info-item">
      <i class="bi bi-send-fill"></i>
      <div>
        <div class="hm-info-item-label">Pickup City</div>
        <div class="hm-info-item-value">${h.hpickup_city || 'Not specified'}</div>
      </div>
    </div>
  `;

  document.getElementById('hotelModal').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeHotelModal() {
  document.getElementById('hotelModal').classList.remove('open');
  document.body.style.overflow = '';
}
document.getElementById('hotelModal').addEventListener('click', e => {
  if (e.target === document.getElementById('hotelModal')) closeHotelModal();
});
</script>

<!-- ===== PROFILE MODAL ===== -->
<div class="modal-overlay" id="profileModal">
  <div class="modal-box">
    <div class="modal-header">
      <span class="modal-title">My Profile</span>
      <button class="modal-close" onclick="closeProfileModal()"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="modal-body">
      <?php if ($profile): ?>
      <div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;">
        <div style="width:64px;height:64px;border-radius:50%;
          background:linear-gradient(135deg,var(--primary),var(--accent));
          display:flex;align-items:center;justify-content:center;
          font-family:'Playfair Display',serif;font-size:1.6rem;font-weight:700;color:#fff;flex-shrink:0;">
          <?php echo strtoupper(substr($profileName, 0, 1)); ?>
        </div>
        <div>
          <div style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:#fff;">
            <?php echo $profileName; ?>
          </div>
          <div style="font-size:0.82rem;color:rgba(255,255,255,0.4);margin-top:3px;">Registered Traveller</div>
        </div>
      </div>
      <div class="profile-grid">
        <div class="profile-field">
          <label><i class="bi bi-envelope me-1"></i> Email</label>
          <div class="pf-value"><?php echo htmlspecialchars($profile['email']); ?></div>
        </div>
        <div class="profile-field">
          <label><i class="bi bi-telephone me-1"></i> Phone</label>
          <div class="pf-value"><?php echo htmlspecialchars($profile['phone']); ?></div>
        </div>
        <div class="profile-field">
          <label><i class="bi bi-geo-alt me-1"></i> City</label>
          <div class="pf-value"><?php echo htmlspecialchars($profile['city']); ?></div>
        </div>
        <?php if (!empty($profile['address'])): ?>
        <div class="profile-field">
          <label><i class="bi bi-house me-1"></i> Address</label>
          <div class="pf-value"><?php echo htmlspecialchars($profile['address']); ?></div>
        </div>
        <?php endif; ?>
      </div>
      <?php else: ?>
        <p style="color:rgba(255,255,255,0.5);text-align:center;">Profile information not available.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
/* ===== MOBILE MENU ===== */
document.getElementById('hamburger').addEventListener('click', () => {
  document.getElementById('mobileMenu').classList.toggle('open');
});

/* ===== TABS ===== */
function switchTab(name) {
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
  document.querySelector(`[data-tab="${name}"]`).classList.add('active');
  document.getElementById(`tab-${name}`).classList.add('active');
}

/* ===== PROFILE MODAL ===== */
function openProfileModal() {
  document.getElementById('profileModal').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeProfileModal() {
  document.getElementById('profileModal').classList.remove('open');
  document.body.style.overflow = '';
}
document.getElementById('profileModal').addEventListener('click', e => {
  if (e.target === document.getElementById('profileModal')) closeProfileModal();
});
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') { closeProfileModal(); closeGuideModal(); closeHotelModal(); }
});

/* ===== PICKUP CITY sync ===== */
function updatePickupCity(city) {
  document.getElementById('navPickupDisplay').textContent = city || 'Select city';
  const heroSel = document.getElementById('pickupSelect');
  if (heroSel) {
    heroSel.value = city;
    document.getElementById('pickupForm').submit();
  }
}
document.getElementById('pickupSelect')?.addEventListener('change', function () {
  document.getElementById('navPickupDisplay').textContent = this.value || 'Select city';
  const navSel = document.getElementById('navPickupSelect');
  if (navSel) navSel.value = this.value;
});

/* ===== TOAST ===== */
<?php if ($requestSuccess): ?>
  showToast('Request sent successfully! 🎉', 'success');
<?php elseif ($alreadySent && isset($_POST['send_request'])): ?>
  showToast('You have already sent a request for <?php echo htmlspecialchars($destination); ?>!', 'error');
<?php elseif ($requestError): ?>
  showToast('Something went wrong. Please try again.', 'error');
<?php endif; ?>

function showToast(msg, type = 'success') {
  const wrap = document.getElementById('toastWrap');
  const el   = document.createElement('div');
  el.className = `toast-msg ${type}`;
  el.innerHTML = `<i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-circle-fill'}"></i> ${msg}`;
  wrap.appendChild(el);
  setTimeout(() => el.remove(), 4000);
}
</script>
</body>
</html>