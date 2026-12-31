<?php

session_start();

// Check whether the user is logged in
if (!isset($_SESSION["user_id"])) {
  header("Location: login.html");
  exit();
}

// Only allow Coach accounts
if ($_SESSION["role"] !== "COACH") {
  header("Location: login.html");
  exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Tajuk halaman pada tab pelayar web -->
  <title>Grassroots Footy - Training Attendance Management</title>
  <!-- Panggil fail CSS utama yang dikongsi oleh semua halaman portal -->
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <!-- ================= HEADER & MENU UTAMA ================= -->
  <header class="main-header">
    <!-- Butang log keluar di penjuru kanan atas -->
    <div class="header-top-actions">
      <a href="../includes/logout.php" class="logout-btn">&rarr; Log Out</a>
      <button type="button" class="dark-mode-btn" id="darkModeToggle">Dark Mode</button>
    </div>
    
    
    <!-- Lencana sekolah SK Teruntum di tengah atas tajuk -->
    <img src="../images/sk-teruntum-crest.png" alt="SK Teruntum Crest" class="school-crest">
    
    <!-- Tajuk utama portal dan subjudul peranan -->
    <h1>Grassroots Footy</h1>
    <p class="header-subtitle">SK Teruntum Football Portal &bull; Coach Portal</p>

    <!-- Bar navigasi menu: kelas 'active' diletakkan pada tab Attendance -->
    <nav class="nav-tabs">
      <a href="dashboard.php" class="nav-tab">Dashboard</a>
      <a href="players.php" class="nav-tab">Players</a>
      <a href="attendance.php" class="nav-tab active">Attendance</a>
      <a href="fitness.php" class="nav-tab">Fitness</a>
      <a href="mssd-export.php" class="nav-tab">MSSD Export</a>
    </nav>

    <!-- Paparan sesi akademik dan tarikh semasa -->
    <p class="session-info" id="liveSessionDate">Academic Session 2026 &bull; Loading date...</p>
  </header>

  <!-- ================= KANDUNGAN UTAMA ================= -->
  <main class="container">
    <!-- BANNER PLAYER REGISTRY (Guna struktur sama seperti Dashboard Banner) -->
    <section class="parent-welcome-banner">
      <div class="welcome-banner-img attendance-banner-img"></div>
      <div class="welcome-banner-text">
        <h2>Training Attendance Management &amp; Squad Roster</h2>
        <p>Record daily squad attendance, monitor session remarks, and track MSSD qualification rates.</p>
      </div>
    </section>

    <!-- =========================================================
         KAD 1: ATTENDANCE OVERVIEW (4 KOTAK STAT DENGAN TITIK TENGAH)
         ========================================================= -->
    <section class="card">
      <h3 class="card-title">Attendance Overview</h3>

      <!-- Susunan grid 2x2 dengan titik hiasan hijau di tengah (guna gaya summary-grid-dots) -->
      <div class="summary-grid-dots">
        <!-- Kotak 1 (Biru): Jumlah keseluruhan pemain dalam sesi -->
        <div class="stat-box stat-blue">
          <h4>Total Players</h4>
          <div class="stat-number" id="totalSessionPlayers">30</div>
          <small>U10: 16 Players &bull; U12: 14 Players</small>
        </div>

        <!-- Titik pemisah hiasan di tengah baris atas -->
        <div class="center-dot"></div>

        <!-- Kotak 2 (Hijau): Bilangan pemain hadir penuh (100%) -->
        <div class="stat-box stat-green">
          <h4>Present (100%)</h4>
          <div class="stat-number" id="presentCount">26</div>
          <small id="presentPercentNote">86.7% Checked in on pitch</small>
        </div>

        <!-- Kotak 3 (Kuning): Bilangan pemain lewat (50%) -->
        <div class="stat-box stat-yellow">
          <h4>Late (50%)</h4>
          <div class="stat-number" id="lateCount">2</div>
          <small id="latePercentNote">6.7% Late arrival today</small>
        </div>

        <!-- Titik pemisah hiasan di tengah baris bawah -->
        <div class="center-dot"></div>

        <!-- Kotak 4 (Merah): Bilangan pemain tidak hadir (0%) -->
        <div class="stat-box stat-red">
          <h4>Absent (0%)</h4>
          <div class="stat-number" id="absentCount">2</div>
          <small id="absentPercentNote">6.7% Excused / MC updated</small>
        </div>
      </div>
    </section>

    <!-- =========================================================
         KAD 2: TRAINING SESSION DETAILS & PLAYER ATTENDANCE LOG
         ========================================================= -->
    <section class="card">
      <h3 class="card-title">Training Session Details &amp; Player Attendance Log</h3>

      <!-- Bar penapis 4 lajur: Tarikh Latihan, Tahun Kemasukan, Kategori Skuad & Carian -->
      <div class="filter-bar">
        <!-- Input tarikh sesi latihan -->
        <div class="form-group">
          <label for="sessionDate">Training Date:</label>
          <input type="date" id="sessionDate" class="form-control">
        </div>

        <!-- Pilihan tahun kemasukan pemain -->
        <div class="form-group">
          <label for="filterIntake">Intake Year:</label>
          <select id="filterIntake" class="form-control">
            <option value="ALL">All Years</option>
            <option value="2026">2026</option>
            <option value="2025">2025</option>
          </select>
        </div>

        <!-- Pilihan kategori skuad (U10 / U12) -->
        <div class="form-group">
          <label for="filterSquad">Squad Category:</label>
          <select id="filterSquad" class="form-control">
            <option value="ALL">All Squads</option>
            <option value="U10">U10</option>
            <option value="U12">U12</option>
          </select>
        </div>

        <!-- Kotak carian nama pemain atau nombor MyKid -->
        <div class="form-group">
          <label for="searchPlayer">Search Player:</label>
          <input type="text" id="searchPlayer" class="form-control" placeholder="Search by name or MyKid...">
        </div>
      </div>

      <!-- Baris butang tindakan pantas di sebelah kanan sebelum jadual -->
      <div class="att-action-bar">
        <button type="button" class="btn btn-secondary" id="markAllPresentBtn">Mark All Present</button>
        <button type="button" class="btn btn-primary" id="saveSessionBtn">Save Attendance Session</button>
      </div>

      <!-- Jadual utama rekod kehadiran pemain -->
      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>NO.</th>
              <th>PLAYER DETAILS</th>
              <th>SQUAD</th>
              <th>SEASON ATT. RATE</th>
              <th>ATTENDANCE STATUS</th>
              <th>REMARKS</th>
            </tr>
          </thead>
          <!-- Baris pemain boleh dijana melalui JS atau dipaparkan terus seperti contoh di bawah -->
          <tbody id="attendanceLogBody">
            <!-- Contoh Baris 1: Hadir (Present) -->
            <tr>
              <td>1</td>
              <td><strong>Alfarizqi Rafif bin Ahmad Refendi (DM)</strong></td>
              <td>U12</td>
              <td>
                <div class="att-rate-wrapper">
                  <span class="att-rate-text">94%</span>
                  <div class="att-progress-track">
                    <div class="att-progress-fill fill-green" style="width: 94%;"></div>
                  </div>
                </div>
              </td>
              <td>
                <!-- Butang pilihan status 3 dalam 1 (Present aktif hijau) -->
                <div class="status-pill-group">
                  <button type="button" class="status-pill active-present">Present</button>
                  <button type="button" class="status-pill">Late</button>
                  <button type="button" class="status-pill">Absent</button>
                </div>
              </td>
              <td>
                <input type="text" class="remarks-input" value="On time, boots inspected">
              </td>
            </tr>

            <!-- Contoh Baris 2: Hadir (Present) -->
            <tr>
              <td>2</td>
              <td><strong>Aliyy Aisy Anaqi bin Mohd Azmir (RW)</strong></td>
              <td>U12</td>
              <td>
                <div class="att-rate-wrapper">
                  <span class="att-rate-text">91%</span>
                  <div class="att-progress-track">
                    <div class="att-progress-fill fill-green" style="width: 91%;"></div>
                  </div>
                </div>
              </td>
              <td>
                <div class="status-pill-group">
                  <button type="button" class="status-pill active-present">Present</button>
                  <button type="button" class="status-pill">Late</button>
                  <button type="button" class="status-pill">Absent</button>
                </div>
              </td>
              <td>
                <input type="text" class="remarks-input" value="On time">
              </td>
            </tr>

            <!-- Contoh Baris 3: Lewat (Late - pil oren) -->
            <tr>
              <td>3</td>
              <td><strong>Muhammad Aqil Fayyadh bin Mohd Naseri (RW)</strong></td>
              <td>U12</td>
              <td>
                <div class="att-rate-wrapper">
                  <span class="att-rate-text">88%</span>
                  <div class="att-progress-track">
                    <div class="att-progress-fill fill-green" style="width: 88%;"></div>
                  </div>
                </div>
              </td>
              <td>
                <div class="status-pill-group">
                  <button type="button" class="status-pill">Present</button>
                  <button type="button" class="status-pill active-late">Late</button>
                  <button type="button" class="status-pill">Absent</button>
                </div>
              </td>
              <td>
                <input type="text" class="remarks-input" value="Arrived 5:15 PM (Tuition bus transit)">
              </td>
            </tr>

            <!-- Contoh Baris 4: Hadir (Present) -->
            <tr>
              <td>4</td>
              <td><strong>Muhammad Aryan Harraz bin Mohd Hafiz (CB)</strong></td>
              <td>U12</td>
              <td>
                <div class="att-rate-wrapper">
                  <span class="att-rate-text">85%</span>
                  <div class="att-progress-track">
                    <div class="att-progress-fill fill-green" style="width: 85%;"></div>
                  </div>
                </div>
              </td>
              <td>
                <div class="status-pill-group">
                  <button type="button" class="status-pill active-present">Present</button>
                  <button type="button" class="status-pill">Late</button>
                  <button type="button" class="status-pill">Absent</button>
                </div>
              </td>
              <td>
                <input type="text" class="remarks-input" value="On time">
              </td>
            </tr>

            <!-- Contoh Baris 5: Tidak Hadir (Absent - pil merah & bar bawah 75%) -->
            <tr>
              <td>5</td>
              <td><strong>Muhammad Rayyan Rizqi bin Abdul Rahim (FW)</strong></td>
              <td>U12</td>
              <td>
                <div class="att-rate-wrapper">
                  <span class="att-rate-text text-red">72%</span>
                  <div class="att-progress-track">
                    <div class="att-progress-fill fill-red" style="width: 72%;"></div>
                  </div>
                </div>
              </td>
              <td>
                <div class="status-pill-group">
                  <button type="button" class="status-pill">Present</button>
                  <button type="button" class="status-pill">Late</button>
                  <button type="button" class="status-pill active-absent">Absent</button>
                </div>
              </td>
              <td>
                <input type="text" class="remarks-input" value="Medical excuse (Ankle recovery / MC)">
              </td>
            </tr>

            <!-- Contoh Baris 6: Hadir Penuh (100%) -->
            <tr>
              <td>6</td>
              <td><strong>Riyadh Hafizh bin Fikri (RB)</strong></td>
              <td>U12</td>
              <td>
                <div class="att-rate-wrapper">
                  <span class="att-rate-text">100%</span>
                  <div class="att-progress-track">
                    <div class="att-progress-fill fill-green" style="width: 100%;"></div>
                  </div>
                </div>
              </td>
              <td>
                <div class="status-pill-group">
                  <button type="button" class="status-pill active-present">Present</button>
                  <button type="button" class="status-pill">Late</button>
                  <button type="button" class="status-pill">Absent</button>
                </div>
              </td>
              <td>
                <input type="text" class="remarks-input" value="Full session attendance">
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Butang navigasi halaman jadual (Previous / Next) di penjuru kanan bawah -->
      <div class="table-footer" style="justify-content: flex-end;">
        <div class="pagination">
          <button type="button" class="btn btn-secondary" id="prevLogBtn">&lt; Previous</button>
          <button type="button" class="btn btn-primary" id="nextLogBtn">Next &gt;</button>
        </div>
      </div>
    </section>

    <!-- =========================================================
         KAD 3: SAVED ATTENDANCE SESSION HISTORY
         ========================================================= -->
    <section class="card">
      <h3 class="card-title">Saved Attendance Session History</h3>
      <p class="card-subtitle">Click any previous training date to view or update recorded attendance.</p>

      <!-- Penapis sejarah sesi (Tahun Kemasukan & Kategori Skuad) -->
      <div class="filter-bar" style="grid-template-columns: 220px 220px;">
        <div class="form-group">
          <label for="historyIntake">Intake Year:</label>
          <select id="historyIntake" class="form-control">
            <option value="ALL">All Years</option>
            <option value="2026">2026</option>
            <option value="2025">2025</option>
          </select>
        </div>

        <div class="form-group">
          <label for="historySquad">Squad Category:</label>
          <select id="historySquad" class="form-control">
            <option value="ALL">All Squads</option>
            <option value="U10">U10</option>
            <option value="U12">U12</option>
          </select>
        </div>
      </div>

      <!-- Jadual rekod sesi latihan terdahulu -->
      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>NO.</th>
              <th>TRAINING DATE</th>
              <th>INTAKE</th>
              <th>SQUAD</th>
              <th>PRESENT</th>
              <th>LATE</th>
              <th>ABSENT</th>
              <th>TOTAL</th>
              <th>ACTION</th>
            </tr>
          </thead>
          <tbody id="sessionHistoryBody">
            <tr>
              <td>1</td>
              <td>26 Oct 2026 (Sun)</td>
              <td>2026</td>
              <td>U12</td>
              <td>12</td>
              <td>1</td>
              <td>1</td>
              <td>14</td>
              <td>
                <a href="#" class="action-link edit-link">View / Edit</a> |
                <a href="#" class="action-link delete-link">Delete</a>
              </td>
            </tr>
            <tr>
              <td>2</td>
              <td>22 Sep 2026 (Wed)</td>
              <td>2026</td>
              <td>U10 &amp; U12</td>
              <td>27</td>
              <td>2</td>
              <td>1</td>
              <td>30</td>
              <td>
                <a href="#" class="action-link edit-link">View / Edit</a> |
                <a href="#" class="action-link delete-link">Delete</a>
              </td>
            </tr>
            <tr>
              <td>3</td>
              <td>18 Sep 2026 (Fri)</td>
              <td>2026</td>
              <td>U10 &amp; U12</td>
              <td>26</td>
              <td>2</td>
              <td>2</td>
              <td>30</td>
              <td>
                <a href="#" class="action-link edit-link">View / Edit</a> |
                <a href="#" class="action-link delete-link">Delete</a>
              </td>
            </tr>
            <tr>
              <td>4</td>
              <td>11 Sep 2026 (Wed)</td>
              <td>2026</td>
              <td>U10 &amp; U12</td>
              <td>28</td>
              <td>1</td>
              <td>1</td>
              <td>30</td>
              <td>
                <a href="#" class="action-link edit-link">View / Edit</a> |
                <a href="#" class="action-link delete-link">Delete</a>
              </td>
            </tr>
            <tr>
              <td>5</td>
              <td>15 Oct 2025 (Wed)</td>
              <td>2026</td>
              <td>U10 &amp; U12</td>
              <td>25</td>
              <td>2</td>
              <td>1</td>
              <td>28</td>
              <td>
                <a href="#" class="action-link edit-link">View / Edit</a> |
                <a href="#" class="action-link delete-link">Delete</a>
              </td>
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

  <!-- Panggil fail JavaScript khas untuk halaman Attendance -->
  <script src="../js/script.js"></script>
</body>
</html>