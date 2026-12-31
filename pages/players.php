<?php

session_start();

// Check whether the user is logged in
if (!isset($_SESSION["user_id"])) {
  header("Location: login.html");
  exit();
}

// Only allow Coach accounts
if ($_SESSION["role"] !== "COACH") {
  header("Loaction: login.html");
  exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Grassroots Footy - Player Registry & Squad Roaster</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  
  <!--HEADER & MAIN MENU-->
  <header class="main-header">
    <div class="header-top-actions">
      <a href="../includes/logout.php" class="logout-btn">&rarr; Log Out</a>
      <button type="button" class="dark-mode-btn" id="darkModeToggle">Dark Mode</button>
    </div>

    <!-- Lencana sekolah kat tengah atas tajuk -->
    <img src="../images/sk-teruntum-crest.png" alt="SK Teruntum Crest" class="school-crest">
    
    <h1>Grassroots Footy</h1>
    <p class="header-subtitle">SK Teruntum Football Portal &bull; Coach Portal</p>

    <!--menu tab: letak class="active" dekat page current-->
    <nav class="nav-tabs">
      <a href="dashboard.php" class="nav-tab">Dashboard</a>
      <a href="players.php" class="nav-tab active">Players</a>
      <a href="attendance.php" class="nav-tab">Attendance</a>
      <a href="fitness.php" class="nav-tab">Fitness</a>
      <a href="mssd-export.php" class="nav-tab">MSSD Export</a>
    </nav>

    <p class="session-info" id="liveSessionDate">Loading date...</p>
  </header>

  <!-- ================= KANDUNGAN UTAMA :) KAT SINI LETAK GAMBARRRR ================= -->
  <main class="container">
