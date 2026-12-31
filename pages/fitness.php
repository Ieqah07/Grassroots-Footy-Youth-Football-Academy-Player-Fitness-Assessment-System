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
    <title>Player Fitness Benchmarks | Grassroots Footy</title>
    <!--general/main css for all pages-->
    <link rel="stylesheet" href="../css/style.css">
    <!--javascript for fitness page-->
    <script src="../js/script.js" defer></script>
</head>
<body>
    <!--website header-->
    <header class="main-header">
        <div class="header-top-actions">
            <a href="../includes/logout.php" class="logout-btn">&rarr; Log Out</a>
            <button type="button" class="dark-mode-btn" id="darkModeToggle">Dark Mode</button>
        </div>

        <img src="../images/sk-teruntum-crest.png" alt="SK Teruntum Crest" class="school-crest">
        <h1>Grassroots Footy</h1>
        <p class="header-subtitle">SK Teruntum Football Portal &bull; Coach Portal</p>

        <!--main navigation-->
        <nav class="nav-tabs" aria-label="Main navigation">
            <a href="dashboard.php" class="nav-tab">Dashboard</a>
            <a href="players.php" class="nav-tab">Players</a>
            <a href="attendance.php" class="nav-tab">Attendance</a>
            <a href="fitness.php" class="nav-tab active">Fitness</a>
            <a href="mssd-export.php" class="nav-tab">MSSD Export</a>
        </nav>

        <p class="session-info" id="liveSessionDate">Loading date...</p>
    </header>

    <!--main content-->
    <main class="container">
        <!-- Banner Player Fitness -->
        <section class="parent-welcome-banner">
            <div class="welcome-banner-img fitness-banner-img"></div>
            <div class="welcome-banner-text">
                <h2>Player Fitness Benchmarks</h2>
                <p>Record student 30m sprint times, stamina running laps, and motor agility scores.</p>
            </div>
        </section>

        <!--fitness summary-->
        <section class="card">
            <h3 class="card-title">Fitness Overview</h3>

            <div class="summary-grid-dots">
                <div class="stat-box stat-green">
                    <h4>Recorded Entries</h4>
                    <div class="stat-number" id="fitnessRecordedCount">30 / 30</div>
                    <small id="fitnessRecordedNote">100% Squad Assessed</small>
                </div>

                <div class="center-dot"></div>

                <div class="stat-box stat-blue">
                    <h4>Average 30m Sprint</h4>
                    <div class="stat-number" id="fitnessAvgSprint">5.02 s</div>
                    <small>0.14s faster vs last month</small>
                </div>

                <div class="stat-box stat-yellow">
                    <h4>Avg Stamina Laps</h4>
                    <div class="stat-number" id="fitnessAvgStamina">5.4 Laps</div>
                    <small>400m Grass Circuit</small>
                </div>

                <div class="center-dot"></div>

                <div class="stat-box stat-green">
                    <h4>Target MVPA Met</h4>
                    <div class="stat-number" id="fitnessTargetMet">85%</div>
                    <small>Health Norm Tier 1</small>
                </div>
            </div>
        </section>

        <!--fitness assessment entry-->
        <section class="card">
            <h3 class="card-title collapsible-header" id="toggleFitnessHeader">
                <span id="toggleFitnessArrow">&#9660;</span> Record Fitness Assessment
            </h3>

            <form id="recordFitnessForm">
                <div class="form-group">
                    <label for="fitnessPlayerSelect">Select Player*</label>
                    <select id="fitnessPlayerSelect" class="form-control" required>
                        <option value="">-Select a player-</option>
                        <option value="Alfarizqi Rafif bin Ahmad Refendi">Alfarizqi Rafif bin Ahmad Refendi</option>
                        <option value="Aliyy Aisy Anaqi bin Mohd Azmir">Aliyy Aisy Anaqi bin Mohd Azmir</option>
                        <option value="Muhammad Aqil Fayyadh bin Mohd Naseri">Muhammad Aqil Fayyadh bin Mohd Naseri</option>
                        <option value="Muhammad Aryan Harraz bin Mohd Hafiz">Muhammad Aryan Harraz bin Mohd Hafiz</option>
                        <option value="Muhammad Rayyan Rizqi bin Abdul Rahim">Muhammad Rayyan Rizqi bin Abdul Rahim</option>
                        <option value="Riyadh Hafizh bin Fikri">Riyadh Hafizh bin Fikri</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="assessmentDate">Assessment Date*</label>
                    <input type="date" id="assessmentDate" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="sprintInput">30m Sprint (sec)*</label>
                    <input type="number" step="0.01" min="3.00" max="15.00" id="sprintInput" class="form-control" placeholder="4.82" required>
                </div>

                <div class="form-group">
                    <label for="staminaInput">Stamina (400m Laps)*</label>
                    <input type="number" step="1" min="1" max="20" id="staminaInput" class="form-control" placeholder="6" required>
                </div>

                <div class="form-group">
                    <label for="agilityInput">Agility Rating (1–10)*</label>
                    <input type="number" step="1" min="1" max="10" id="agilityInput" class="form-control" placeholder="8" required>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">Save Record</button>
                    <button type="reset" class="btn btn-secondary">Clear</button>
                </div>
            </form>
        </section>

        <!--fitness records-->
        <section class="card">
            <h3 class="card-title">Fitness Records &amp; Benchmark Directory</h3>

            <!-- Bar Penapis 4 Lajur dalam Kotak -->
            <form id="fitnessFilterForm" class="filter-bar">
                <div class="form-group">
                    <label for="searchFitnessPlayer">Search Player:</label>
                    <input type="search" id="searchFitnessPlayer" class="form-control" placeholder="Search by name or MyKid...">
                </div>
                <div class="form-group">
                    <label for="fitnessIntakeFilter">Intake Year:</label>
                    <select id="fitnessIntakeFilter" class="form-control">
                        <option value="all">All Years</option>
                        <option value="2026">2026</option>
                        <option value="2025">2025</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="fitnessSquadFilter">Squad Category:</label>
                    <select id="fitnessSquadFilter" class="form-control">
                        <option value="all">All Squads</option>
                        <option value="U10">U10</option>
                        <option value="U12">U12</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="fitnessStatusFilter">Fitness Status:</label>
                    <select id="fitnessStatusFilter" class="form-control">
                        <option value="all">All Status</option>
                        <option value="High Fitness">High Fitness</option>
                        <option value="Good">Good</option>
                        <option value="Developing">Developing / Medical Hold</option>
                    </select>
                </div>
            </form>

            <!-- Bar Kawalan Jadual & Butang Export PDF -->
            <div class="fitness-toolbar">
                <div class="fitness-toolbar-left">
                    <span class="green-count-pill">Showing All Players (30)</span>
                    <select id="quickPlayerSort" class="form-control compact-select" aria-label="Filter by Player">
                        <option value="default">Filter by Player</option>
                        <option value="sprint">Fastest 30m Sprint</option>
                        <option value="stamina">Highest Stamina Laps</option>
                    </select>
                </div>
                <button type="button" id="exportFitnessReport" class="btn btn-primary btn-sm">Export Fitness PDF</button>
            </div>

            <!-- Jadual Rekod Kecergasan -->
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">NO.</th>
                            <th scope="col">PLAYER DETAILS</th>
                            <th scope="col">SQUAD</th>
                            <th scope="col">INTAKE</th>
                            <th scope="col">30M SPRINT (SEC)</th>
                            <th scope="col">STAMINA (LAPS)</th>
                            <th scope="col">AGILITY RATING</th>
                            <th scope="col">FITNESS STATUS</th>
                            <th scope="col">ACTION</th>
                        </tr>
                    </thead>
                    <tbody id="fitnessRecords">
                        <tr data-intake="2026" data-squad="U12" data-status="High Fitness">
                            <td>1</td>
                            <td>Alfarizqi Rafif bin Ahmad Refendi (DM)</td>
                            <td>U12</td>
                            <td>2026</td>
                            <td>4.82 s</td>
                            <td>6 Laps</td>
                            <td>8 / 10</td>
                            <td><span class="badge-pill badge-high">High Fitness</span></td>
                            <td><button type="button" class="action-link edit-link">Edit</button> | <button type="button" class="action-link delete-link">Delete</button></td>
                        </tr>
                        <tr data-intake="2026" data-squad="U12" data-status="High Fitness">
                            <td>2</td>
                            <td>Aliyy Aisy Anaqi bin Mohd Azmir (RW)</td>
                            <td>U12</td>
                            <td>2026</td>
                            <td>4.95 s</td>
                            <td>6 Laps</td>
                            <td>8 / 10</td>
                            <td><span class="badge-pill badge-high">High Fitness</span></td>
                            <td><button type="button" class="action-link edit-link">Edit</button> | <button type="button" class="action-link delete-link">Delete</button></td>
                        </tr>
                        <tr data-intake="2026" data-squad="U12" data-status="Good">
                            <td>3</td>
                            <td>Muhammad Aqil Fayyadh bin Mohd Naseri (RW)</td>
                            <td>U12</td>
                            <td>2026</td>
                            <td>5.10 s</td>
                            <td>5 Laps</td>
                            <td>7 / 10</td>
                            <td><span class="badge-pill badge-good">Good</span></td>
                            <td><button type="button" class="action-link edit-link">Edit</button> | <button type="button" class="action-link delete-link">Delete</button></td>
                        </tr>
                        <tr data-intake="2026" data-squad="U12" data-status="Good">
                            <td>4</td>
                            <td>Muhammad Aryan Harraz bin Mohd Hafiz (CB)</td>
                            <td>U12</td>
                            <td>2026</td>
                            <td>5.25 s</td>
                            <td>5 Laps</td>
                            <td>7 / 10</td>
                            <td><span class="badge-pill badge-good">Good</span></td>
                            <td><button type="button" class="action-link edit-link">Edit</button> | <button type="button" class="action-link delete-link">Delete</button></td>
                        </tr>
                        <tr data-intake="2026" data-squad="U12" data-status="Developing">
                            <td>5</td>
                            <td>Muhammad Rayyan Rizqi bin Abdul Rahim (FW)</td>
                            <td>U12</td>
                            <td>2026</td>
                            <td><em>(Pending)</em></td>
                            <td><em>(Pending)</em></td>
                            <td><em>(Pending)</em></td>
                            <td><span class="badge-pill badge-injured">Medical Hold (Injured)</span></td>
                            <td><button type="button" class="action-link edit-link">Edit</button> | <button type="button" class="action-link delete-link">Delete</button></td>
                        </tr>
                        <tr data-intake="2026" data-squad="U12" data-status="High Fitness">
                            <td>6</td>
                            <td>Riyadh Hafizh bin Fikri (RB)</td>
                            <td>U12</td>
                            <td>2026</td>
                            <td>4.75 s</td>
                            <td>7 Laps</td>
                            <td>9 / 10</td>
                            <td><span class="badge-pill badge-high">High Fitness</span></td>
                            <td><button type="button" class="action-link edit-link">Edit</button> | <button type="button" class="action-link delete-link">Delete</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Butang Pagination -->
            <div class="table-footer-bar" style="justify-content: flex-end;">
                <div class="pagination-btns">
                    <button type="button" class="btn btn-secondary btn-sm">&lt; Previous</button>
                    <button type="button" class="btn btn-primary btn-sm">Next &gt;</button>
                </div>
            </div>
        </section>

        <!--individual player fitness history-->
        <section class="card">
            <h3 class="card-title">Individual Player Fitness History</h3>
            <p class="card-subtitle">Select a player or click any player's name from the Players directory to inspect their progress over time.</p>

            <div class="history-player-bar">
                <div class="form-group" style="margin-bottom: 0; min-width: 280px;">
                    <label for="historyPlayerSelect">Selected Player:</label>
                    <select id="historyPlayerSelect" class="form-control">
                        <option value="alfarizqi">Alfarizqi Rafif bin Ahmad Refendi (U12 - 2026)</option>
                        <option value="aliyy">Aliyy Aisy Anaqi bin Mohd Azmir (U12 - 2026)</option>
                        <option value="riyadh">Riyadh Hafizh bin Fikri (U12 - 2026)</option>
                    </select>
                </div>
                <span class="trend-pill" id="playerTrendBadge">&#128200; Overall Trend: Improving (-0.08s faster)</span>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col">NO.</th>
                            <th scope="col">ASSESSMENT DATE</th>
                            <th scope="col">30M SPRINT (SEC)</th>
                            <th scope="col">STAMINA (LAPS)</th>
                            <th scope="col">AGILITY RATING</th>
                            <th scope="col">FITNESS STATUS</th>
                            <th scope="col">COACH REMARKS</th>
                        </tr>
                    </thead>
                    <tbody id="individualHistoryBody">
                        <tr>
                            <td>1</td>
                            <td>29 Oct 2026</td>
                            <td>4.82 s</td>
                            <td>6 Laps</td>
                            <td>8 / 10</td>
                            <td><span class="badge-pill badge-high">High Fitness</span></td>
                            <td>Personal best sprint time</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>10 Sep 2026</td>
                            <td>4.90 s</td>
                            <td>6 Laps</td>
                            <td>8 / 10</td>
                            <td><span class="badge-pill badge-high">High Fitness</span></td>
                            <td>Consistent agility cone drill</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>02 Aug 2026</td>
                            <td>5.10 s</td>
                            <td>5 Laps</td>
                            <td>7 / 10</td>
                            <td><span class="badge-pill badge-good">Good</span></td>
                            <td>Baseline fitness assessment</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!--website footer-->
    <footer class="main-footer">
        <p>&copy; 2026 SK Teruntum Sports Co-curricular Unit. Grassroots Footy.</p>
    </footer>
</body>
</html>