<?php
session_start();
include_once('junk.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: signin.html");
    exit();
}

/* ================= FETCH DATA ================= */
$customers     = mysqli_query($db, "SELECT id, fname, email, city, phone FROM customer");
$guides        = mysqli_query($db, "SELECT gid, gname, gemail, gphone, gcity, gpickup_city, destination_id, price, specialization, languages, tourists_guided, bio FROM guide");
$places        = mysqli_query($db, "SELECT pid, pname, pcity FROM places");
$hotels        = mysqli_query($db, "SELECT hid, hname, hphone, hcity, hpickup_city, destination_id, rating, price, room_types, facilities, description, address FROM hotels");
$feedback      = mysqli_query($db, "SELECT id, name, email, feedbk FROM feedback");
$user_requests = mysqli_query($db, "
    SELECT id, customer_name, email, phone, destination, 
          message, created_at 
    FROM user_requests
");

/* ---- row counts for stat cards ---- */
$count_customers = mysqli_num_rows($customers);
$count_guides    = mysqli_num_rows($guides);
$count_places    = mysqli_num_rows($places);
$count_hotels    = mysqli_num_rows($hotels);
$count_feedback  = mysqli_num_rows($feedback);
$count_requests  = mysqli_num_rows($user_requests);

/* reset result pointers */
mysqli_data_seek($customers,     0);
mysqli_data_seek($guides,        0);
mysqli_data_seek($places,        0);
mysqli_data_seek($hotels,        0);
mysqli_data_seek($feedback,      0);
mysqli_data_seek($user_requests, 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard — GuideWay</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="css/admin.css">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar-custom" id="navbar">
  <div style="display:flex;align-items:center;gap:12px;">
    <button class="sidebar-toggle" id="sidebarToggle" title="Toggle sidebar">
      <i class="bi bi-layout-sidebar"></i>
    </button>
    <a href="index.php" class="brand-logo">
      <div class="brand-icon">🌐</div>
      <span class="brand-text">Guide<span>Way</span></span>
    </a>
  </div>
  <div class="nav-right">
    <div class="admin-badge"><i class="bi bi-shield-fill-check"></i> Admin Panel</div>
    <a href="index.php" class="btn-logout" style="background:rgba(255,255,255,0.07);border-color:rgba(255,255,255,0.12);color:rgba(255,255,255,0.6);">
      <i class="bi bi-house"></i> <span class="d-none d-md-inline">Home</span>
    </a>
    <a href="logout.php" class="btn-logout">
      <i class="bi bi-box-arrow-right"></i> <span class="d-none d-md-inline">Logout</span>
    </a>
  </div>
</nav>

<!-- Sidebar overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ===== SIDEBAR ===== -->
<nav class="sidebar" id="sidebar">
  <div class="sidebar-section-label">Overview</div>
  <button class="sidebar-link active" data-target="dashboard">
    <i class="bi bi-grid-1x2-fill"></i> Dashboard
    <span class="link-badge">—</span>
  </button>

  <div class="sidebar-section-label">Management</div>
  <button class="sidebar-link" data-target="customers">
    <i class="bi bi-people-fill"></i> Customers
    <span class="link-badge"><?= $count_customers ?></span>
  </button>
  <button class="sidebar-link" data-target="guides">
    <i class="bi bi-person-badge-fill"></i> Guides
    <span class="link-badge"><?= $count_guides ?></span>
  </button>
  <button class="sidebar-link" data-target="hotels">
    <i class="bi bi-building-fill"></i> Hotels
    <span class="link-badge"><?= $count_hotels ?></span>
  </button>
  <button class="sidebar-link" data-target="places">
    <i class="bi bi-map-fill"></i> Places
    <span class="link-badge"><?= $count_places ?></span>
  </button>
  <button class="sidebar-link" data-target="addplace">
    <i class="bi bi-plus-circle-fill"></i> Add Place Info
  </button>

  <div class="sidebar-section-label">Reports</div>
  <button class="sidebar-link" data-target="feedback">
    <i class="bi bi-chat-dots-fill"></i> Feedback
    <span class="link-badge"><?= $count_feedback ?></span>
  </button>
  <button class="sidebar-link" data-target="user_requests">
    <i class="bi bi-send-fill"></i> User Requests
    <span class="link-badge"><?= $count_requests ?></span>
  </button>
</nav>

<!-- ===== TOAST ===== -->
<div class="toast-wrap" id="toastWrap"></div>

<!-- ===== WORKSPACE ===== -->
<main class="workspace" id="workspace">

  <!-- ===== DASHBOARD ===== -->
  <div id="dashboard" class="section active">
    <div class="page-header">
      <div class="page-header-left">
        <span class="page-tag"><i class="bi bi-grid-1x2-fill"></i> Overview</span>
        <h2 class="page-title">Dashboard</h2>
      </div>
      <span style="font-size:0.82rem;color:rgba(255,255,255,0.3);">
        <?= date('D, d M Y') ?>
      </span>
    </div>

    <div class="stats-row">
      <div class="stat-card" onclick="switchSection('customers')">
        <div class="stat-icon" style="background:rgba(77,204,143,0.15);color:#4dcc8f;"><i class="bi bi-people-fill"></i></div>
        <div class="stat-num"><?= $count_customers ?></div>
        <div class="stat-label">Customers</div>
      </div>
      <div class="stat-card" onclick="switchSection('guides')">
        <div class="stat-icon" style="background:rgba(244,168,38,0.15);color:var(--accent);"><i class="bi bi-person-badge-fill"></i></div>
        <div class="stat-num"><?= $count_guides ?></div>
        <div class="stat-label">Guides</div>
      </div>
      <div class="stat-card" onclick="switchSection('hotels')">
        <div class="stat-icon" style="background:rgba(122,184,245,0.15);color:#7ab8f5;"><i class="bi bi-building-fill"></i></div>
        <div class="stat-num"><?= $count_hotels ?></div>
        <div class="stat-label">Hotels</div>
      </div>
      <div class="stat-card" onclick="switchSection('places')">
        <div class="stat-icon" style="background:rgba(167,139,250,0.15);color:#a78bfa;"><i class="bi bi-map-fill"></i></div>
        <div class="stat-num"><?= $count_places ?></div>
        <div class="stat-label">Places</div>
      </div>
      <div class="stat-card" onclick="switchSection('feedback')">
        <div class="stat-icon" style="background:rgba(251,191,36,0.15);color:#fbbf24;"><i class="bi bi-chat-dots-fill"></i></div>
        <div class="stat-num"><?= $count_feedback ?></div>
        <div class="stat-label">Feedback</div>
      </div>
      <div class="stat-card" onclick="switchSection('user_requests')">
        <div class="stat-icon" style="background:rgba(249,115,22,0.15);color:#f97316;"><i class="bi bi-send-fill"></i></div>
        <div class="stat-num"><?= $count_requests ?></div>
        <div class="stat-label">Requests</div>
      </div>
    </div>

    <div style="background:var(--card-bg);border:1px solid var(--border);border-radius:var(--radius);padding:24px;margin-top:8px;">
      <div style="font-family:'Playfair Display',serif;font-size:1.1rem;color:#fff;margin-bottom:6px;">Welcome back, Admin 👋</div>
      <div style="font-size:0.88rem;color:rgba(255,255,255,0.4);">Manage your GuideWay platform from this dashboard. Click any stat card or use the sidebar to navigate.</div>
    </div>
  </div>

  <!-- ===== CUSTOMERS ===== -->
  <div id="customers" class="section">
    <div class="page-header">
      <div class="page-header-left">
        <span class="page-tag"><i class="bi bi-people-fill"></i> Management</span>
        <h2 class="page-title">Customers</h2>
      </div>
    </div>
    <div class="table-card">
      <div class="table-toolbar">
        <div class="table-search">
          <i class="bi bi-search"></i>
          <input type="text" placeholder="Search customers..." oninput="filterTable(this,'tbl-customers')">
        </div>
        <span class="table-count"><?= $count_customers ?> records</span>
      </div>
      <div class="tbl-wrap">
        <table class="admin-table" id="tbl-customers">
          <thead>
            <tr>
              <th>ID</th><th>Name</th><th>Email</th><th>City</th><th>Phone</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($count_customers === 0): ?>
            <tr class="empty-row"><td colspan="6"><i class="bi bi-people"></i>No customers found</td></tr>
          <?php else: while($row = mysqli_fetch_assoc($customers)): ?>
            <tr>
              <td><span style="color:rgba(255,255,255,0.3);font-size:0.78rem;">#<?= htmlspecialchars($row['id']) ?></span></td>
              <td><strong style="color:#fff;"><?= htmlspecialchars($row['fname']) ?></strong></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><span class="cell-badge badge-city"><i class="bi bi-geo-alt-fill"></i><?= htmlspecialchars($row['city']) ?></span></td>
              <td><?= htmlspecialchars($row['phone']) ?></td>
              <td>
                <form method="POST" action="admin_op.php" style="display:inline;" onsubmit="return confirm('Delete customer <?= htmlspecialchars($row['fname']) ?>?');">
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <input type="hidden" name="fname" value="<?= htmlspecialchars($row['fname']) ?>">
                  <button type="submit" name="de-submit-c" class="btn-delete"><i class="bi bi-trash3"></i> Delete</button>
                </form>
              </td>
            </tr>
          <?php endwhile; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ===== GUIDES ===== -->
  <div id="guides" class="section">
    <div class="page-header">
      <div class="page-header-left">
        <span class="page-tag"><i class="bi bi-person-badge-fill"></i> Management</span>
        <h2 class="page-title">Guides</h2>
      </div>
    </div>

    <!-- Insert Form -->
    <div class="insert-card">
      <div class="insert-card-title"><i class="bi bi-plus-circle-fill"></i> Add New Guide</div>
      <form method="POST" action="admin_op.php">
        <div class="insert-grid">

          <!-- Row 1: Basic Info -->
          <div class="ins-field">
            <label>Guide ID</label>
            <input type="text" name="gid" class="ins-input" placeholder="e.g. 5" required>
          </div>
          <div class="ins-field">
            <label>Full Name</label>
            <input type="text" name="gname" class="ins-input" placeholder="Guide name" required>
          </div>
          <div class="ins-field">
            <label>Email</label>
            <input type="email" name="gemail" class="ins-input" placeholder="guide@email.com" required>
          </div>
          <div class="ins-field">
            <label>Phone</label>
            <input type="text" name="gphone" class="ins-input" placeholder="98XXXXXXXX" required>
          </div>

          <!-- Row 2: Location -->
          <div class="ins-field">
            <label>City</label>
            <input type="text" name="gcity" class="ins-input" placeholder="Guide's city" required>
          </div>
          <div class="ins-field">
            <label>Pickup City</label>
            <input type="text" name="gpickup_city" class="ins-input" placeholder="Pickup city">
          </div>
          <div class="ins-field">
            <label>Destination ID</label>
            <input type="number" name="destination_id" class="ins-input" placeholder="e.g. 3">
          </div>
          <div class="ins-field">
            <label>Price (NPR/day)</label>
            <input type="number" step="0.01" name="price" class="ins-input" placeholder="e.g. 2500.00">
          </div>

          <!-- Row 3: Professional Info -->
          <div class="ins-field">
            <label>Specialization</label>
            <input type="text" name="specialization" class="ins-input" placeholder="e.g. Trekking, Cultural">
          </div>
          <div class="ins-field">
            <label>Languages</label>
            <input type="text" name="languages" class="ins-input" placeholder="e.g. Nepali, English, Hindi">
          </div>
          <div class="ins-field">
            <label>Tourists Guided</label>
            <input type="number" name="tourists_guided" class="ins-input" placeholder="e.g. 120">
          </div>

          <!-- Bio full width -->
          <div class="ins-field" style="grid-column: 1 / -1;">
            <label>Bio</label>
            <textarea name="bio" class="ins-textarea" placeholder="Short guide biography..."></textarea>
          </div>

          <div class="ins-field" style="align-self:flex-end;">
            <button type="submit" name="in-submit-g" class="btn-add"><i class="bi bi-plus-lg"></i> Add Guide</button>
          </div>

        </div>
      </form>
    </div>

    <!-- Table -->
    <div class="table-card">
      <div class="table-toolbar">
        <div class="table-search">
          <i class="bi bi-search"></i>
          <input type="text" placeholder="Search guides..." oninput="filterTable(this,'tbl-guides')">
        </div>
        <span class="table-count"><?= $count_guides ?> records</span>
      </div>
      <div class="tbl-wrap">
        <table class="admin-table" id="tbl-guides">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>City</th>
              <th>Pickup City</th>
              <th>Dest. ID</th>
              <th>Price/Day</th>
              <th>Specialization</th>
              <th>Languages</th>
              <th>Tourists</th>
              <th>Bio</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($count_guides === 0): ?>
            <tr class="empty-row"><td colspan="12"><i class="bi bi-person-badge"></i>No guides found</td></tr>
          <?php else: while($row = mysqli_fetch_assoc($guides)): ?>
            <tr>
              <td><span style="color:rgba(255,255,255,0.3);font-size:0.78rem;">#<?= htmlspecialchars($row['gid']) ?></span></td>
              <td><strong style="color:#fff;"><?= htmlspecialchars($row['gname']) ?></strong></td>
              <td><?= htmlspecialchars($row['gemail']) ?></td>
              <td><?= htmlspecialchars($row['gphone']) ?></td>
              <td><span class="cell-badge badge-city"><i class="bi bi-geo-alt-fill"></i><?= htmlspecialchars($row['gcity']) ?></span></td>
              <td>
                <?php if (!empty($row['gpickup_city'])): ?>
                  <span class="cell-badge badge-pickup"><i class="bi bi-send-fill"></i><?= htmlspecialchars($row['gpickup_city']) ?></span>
                <?php else: ?>
                  <span class="cell-badge badge-none">Not set</span>
                <?php endif; ?>
              </td>
              <td>
                <?= !empty($row['destination_id'])
                  ? '<span class="cell-badge badge-pickup">#'.htmlspecialchars($row['destination_id']).'</span>'
                  : '<span class="cell-badge badge-none">—</span>' ?>
              </td>
              <td>
                <?= !empty($row['price'])
                  ? 'NPR '.number_format($row['price'],2)
                  : '<span class="cell-badge badge-none">—</span>' ?>
              </td>
              <td>
                <?= !empty($row['specialization'])
                  ? '<span class="cell-badge" style="background:rgba(167,139,250,0.15);color:#a78bfa;border-color:rgba(167,139,250,0.25);">'.htmlspecialchars($row['specialization']).'</span>'
                  : '<span class="cell-badge badge-none">—</span>' ?>
              </td>
              <td style="font-size:0.8rem;">
                <?= !empty($row['languages']) ? htmlspecialchars($row['languages']) : '<span class="cell-badge badge-none">—</span>' ?>
              </td>
              <td>
                <?= !empty($row['tourists_guided'])
                  ? '<span class="cell-badge" style="background:rgba(77,204,143,0.12);color:#4dcc8f;border-color:rgba(77,204,143,0.2);">'.htmlspecialchars($row['tourists_guided']).'</span>'
                  : '<span class="cell-badge badge-none">—</span>' ?>
              </td>
              <!-- Bio -->
<td title="<?= htmlspecialchars($row['bio'] ?? '') ?>" 
    style="max-width:160px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; cursor:pointer; position:relative;">
  <?= !empty($row['bio'])
    ? htmlspecialchars(mb_strimwidth($row['bio'], 0, 30, '…'))
    : '<span class="cell-badge badge-none">—</span>' ?>
</td>
              <td>
                <form method="POST" action="admin_op.php" style="display:inline;" onsubmit="return confirm('Delete guide <?= htmlspecialchars($row['gname']) ?>?');">
                  <input type="hidden" name="gid" value="<?= $row['gid'] ?>">
                  <input type="hidden" name="gname" value="<?= htmlspecialchars($row['gname']) ?>">
                  <button type="submit" name="de-submit-g" class="btn-delete"><i class="bi bi-trash3"></i> Delete</button>
                </form>
              </td>
            </tr>
          <?php endwhile; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ===== HOTELS ===== -->
  <div id="hotels" class="section">
    <div class="page-header">
      <div class="page-header-left">
        <span class="page-tag"><i class="bi bi-building-fill"></i> Management</span>
        <h2 class="page-title">Hotels</h2>
      </div>
    </div>

    <!-- Insert Form -->
    <div class="insert-card">
      <div class="insert-card-title"><i class="bi bi-plus-circle-fill"></i> Add New Hotel</div>
      <form method="POST" action="admin_op.php">
        <div class="insert-grid">

          <!-- Row 1: Basic Info -->
          <div class="ins-field">
            <label>Hotel ID</label>
            <input type="text" name="hid" class="ins-input" placeholder="e.g. 5" required>
          </div>
          <div class="ins-field">
            <label>Hotel Name</label>
            <input type="text" name="hname" class="ins-input" placeholder="Hotel name" required>
          </div>
          <div class="ins-field">
            <label>Phone</label>
            <input type="text" name="hphone" class="ins-input" placeholder="98XXXXXXXX" required>
          </div>
          <div class="ins-field">
            <label>Destination ID</label>
            <input type="number" name="destination_id" class="ins-input" placeholder="e.g. 3">
          </div>

          <!-- Row 2: Location & Rating -->
          <div class="ins-field">
            <label>City</label>
            <input type="text" name="hcity" class="ins-input" placeholder="Hotel's city" required>
          </div>
          <div class="ins-field">
            <label>Pickup City</label>
            <input type="text" name="hpickup_city" class="ins-input" placeholder="Pickup city">
          </div>
          <div class="ins-field">
            <label>Rating (1–5 ★)</label>
            <input type="number" name="rating" class="ins-input" placeholder="e.g. 4" min="1" max="5">
          </div>
          <div class="ins-field">
            <label>Price/Night (NPR)</label>
            <input type="number" step="0.01" name="price" class="ins-input" placeholder="e.g. 3500.00">
          </div>

          <!-- Row 3: Details -->
          <div class="ins-field">
            <label>Room Types</label>
            <input type="text" name="room_types" class="ins-input" placeholder="e.g. Single, Double, Suite">
          </div>
          <div class="ins-field" style="grid-column: span 3;">
            <label>Address</label>
            <input type="text" name="address" class="ins-input" placeholder="Full hotel address">
          </div>

          <!-- Facilities full width -->
          <div class="ins-field" style="grid-column: 1 / -1;">
            <label>Facilities</label>
            <input type="text" name="facilities" class="ins-input" placeholder="e.g. WiFi, Parking, Pool, Restaurant, Gym">
          </div>

          <!-- Description full width -->
          <div class="ins-field" style="grid-column: 1 / -1;">
            <label>Description</label>
            <textarea name="hdescription" class="ins-textarea" placeholder="Describe the hotel..."></textarea>
          </div>

          <div class="ins-field" style="align-self:flex-end;">
            <button type="submit" name="ins-submit-h" class="btn-add"><i class="bi bi-plus-lg"></i> Add Hotel</button>
          </div>

        </div>
      </form>
    </div>

    <!-- Table -->
    <div class="table-card">
      <div class="table-toolbar">
        <div class="table-search">
          <i class="bi bi-search"></i>
          <input type="text" placeholder="Search hotels..." oninput="filterTable(this,'tbl-hotels')">
        </div>
        <span class="table-count"><?= $count_hotels ?> records</span>
      </div>
      <div class="tbl-wrap">
        <table class="admin-table" id="tbl-hotels">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Phone</th>
              <th>City</th>
              <th>Pickup City</th>
              <th>Dest. ID</th>
              <th>Rating</th>
              <th>Price/Night</th>
              <th>Room Types</th>
              <th>Facilities</th>
              <th>Address</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($count_hotels === 0): ?>
            <tr class="empty-row"><td colspan="12"><i class="bi bi-building"></i>No hotels found</td></tr>
          <?php else: while($row = mysqli_fetch_assoc($hotels)): ?>
            <tr>
              <td><span style="color:rgba(255,255,255,0.3);font-size:0.78rem;">#<?= htmlspecialchars($row['hid']) ?></span></td>
              <td><strong style="color:#fff;"><?= htmlspecialchars($row['hname']) ?></strong></td>
              <td><?= htmlspecialchars($row['hphone']) ?></td>
              <td><span class="cell-badge badge-city"><i class="bi bi-geo-alt-fill"></i><?= htmlspecialchars($row['hcity']) ?></span></td>
              <td>
                <?php if (!empty($row['hpickup_city'])): ?>
                  <span class="cell-badge badge-pickup"><i class="bi bi-send-fill"></i><?= htmlspecialchars($row['hpickup_city']) ?></span>
                <?php else: ?>
                  <span class="cell-badge badge-none">Not set</span>
                <?php endif; ?>
              </td>
              <td>
                <?= !empty($row['destination_id'])
                  ? '<span class="cell-badge badge-pickup">#'.htmlspecialchars($row['destination_id']).'</span>'
                  : '<span class="cell-badge badge-none">—</span>' ?>
              </td>
              <td>
                <?php if (!empty($row['rating'])): ?>
                  <span style="color:#fbbf24;font-size:0.85rem;letter-spacing:1px;">
                    <?= str_repeat('★', (int)$row['rating']) ?><?= str_repeat('☆', 5 - (int)$row['rating']) ?>
                  </span>
                <?php else: ?>
                  <span class="cell-badge badge-none">—</span>
                <?php endif; ?>
              </td>
              <td>
                <?= !empty($row['price'])
                  ? 'NPR '.number_format($row['price'],2)
                  : '<span class="cell-badge badge-none">—</span>' ?>
              </td>
              <td style="font-size:0.8rem;">
                <?= !empty($row['room_types']) ? htmlspecialchars($row['room_types']) : '<span class="cell-badge badge-none">—</span>' ?>
              </td>
              <td style="max-width:150px;font-size:0.8rem;white-space:normal;">
                <?= !empty($row['facilities']) ? htmlspecialchars($row['facilities']) : '<span class="cell-badge badge-none">—</span>' ?>
              </td>
              <td style="max-width:140px;font-size:0.8rem;white-space:normal;">
                <?= !empty($row['address']) ? htmlspecialchars($row['address']) : '<span class="cell-badge badge-none">—</span>' ?>
              </td>
              <td>
                <form method="POST" action="admin_op.php" style="display:inline;" onsubmit="return confirm('Delete hotel <?= htmlspecialchars($row['hname']) ?>?');">
                  <input type="hidden" name="hid" value="<?= $row['hid'] ?>">
                  <input type="hidden" name="hname" value="<?= htmlspecialchars($row['hname']) ?>">
                  <button type="submit" name="de-submit-h" class="btn-delete"><i class="bi bi-trash3"></i> Delete</button>
                </form>
              </td>
            </tr>
          <?php endwhile; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ===== PLACES ===== -->
  <div id="places" class="section">
    <div class="page-header">
      <div class="page-header-left">
        <span class="page-tag"><i class="bi bi-map-fill"></i> Management</span>
        <h2 class="page-title">Places</h2>
      </div>
    </div>

    <div class="insert-card">
      <div class="insert-card-title"><i class="bi bi-plus-circle-fill"></i> Add New Place</div>
      <form method="POST" action="admin_op.php">
        <div class="insert-grid">
          <div class="ins-field">
            <label>Place ID</label>
            <input type="text" name="pid" class="ins-input" placeholder="e.g. 10" required>
          </div>
          <div class="ins-field">
            <label>Place Name</label>
            <input type="text" name="pname" class="ins-input" placeholder="Place name" required>
          </div>
          <div class="ins-field">
            <label>City</label>
            <input type="text" name="pcity" class="ins-input" placeholder="City" required>
          </div>
          <div class="ins-field" style="align-self:flex-end;">
            <button type="submit" name="ins-submit-p" class="btn-add"><i class="bi bi-plus-lg"></i> Add Place</button>
          </div>
        </div>
      </form>
    </div>

    <div class="table-card">
      <div class="table-toolbar">
        <div class="table-search">
          <i class="bi bi-search"></i>
          <input type="text" placeholder="Search places..." oninput="filterTable(this,'tbl-places')">
        </div>
        <span class="table-count"><?= $count_places ?> records</span>
      </div>
      <div class="tbl-wrap">
        <table class="admin-table" id="tbl-places">
          <thead>
            <tr><th>ID</th><th>Name</th><th>City</th><th>Action</th></tr>
          </thead>
          <tbody>
          <?php if ($count_places === 0): ?>
            <tr class="empty-row"><td colspan="4"><i class="bi bi-map"></i>No places found</td></tr>
          <?php else: while($row = mysqli_fetch_assoc($places)): ?>
            <tr>
              <td><span style="color:rgba(255,255,255,0.3);font-size:0.78rem;">#<?= htmlspecialchars($row['pid']) ?></span></td>
              <td><strong style="color:#fff;"><?= htmlspecialchars($row['pname']) ?></strong></td>
              <td><span class="cell-badge badge-city"><i class="bi bi-geo-alt-fill"></i><?= htmlspecialchars($row['pcity']) ?></span></td>
              <td>
                <form method="POST" action="admin_op.php" style="display:inline;" onsubmit="return confirm('Delete place <?= htmlspecialchars($row['pname']) ?>?');">
                  <input type="hidden" name="pid" value="<?= $row['pid'] ?>">
                  <input type="hidden" name="pname" value="<?= htmlspecialchars($row['pname']) ?>">
                  <button type="submit" name="de-submit-p" class="btn-delete"><i class="bi bi-trash3"></i> Delete</button>
                </form>
              </td>
            </tr>
          <?php endwhile; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ===== ADD PLACE INFO ===== -->
  <div id="addplace" class="section">
    <div class="page-header">
      <div class="page-header-left">
        <span class="page-tag"><i class="bi bi-plus-circle-fill"></i> Content</span>
        <h2 class="page-title">Add Place Details</h2>
      </div>
    </div>
    <div class="insert-card" style="max-width:680px;">
      <div class="insert-card-title"><i class="bi bi-pencil-fill"></i> Place Information</div>
      <form method="POST" action="admin_op.php">
        <div style="display:flex;flex-direction:column;gap:12px;">

          <div class="ins-field">
            <label>Place Name</label>
            <input type="text" name="pname" class="ins-input" placeholder="Place name" required>
          </div>

          <div class="ins-field">
            <label>Description</label>
            <textarea name="pdescription" class="ins-textarea" placeholder="Describe this place..." required></textarea>
          </div>

          <div class="ins-field">
            <label>Main Image URL</label>
            <input type="text" name="pi_main" class="ins-input" placeholder="images/destination/main.jpg" required>
          </div>

          <!-- Image 1 -->
          <div style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.08);border-radius:10px;padding:14px;">
            <div style="font-size:0.78rem;color:rgba(255,255,255,0.4);text-transform:uppercase;letter-spacing:0.1em;margin-bottom:10px;">
              <i class="bi bi-image" style="color:var(--accent);"></i> Photo 1
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
              <div class="ins-field">
                <label>Image 1 URL</label>
                <input type="text" name="pi1" class="ins-input" placeholder="images/destination/img1.jpg" required>
              </div>
              <div class="ins-field">
                <label>Image 1 Place Name</label>
                <input type="text" name="pi1_name" class="ins-input" placeholder="e.g. Kathmandu Durbar Square">
              </div>
            </div>
          </div>

          <!-- Image 2 -->
          <div style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.08);border-radius:10px;padding:14px;">
            <div style="font-size:0.78rem;color:rgba(255,255,255,0.4);text-transform:uppercase;letter-spacing:0.1em;margin-bottom:10px;">
              <i class="bi bi-image" style="color:var(--accent);"></i> Photo 2
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
              <div class="ins-field">
                <label>Image 2 URL</label>
                <input type="text" name="pi2" class="ins-input" placeholder="images/destination/img2.jpg" required>
              </div>
              <div class="ins-field">
                <label>Image 2 Place Name</label>
                <input type="text" name="pi2_name" class="ins-input" placeholder="e.g. Boudhanath Stupa">
              </div>
            </div>
          </div>

          <!-- Image 3 -->
          <div style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.08);border-radius:10px;padding:14px;">
            <div style="font-size:0.78rem;color:rgba(255,255,255,0.4);text-transform:uppercase;letter-spacing:0.1em;margin-bottom:10px;">
              <i class="bi bi-image" style="color:var(--accent);"></i> Photo 3
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
              <div class="ins-field">
                <label>Image 3 URL</label>
                <input type="text" name="pi3" class="ins-input" placeholder="images/destination/img3.jpg" required>
              </div>
              <div class="ins-field">
                <label>Image 3 Place Name</label>
                <input type="text" name="pi3_name" class="ins-input" placeholder="e.g. Kalinchok">
              </div>
            </div>
          </div>

          <div>
            <button type="submit" name="add_pd" class="btn-add" style="width:100%;justify-content:center;padding:12px;">
              <i class="bi bi-cloud-upload-fill"></i> Save Place Details
            </button>
          </div>

        </div>
      </form>
    </div>
  </div>

  <!-- ===== FEEDBACK ===== -->
  <div id="feedback" class="section">
    <div class="page-header">
      <div class="page-header-left">
        <span class="page-tag"><i class="bi bi-chat-dots-fill"></i> Reports</span>
        <h2 class="page-title">Feedback</h2>
      </div>
    </div>
    <div class="table-card">
      <div class="table-toolbar">
        <div class="table-search">
          <i class="bi bi-search"></i>
          <input type="text" placeholder="Search feedback..." oninput="filterTable(this,'tbl-feedback')">
        </div>
        <span class="table-count"><?= $count_feedback ?> records</span>
      </div>
      <div class="tbl-wrap">
        <table class="admin-table" id="tbl-feedback">
          <thead>
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Message</th></tr>
          </thead>
          <tbody>
          <?php if ($count_feedback === 0): ?>
            <tr class="empty-row"><td colspan="4"><i class="bi bi-chat"></i>No feedback yet</td></tr>
          <?php else: while($row = mysqli_fetch_assoc($feedback)): ?>
            <tr>
              <td><span style="color:rgba(255,255,255,0.3);font-size:0.78rem;">#<?= htmlspecialchars($row['id']) ?></span></td>
              <td><strong style="color:#fff;"><?= htmlspecialchars($row['name']) ?></strong></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td style="max-width:320px;line-height:1.5;"><?= htmlspecialchars($row['feedbk']) ?></td>
            </tr>
          <?php endwhile; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ===== USER REQUESTS ===== -->
  <div id="user_requests" class="section">
    <div class="page-header">
      <div class="page-header-left">
        <span class="page-tag"><i class="bi bi-send-fill"></i> Reports</span>
        <h2 class="page-title">User Requests</h2>
      </div>
    </div>
    <div class="table-card">
      <div class="table-toolbar">
        <div class="table-search">
          <i class="bi bi-search"></i>
          <input type="text" placeholder="Search requests..." oninput="filterTable(this,'tbl-requests')">
        </div>
        <span class="table-count"><?= $count_requests ?> records</span>
      </div>
      <div class="tbl-wrap">
        <table class="admin-table" id="tbl-requests">
          <thead>
            <tr>
              <th>ID</th><th>Name</th><th>Email</th>
              <th>Phone</th><th>Destination</th><th>Message</th><th>Date</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($count_requests === 0): ?>
            <tr class="empty-row"><td colspan="8"><i class="bi bi-send"></i>No requests yet</td></tr>
          <?php else: while($row = mysqli_fetch_assoc($user_requests)): ?>
            <tr>
              <td><span style="color:rgba(255,255,255,0.3);font-size:0.78rem;">#<?= htmlspecialchars($row['id']) ?></span></td>
              <td><strong style="color:#fff;"><?= htmlspecialchars($row['customer_name']) ?></strong></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= htmlspecialchars($row['phone']) ?></td>
              <td><span class="cell-badge badge-city"><i class="bi bi-geo-alt-fill"></i><?= htmlspecialchars($row['destination']) ?></span></td>
              <td style="max-width:200px;font-size:0.85rem;"><?= htmlspecialchars($row['message']) ?></td>
              <td style="font-size:0.78rem;color:rgba(255,255,255,0.4);white-space:nowrap;"><?= htmlspecialchars($row['created_at']) ?></td>
              <td>
                <form method="POST" action="admin_op.php" style="display:inline;" onsubmit="return confirm('Delete this request?');">
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <button type="submit" name="de-submit-ur" class="btn-delete"><i class="bi bi-trash3"></i> Delete</button>
                </form>
              </td>
            </tr>
          <?php endwhile; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</main>

