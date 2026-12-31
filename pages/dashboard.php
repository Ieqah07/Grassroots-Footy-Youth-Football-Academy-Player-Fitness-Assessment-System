<?php

session_start();

// Check whether the user is logged in
if (!isset($_SESSION["user_id"])) {
  header("Location: login.html");
  exit();
}

// Only allow Coach accounts
if ($_SESSION["role"] !== "COACH") {
  header("location: login.html");
  exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Grassroots Footy - Coach Dashboard</title>
  <!-- Panggil fail CSS utama yang dikongsi oleh semua halaman -->
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <!-- ================= HEADER & MENU UTAMA ================= -->
  <header class="main-header">
    <div class="header-top-actions">
      <a href="../includes/logout.php" class="logout-btn">&rarr; Log Out</a>
      <button type="button" class="dark-mode-btn" id="darkModeToggle">Dark Mode</button>
    </div>

    <img src="../images/sk-teruntum-crest.png" alt="SK Teruntum Crest" class="school-crest">

    <h1>Grassroots Footy</h1>
    <p class="header-subtitle">SK Teruntum Football Portal &bull; Coach Portal</p>

    <!-- Tab aktif diletakkan pada Dashboard -->
    <nav class="nav-tabs">
      <a href="dashboard.php" class="nav-tab active">Dashboard</a>
      <a href="players.php" class="nav-tab">Players</a>
      <a href="attendance.php" class="nav-tab">Attendance</a>
      <a href="fitness.php" class="nav-tab">Fitness</a>
      <a href="mssd-export.php" class="nav-tab">MSSD Export</a>
    </nav>

    <p class="session-info" id="liveSessionDate">Academic Session 2026 &bull; Loading date...</p>
  </header>

  <!-- ================= KANDUNGAN UTAMA ================= -->
  <main class="container">

    <!-- BANNER SELAMAT DATANG COACH (Guna struktur sama seperti Parent Banner) -->
    <section class="parent-welcome-banner">
      <div class="welcome-banner-img coach-banner-img"></div>
      <div class="welcome-banner-text">
        <h2>WELCOME, COACH!</h2>
        <p>Monitor squad readiness, daily training drills, and upcoming MSSD preparation.</p>
      </div>
    </section>

    <!-- =========================================================
         KAD 1: ACADEMY OVERVIEW (4 KOTAK STATISTIK UTAMA)
         ========================================================= -->
    <section class="card">
      <h3 class="card-title">Academy Overview</h3>

      <div class="summary-grid-dots">
        <!-- Kotak 1: Jumlah Pemain Berdaftar -->
        <div class="stat-box stat-green">
          <h4>Registered Player</h4>
          <div class="stat-number" id="dashTotalPlayers">30</div>
          <small id="dashSquadSplit">U10: 16 Players &bull; U12: 14 Players</small>
        </div>

        <div class="center-dot"></div>

        <!-- Kotak 2: Purata Kadar Kehadiran Skuad -->
        <div class="stat-box stat-blue">
          <h4>Squad Attendance Rate</h4>
          <div class="stat-number" id="dashAvgAttendance">88.5%</div>
          <small>+2.4% vs last month</small>
        </div>

        <!-- Kotak 3: Pemain Layak MSSD (>= 75%) -->
        <div class="stat-box stat-yellow">
          <h4>MSSD Eligible (&ge;75%)</h4>
          <div class="stat-number" id="dashMssdEligible">26/30</div>
          <small id="dashMssdPercent">86.6% meet qualification threshold</small>
        </div>

        <div class="center-dot"></div>

        <!-- Kotak 4: Pemain Cedera / Pemulihan -->
        <div class="stat-box stat-red">
          <h4>Medical / Rehab</h4>
          <div class="stat-number" id="dashInjuredCount">2</div>
          <small>Active injury cases under monitoring</small>
        </div>
      </div>
    </section>

    <!-- =========================================================
         KAD 2: TRAINING FOCUS SCHEDULE & QUICK ACTIONS (2 LAJUR)
         ========================================================= -->
    <div class="two-col-grid">
      <!-- Kiri: Jadual Fokus Latihan Mingguan (Sorotan aktif dikawal JS) -->
      <section class="card">
        <h3 class="card-title">Training Focus Schedule</h3>

        <div class="schedule-box active-day" id="wedScheduleBox">
          <h4>Wednesday (All Squads &bull; 5:00 PM)</h4>
          <p>30m Sprint &amp; Agility Cone Drills</p>
        </div>

        <div class="schedule-arrow">&darr;</div>

        <div class="schedule-box" id="friScheduleBox">
          <h4>Friday (All Squads &bull; 5:00 PM)</h4>
          <p>Stamina Laps &amp; Ball Control Drills</p>
        </div>
      </section>

      <!-- Kanan: Butang Tindakan Pantas (Quick Actions) -->
      <section class="card">
        <h3 class="card-title">Quick Actions</h3>

        <div class="quick-actions-stack">
          <a href="attendance.php" class="quick-action-btn quick-btn-green">+ Mark Today's Attendance</a>
          <a href="players.php" class="quick-action-btn quick-btn-green">+ Register New Player</a>
          <a href="fitness.php" class="quick-action-btn quick-btn-grey">Record Fitness Test</a>
          <a href="mssd-export.php" class="quick-action-btn quick-btn-grey">View MSSD Squad Roster</a>
        </div>
      </section>
    </div>

    <!-- =========================================================
         KAD 3: SQUAD READINESS OVERVIEW (3 BARIS STATUS)
         ========================================================= -->
    <section class="card">
      <h3 class="card-title">Squad Readiness Overview</h3>
      <p class="card-subtitle">Real-time player availability for upcoming district selection.</p>

      <div class="readiness-list">
        <!-- Baris 1: Hijau (Layak MSSD & Aktif) -->
        <div class="readiness-row row-green">
          <div class="readiness-label">
            <span class="status-dot dot-green"></span>
            <strong>Ready for MSSD Selection</strong>
          </div>
          <div class="readiness-count">
            <span class="status-dot dot-green"></span>
            <strong id="readyPlayerCount">26 Players</strong>
          </div>
          <div class="readiness-note">
            <span class="status-dot dot-green"></span>
            <span>Attendance &ge; 75% &amp; Active</span>
          </div>
        </div>

        <!-- Baris 2: Kuning (Perlu Perhatian - Kehadiran Rendah) -->
        <div class="readiness-row row-yellow">
          <div class="readiness-label">
            <span class="status-dot dot-yellow"></span>
            <strong>Needs Attention (Low Attendance)</strong>
          </div>
          <div class="readiness-count">
            <span class="status-dot dot-yellow"></span>
            <strong id="attentionPlayerCount">2 Players</strong>
          </div>
          <div class="readiness-note">
            <span class="status-dot dot-yellow"></span>
            <span>Attendance &lt; 75%</span>
          </div>
        </div>

        <!-- Baris 3: Merah (Cedera / Pemulihan) -->
        <div class="readiness-row row-red">
          <div class="readiness-label">
            <span class="status-dot dot-red"></span>
            <strong>Injured / Recovery</strong>
          </div>
          <div class="readiness-count">
            <span class="status-dot dot-red"></span>
            <strong id="injuredPlayerCount">2 Players</strong>
          </div>
          <div class="readiness-note">
            <span class="status-dot dot-red"></span>
            <span>Excluded from active drills</span>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
         KAD 4: UPCOMING PRACTICE SESSIONS (JADUAL SESI LATIHAN)
         ========================================================= -->
    <section class="card">
      <h3 class="card-title">Upcoming Practice Sessions</h3>
      <p class="card-subtitle">Scheduled training sessions for the next 14 days.</p>

      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>DATE</th>
              <th>DAY &amp; TIME</th>
              <th>SQUAD</th>
              <th>DRILL FOCUS</th>
              <th>STATUS</th>
              <th>ACTION</th>
            </tr>
          </thead>
          <tbody id="upcomingSessionsBody">
            <tr>
              <td>31 Oct 2026</td>
              <td>Fri, 5:00 PM</td>
              <td>U10 &amp; U12</td>
              <td>Stamina &amp; Ball Control</td>
              <td><span class="session-status status-scheduled">Scheduled</span></td>
              <td><a href="attendance.php" class="table-action-link">View Details</a></td>
            </tr>
            <tr>
              <td>29 Oct 2026</td>
              <td>Wed, 5:00 PM</td>
              <td>U10 &amp; U12</td>
              <td>Sprint &amp; Cone Agility</td>
              <td><span class="session-status status-pending">Pending</span></td>
              <td><a href="attendance.php" class="table-action-link">Mark Attendance</a></td>
            </tr>
            <tr>
              <td>25 Oct 2026</td>
              <td>Sun, 8:30 AM</td>
              <td>U12</td>
              <td>Friendly Match Prep</td>
              <td><span class="session-status status-completed">Completed</span></td>
              <td><a href="attendance.php" class="table-action-link">View Report</a></td>
            </tr>
            <tr>
              <td>22 Sep 2026</td>
              <td>Wed, 5:00 PM</td>
              <td>U10 &amp; U12</td>
              <td>Sprint &amp; Cone Agility</td>
              <td><span class="session-status status-completed">Completed</span></td>
              <td><a href="attendance.php" class="table-action-link">View Report</a></td>
            </tr>
            <tr>
              <td>18 Sep 2026</td>
              <td>Fri, 5:00 PM</td>
              <td>U10 &amp; U12</td>
              <td>Stamina &amp; Ball Control</td>
              <td><span class="session-status status-completed">Completed</span></td>
              <td><a href="attendance.php" class="table-action-link">View Report</a></td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

  </main>

  <!-- ================= FOOTER PORTAL ================= -->
  <footer class="main-footer">
    &copy; 2026 SK Teruntum Sports Co-curricular Unit. Grassroots Footy.
  </footer>

  <!-- Fail JavaScript khas untuk logik tarikh & sorotan jadual Dashboard -->
  <script src="../js/script.js"></script>
</body>
</html>