<!-- BANNER PLAYER REGISTRY (Guna struktur sama seperti Dashboard Banner) -->
    <section class="parent-welcome-banner">
      <div class="welcome-banner-img players-banner-img"></div>
      <div class="welcome-banner-text">
        <h2>Player Registry &amp; Squad Roster</h2>
        <p>Manage student athlete profiles, intake cohorts, and MSSD eligibility status.</p>
      </div>
    </section>

    <!-- KAD 1: SQUAD OVERVIEW -->
    <section class="card">
      <h3 class="card-title">Squad Overview</h3>
      <div class="stats-grid-3">
        <div class="stat-box stat-green">
          <h4>Total Registered Players</h4>
          <div class="stat-number" id="totalPlayersCount">30</div>
          <small>U10: 16 Players &bull; U12: 14 Players</small>
        </div>
        <div class="stat-box stat-yellow">
          <h4>MSSD Eligible (&ge;75%)</h4>
          <div class="stat-number">26/30</div>
          <small>86.6% meet attendance requirement</small>
        </div>
        <div class="stat-box stat-red">
          <h4>Medical / Rehab</h4>
          <div class="stat-number">2</div>
          <small>Active injury cases under monitoring</small>
        </div>
      </div>
    </section>

    <!-- KAD 2: REGISTER NEW PLAYER (Boleh tutup/buka bila klik tajuk) -->
    <section class="card">
      <h3 class="card-title collapsible-header" id="toggleRegisterHeader">
        <span id="toggleArrow">&#9660;</span> Register New Player
      </h3>

      <form id="registerPlayerForm">
        <div class="form-group">
          <label for="playerName">Name*</label>
          <input type="text" id="playerName" class="form-control" placeholder="Enter Name.." required>
        </div>

        <div class="form-group">
          <label for="myKidNo">MyKid No.*</label>
          <input type="text" id="myKidNo" class="form-control" placeholder="Enter MyKid No. (e.g. 150412-06-5123)" required>
        </div>

        <div class="form-group">
          <label>Squad Category*</label>
          <div class="radio-box">
            <label><input type="radio" name="squadCategory" value="U10" required> U10</label>
            <label><input type="radio" name="squadCategory" value="U12"> U12</label>
          </div>
        </div>

        <div class="form-group">
          <label>Intake Year*</label>
          <div class="radio-box">
            <label><input type="radio" name="intakeYear" value="2025" required> 2025</label>
            <label><input type="radio" name="intakeYear" value="2026"> 2026</label>
          </div>
        </div>

        <div class="form-group">
          <label for="positionSelect">Position*</label>
          <select id="positionSelect" class="form-control" required>
            <option value="">-Select a Position-</option>
            <option value="Goalkeeper">Goalkeeper</option>
            <option value="Centre Back">Centre Back</option>
            <option value="Left Back">Left Back</option>
            <option value="Right Back">Right Back</option>
            <option value="Defensive Midfielder">Defensive Midfielder</option>
            <option value="Attacking Midfielder">Attacking Midfielder</option>
            <option value="Left Wing">Left Wing</option>
            <option value="Right Wing">Right Wing</option>
            <option value="Forwards">Forwards</option>
          </select>
        </div>

        <div class="form-group">
          <label for="guardianPhone">Parent / Guardian Phone No.*</label>
          <input type="text" id="guardianPhone" class="form-control" placeholder="+60 1x-xxx xxxx" required>
        </div>

        <div class="form-group">
          <label for="guardianName">Parent / Guardian Name*</label>
          <input type="text" id="guardianName" name="guardianName" class="form-control" placeholder="e.g. Pn. Siti Sarah" required>
        </div>

        <div class="form-group">
          <label for="guardianEmail">Parent / Guardian Email* <small style="font-weight: normal; color: #6b7280;">(Used for Parent Portal login &amp; linking siblings)</small></label>
          <input type="email" id="guardianEmail" name="guardianEmail" class="form-control" placeholder="e.g. sitisarah@email.com" required>
        </div>

        <div class="btn-group">
          <button type="submit" class="btn btn-primary">Register</button>
          <button type="reset" class="btn btn-secondary">Clear</button>
        </div>
      </form>
    </section>

    <!-- KAD 3: SEARCH, FILTER & PLAYER DIRECTORY -->
    <section class="card">
      <h3 class="card-title">Search, Filter &amp; Player Directory</h3>

      <!-- Kotak carian & penapis -->
      <div class="filter-bar">
        <div class="form-group">
          <label for="searchInput">Search Player:</label>
          <input type="text" id="searchInput" class="form-control" placeholder="Search by name or MyKid...">
        </div>

        <div class="form-group">
          <label for="filterSquad">Squad Category:</label>
          <select id="filterSquad" class="form-control">
            <option value="ALL">All Squads</option>
            <option value="U10">U10</option>
            <option value="U12">U12</option>
          </select>
        </div>

        <div class="form-group">
          <label for="filterIntake">Intake Year:</label>
          <select id="filterIntake" class="form-control">
            <option value="ALL">All Years</option>
            <option value="2026">2026</option>
            <option value="2025">2025</option>
          </select>
        </div>

        <div class="form-group">
          <label for="sortBy">Sort By:</label>
          <select id="sortBy" class="form-control">
            <option value="AZ">Name (A - Z)</option>
            <option value="ZA">Name (Z - A)</option>
            <option value="ATT">Attendance (High - Low)</option>
          </select>
        </div>
      </div>

      <!-- Jadual Senarai Pemain -->
      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>NO.</th>
              <th>PLAYER NAME</th>
              <th>MYKID NO.</th>
              <th>SQUAD</th>
              <th>INTAKE</th>
              <th>POSITION</th>
              <th>EMERGENCY CONTACT</th>
              <th>ATT.%</th>
              <th>STATUS</th>
              <th>ACTION</th>
            </tr>
          </thead>
          <!-- Isi jadual ni akan dijana secara automatik oleh players.js -->
          <tbody id="playerTableBody"></tbody>
        </table>
      </div>

      <!-- Nota Tip & Butang Halaman -->
      <div class="table-footer">
        <div class="info-banner">
          &#9432; Tip: Click on any player's name to view their individual fitness history.
        </div>
        <div class="pagination">
          <button type="button" class="btn btn-secondary" id="prevPageBtn">&lt; Previous</button>
          <button type="button" class="btn btn-primary" id="nextPageBtn">Next &gt;</button>
        </div>
      </div>
    </section>
  </main>

  <!-- ================= FOOTER ================= -->
  <footer class="main-footer">
    &copy; 2026 SK Teruntum Sports Co-curricular Unit. Grassroots Footy.
  </footer>

  <!-- Panggil fail JavaScript asing -->
  <script src="../js/script.js"></script>
</body>
</html>