<!-- Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
/* ===== SECTION SWITCHING ===== */
function switchSection(target) {
  document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('.sidebar-link').forEach(l => l.classList.remove('active'));
  const sec  = document.getElementById(target);
  if (sec) sec.classList.add('active');
  const link = document.querySelector(`.sidebar-link[data-target="${target}"]`);
  if (link) link.classList.add('active');
  document.getElementById('sidebar').classList.remove('mobile-open');
  document.getElementById('sidebarOverlay').classList.remove('show');
}

document.querySelectorAll('.sidebar-link[data-target]').forEach(btn => {
  btn.addEventListener('click', () => switchSection(btn.dataset.target));
});

/* ===== SIDEBAR TOGGLE ===== */
let sidebarOpen = true;

document.getElementById('sidebarToggle').addEventListener('click', () => {
  const isMobile = window.innerWidth <= 900;
  const sidebar   = document.getElementById('sidebar');
  const workspace = document.getElementById('workspace');
  const navbar    = document.getElementById('navbar');
  const overlay   = document.getElementById('sidebarOverlay');

  if (isMobile) {
    sidebar.classList.toggle('mobile-open');
    overlay.classList.toggle('show');
  } else {
    sidebarOpen = !sidebarOpen;
    if (sidebarOpen) {
      sidebar.classList.remove('collapsed');
      workspace.classList.remove('expanded');
      navbar.classList.remove('sidebar-collapsed');
    } else {
      sidebar.classList.add('collapsed');
      workspace.classList.add('expanded');
      navbar.classList.add('sidebar-collapsed');
    }
  }
});

document.getElementById('sidebarOverlay').addEventListener('click', () => {
  document.getElementById('sidebar').classList.remove('mobile-open');
  document.getElementById('sidebarOverlay').classList.remove('show');
});

/* ===== TABLE SEARCH FILTER ===== */
function filterTable(input, tableId) {
  const filter = input.value.toLowerCase();
  const rows   = document.querySelectorAll(`#${tableId} tbody tr:not(.empty-row)`);
  rows.forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
  });
}

/* ===== TOAST ===== */
function showToast(msg, type = 'success') {
  const wrap = document.getElementById('toastWrap');
  const el   = document.createElement('div');
  el.className = `toast-msg ${type}`;
  el.innerHTML = `<i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-circle-fill'}"></i> ${msg}`;
  wrap.appendChild(el);
  setTimeout(() => el.remove(), 4000);
}

/* Restore active section from URL hash */
const hash = location.hash.replace('#', '');
if (hash) switchSection(hash);

document.querySelectorAll('.sidebar-link[data-target]').forEach(btn => {
  btn.addEventListener('click', () => {
    history.replaceState(null, '', '#' + btn.dataset.target);
  });
});
</script>
</body>
</html>