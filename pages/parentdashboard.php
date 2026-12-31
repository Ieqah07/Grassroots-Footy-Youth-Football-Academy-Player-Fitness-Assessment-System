<?php

session_start();

// Check whether the user is logged in
if (!isset($_SESSION["user_id"])) {
  header("Location: login.html");
  exit();
}

// Only allow Parent accounts
if ($_SESSION["role"] !== "PARENT") {
  header("Location: login.html");
  exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Grassroots Footy - Parent Portal</title>
  <!-- Guna fail CSS yang sama dengan semua skrin lain -->
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <!-- ================= HEADER PARENT PORTAL ================= -->
  <header class="main-header">
    <div class="header-top-actions">
      <a href="../includes/logout.php" class="logout-btn">&rarr; Log Out</a>
      <button type="button" class="dark-mode-btn" id="darkModeToggle">Dark Mode</button>
    </div>
    

    <!-- Lencana sekolah kat tengah atas tajuk -->
    <img src="../images/sk-teruntum-crest.png" alt="SK Teruntum Crest" class="school-crest">
    
    <h1>Grassroots Footy</h1>
    <p class="header-subtitle">SK Teruntum Football Portal &bull; Parent Portal</p>

    <!-- Pil identiti anak (gantikan tab menu Coach) -->
    <div class="parent-player-pills">
      <!-- 1. Pil biasa (Jika parent ada 1 orang anak sahaja) -->
      <div class="player-info-pill" id="singleChildPill">
        Player: Alfarizqi Rafif bin Ahmad Refendi
      </div>

     <!-- 2. Pil Dropdown (Jika parent ada lebih daripada 1 orang anak) -->
      <div class="player-info-pill player-pill-dropdown-wrap" id="multiChildPillWrap" style="display: none;">
        <label for="parentChildSelect" class="pill-prefix-label">Player:</label>
        <select id="parentChildSelect" class="player-pill-select">
          <!-- Pilihan anak akan diisi secara automatik oleh script.js -->
        </select>
      </div>

      <!--pil squad dan position-->
      <div class="player-info-pill" id="parentSquadPill">
        U12 Squad &bull; Defensive Midfielder
      </div>
    </div>

    <!-- Tarikh & tahun dikemas kini secara automatik oleh JS -->
    <p class="session-info" id="parentHeaderMeta">
      Parent: Pn. Siti Sarah &bull; Academic Session 2026
    </p>
  </header>

  <!-- ================= KANDUNGAN UTAMA ================= -->
  <main class="container">
    <!-- BANNER SELAMAT DATANG DENGAN GAMBAR (TAK ZOOM & TAK PECAH) -->
    <section class="parent-welcome-banner">
      <div class="welcome-banner-img"></div>
      <div class="welcome-banner-text">
        <h2>WELCOME, PARENT!</h2>
        <p>Track your child's attendance, fitness progression, and upcoming MSSD training schedule.</p>
      </div>
    </section>

    <!-- KAD 1: RINGKASAN KEHADIRAN & KELAYAKAN MSSD -->
    <section class="card">
      <h3 class="card-title">Child Attendance &amp; MSSD Eligibility Summary</h3>

      <div class="summary-grid-dots">
        <div class="stat-box stat-green">
          <h4>Season Attendance</h4>
          <div class="stat-number" id="childAttendance">94%</div>
          <small id="attendanceBreakdown">15 Present &bull; 1 Late &bull; 0 Absent</small>
        </div>

        <div class="center-dot"></div>

        <div class="stat-box stat-blue">
          <h4>30m Sprint Best</h4>
          <div class="stat-number" id="childSprint">4.82 s</div>
          <small>High Fitness Tier</small>
        </div>

        <div class="stat-box stat-yellow">
          <h4>Field Stamina</h4>
          <div class="stat-number" id="childStamina">6 Laps</div>
          <small>400m Grass Circuit</small>
        </div>

        <div class="center-dot"></div>

        <div class="stat-box stat-green">
          <h4>MSSD Selection</h4>
          <div class="stat-number" id="childMssdStatus">Eligible</div>
          <small>Meets &ge; 75% Attendance</small>
        </div>
      </div>
    </section>

    <!-- KAD 2: JADUAL LATIHAN & KOMEN JURULATIH (2 LAJUR) -->
    <div class="two-col-grid">
      <!-- Kiri: Jadual Latihan Mingguan -->
      <section class="card">
        <h3 class="card-title">Upcoming Practice Schedule</h3>

        <div class="schedule-box active-day">
          <h4>Wednesday (All Squads &bull; 5:00 PM)</h4>
          <p>30m Sprint &amp; Agility Cone Drills</p>
        </div>

        <div class="schedule-arrow">&darr;</div>

        <div class="schedule-box">
          <h4>Friday (All Squads &bull; 5:00 PM)</h4>
          <p>Stamina Laps &amp; Ball Control Drills</p>
        </div>
      </section>

      <!-- Kanan: Komen & Peringatan Jurulatih -->
      <section class="card">
        <h3 class="card-title">Coach Remarks &amp; Advisories</h3>

        <div class="remark-box">
          <h4>Head Coach Remark</h4>
          <p id="coachRemarkText">
            Alfarizqi demonstrates consistent effort and good stamina during pitch drills.
          </p>
        </div>

        <div class="remark-box">
          <h4>Coach Advisory</h4>
          <p>
            Please ensure your child brings personal drinking water and shin guards.
          </p>
        </div>
      </section>
    </div>

    <!-- KAD 3: GRAF PERKEMBANGAN KECERGASAN (PAST 3 ASSESSMENTS) -->
    <section class="card">
      <div class="card-header-flex">
        <div>
          <h3 class="card-title" style="margin-bottom: 0;">Fitness Progression (Past 3 Assessments)</h3>
          <p class="card-subtitle">Physical benchmark improvements tracked across official academy assessments.</p>
        </div>
        <button type="button" class="btn btn-primary" id="downloadPdfBtn">
          Download Child Progress Report (PDF)
        </button>
      </div>

      <!-- 3 Graf SVG dilukis secara automatik oleh parentdashboard.js -->
      <div class="chart-stack" id="progressionChartsContainer"></div>
    </section>
  </main>

  <!-- ================= FOOTER ================= -->
  <footer class="main-footer">
    &copy; 2026 SK Teruntum Sports Co-curricular Unit. Grassroots Footy.
  </footer>

  <!-- Panggil fail JS khas untuk Parent Portal -->
  <script src="../js/script.js"></script>
</body>
</html>