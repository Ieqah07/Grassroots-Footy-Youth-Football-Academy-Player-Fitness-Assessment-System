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
    <title>MSSD Tournament Team Export | Grassroots Footy</title>
    <!--general/main css-->
    <link rel="stylesheet" href="../css/style.css">
    <!--javascript for mssd export page-->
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
            <a href="fitness.php" class="nav-tab">Fitness</a>
            <a href="mssd-export.php" class="nav-tab active">MSSD Export</a>
        </nav>

        <p class="session-info" id="liveSessionDate">Loading date...</p>
    </header>

    <!--main content-->
    <main class="container">
        <!-- Banner MSSD Export -->
        <section class="parent-welcome-banner">
            <div class="welcome-banner-img mssd-banner-img"></div>
            <div class="welcome-banner-text">
                <h2>MSSD Tournament Squad &amp; Official Export</h2>
                <p>Review eligible players, inspect historical MSSD rosters, and print official registration forms.</p>
            </div>
        </section>

        <!--selection criteria and archive controls-->
        <section class="card">
            <h3 class="card-title">Selection Criteria &amp; Archive Controls</h3>

            <div class="mssd-criteria-box">
                <div class="mssd-criteria-inputs">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="mssdYearSelect">Tournament Year:</label>
                        <select id="mssdYearSelect" class="form-control">
                            <option value="2026">2026 (Current)</option>
                            <option value="2025">2025 (Archived)</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label for="mssdSquadSelect">Squad Category:</label>
                        <select id="mssdSquadSelect" class="form-control">
                            <option value="U12">U12</option>
                            <option value="U10">U10</option>
                        </select>
                    </div>
                </div>

                <div class="mssd-eligibility-pill">
                    &#9432; Eligibility Criteria: Active players with &ge; 75% attendance only
                </div>
            </div>
        </section>

        <!--official registration document preview-->
        <section class="card">
            <h3 class="card-title">Official MSSD Registration Form Preview</h3>

            <!-- Bar Kuota & Butang Cetak PDF -->
            <div class="mssd-preview-toolbar">
                <span class="quota-pill" id="mssdQuotaBadge">12 / 18 Squad Quota Filled</span>
                <button type="button" id="printMssdPdfBtn" class="btn btn-primary btn-sm">Print / Save Official PDF</button>
            </div>

            <!-- Kertas Borang Rasmi MSSD -->
            <article class="official-form-sheet" id="officialMssdSheet">
                <p class="form-ref-code" id="mssdRefCode">Nombor Rujukan: MSSD-KTN/2026/U12-01</p>

                <header class="official-form-header">
                    <img src="../images/sk-teruntum-crest.png" alt="Sekolah Kebangsaan Teruntum school crest" class="official-crest">
                    <p class="gov-line">KEMENTERIAN PENDIDIKAN MALAYSIA &bull; JABATAN PENDIDIKAN NEGERI PAHANG</p>
                    <p class="gov-line">PEJABAT PENDIDIKAN DAERAH (PPD) KUANTAN</p>
                    <h3>MAJLIS SUKAN SEKOLAH DAERAH (MSSD) KUANTAN</h3>
                    <h4 id="mssdFormMainTitle">BORANG PENDAFTARAN PEMAIN KEJOHANAN BOLA SEPAK MSSD KUANTAN 2026</h4>
                    <p class="form-category-sub" id="mssdFormCategorySub">Kategori: Bawah 12 Tahun Lelaki</p>
                </header>

                <!-- Jadual Maklumat Sekolah & Pengurus -->
                <table class="school-meta-table">
                    <thead>
                        <tr>
                            <th>NAMA SEKOLAH &amp; KOD</th>
                            <th>ZON/DAERAH KEJOHANAN</th>
                            <th>PENGURUS &amp; JURULATIH</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>SK Teruntum (CBA4092)</td>
                            <td>Zon Kuantan Bandar (PPD Kuantan)</td>
                            <td>En. Mohd Razi bin Jusoh</td>
                        </tr>
                    </tbody>
                </table>

                <!-- Senarai Pemain Layak MSSD -->
                <div class="table-responsive">
                    <table class="data-table official-roster-table">
                        <thead>
                            <tr>
                                <th scope="col">NO.</th>
                                <th scope="col">PLAYER NAME</th>
                                <th scope="col">MYKID NO.</th>
                                <th scope="col">SQUAD</th>
                                <th scope="col">POSITION</th>
                                <th scope="col">ATT.%</th>
                                <th scope="col">MSSD STATUS</th>
                            </tr>
                        </thead>
                        <tbody id="mssdRosterBody">
                            <tr>
                                <td>1</td>
                                <td><strong>ADAM ANDREAN MIKHAIL BIN MOHD EFRIZAL</strong></td>
                                <td>151111-06-2165</td>
                                <td>U12</td>
                                <td>Attacking Midfielder</td>
                                <td><strong>78%</strong></td>
                                <td><strong>Qualified</strong></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td><strong>AHMAD DANI RIFQI BIN MOHAMED FARID</strong></td>
                                <td>150912-06-5303</td>
                                <td>U12</td>
                                <td>Left Wing</td>
                                <td><strong>94%</strong></td>
                                <td><strong>Qualified</strong></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td><strong>ALFARIZQI RAFIF BIN AHMAD REFENDI</strong></td>
                                <td>140301-06-0123</td>
                                <td>U12</td>
                                <td>Defensive Midfielder</td>
                                <td><strong>94%</strong></td>
                                <td><strong>Qualified</strong></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td><strong>ALIYY AISY ANAQI BIN MOHD AZMIR</strong></td>
                                <td>151006-06-0495</td>
                                <td>U12</td>
                                <td>Right Wing</td>
                                <td><strong>91%</strong></td>
                                <td><strong>Qualified</strong></td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td><strong>AMMAR ADRY RAYQAL BIN MOHD RFRIZAL</strong></td>
                                <td>151012-06-6591</td>
                                <td>U12</td>
                                <td>Right Wing</td>
                                <td><strong>91%</strong></td>
                                <td><strong>Qualified</strong></td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td><strong>MUHAMMAD AQIL FAYYADH BIN MOHD NASERI</strong></td>
                                <td>140808-06-5481</td>
                                <td>U12</td>
                                <td>Right Wing</td>
                                <td><strong>88%</strong></td>
                                <td><strong>Qualified</strong></td>
                            </tr>
                            <tr>
                                <td>7</td>
                                <td><strong>MUHAMMAD ARYAN HARRAZ BIN MOHD HAFIZ</strong></td>
                                <td>142110-06-1423</td>
                                <td>U12</td>
                                <td>Centre Back</td>
                                <td><strong>85%</strong></td>
                                <td><strong>Qualified</strong></td>
                            </tr>
                            <tr>
                                <td>8</td>
                                <td><strong>MUHAMMAD FITRI MORSI BIN AZHARI</strong></td>
                                <td>151204-06-4859</td>
                                <td>U12</td>
                                <td>Defensive Midfielder</td>
                                <td><strong>92%</strong></td>
                                <td><strong>Qualified</strong></td>
                            </tr>
                            <tr>
                                <td>9</td>
                                <td><strong>MUHAMMAD MUAZ MIRZA BIN MUHAMAD ALIF AMIN</strong></td>
                                <td>152333-06-5991</td>
                                <td>U12</td>
                                <td>Left Back</td>
                                <td><strong>88%</strong></td>
                                <td><strong>Qualified</strong></td>
                            </tr>
                            <tr>
                                <td>10</td>
                                <td><strong>MUHAMMAD NOAH RAFAEL BIN MOHD KHAIRUL AZUAN</strong></td>
                                <td>151001-06-5329</td>
                                <td>U12</td>
                                <td>Goalkeeper</td>
                                <td><strong>93%</strong></td>
                                <td><strong>Qualified</strong></td>
                            </tr>
                            <tr>
                                <td>11</td>
                                <td><strong>MUHAMMAD YUSOFF SULAIMAN BIN MOHD AZRIZAN</strong></td>
                                <td>151909-06-3841</td>
                                <td>U12</td>
                                <td>Attacking Midfielder</td>
                                <td><strong>78%</strong></td>
                                <td><strong>Qualified</strong></td>
                            </tr>
                            <tr>
                                <td>12</td>
                                <td><strong>RIYADH HAFIZH BIN FIKRI</strong></td>
                                <td>142211-06-5739</td>
                                <td>U12</td>
                                <td>Right Back</td>
                                <td><strong>100%</strong></td>
                                <td><strong>Qualified</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Ruangan Pengesahan & Tandatangan -->
                <section class="official-endorsement-grid">
                    <div class="endorsement-col">
                        <h4>PENGESAHAN JURULATIH / PENGURUS</h4>
                        <p class="endorsement-desc" id="mssdEndorsementText">
                            Saya mengesahkan bahawa 12 pemain di atas telah memenuhi syarat kelayakan minimum kehadiran (&ge; 75%) dan lulus saringan fizikal MSSD Kuantan 2026.
                        </p>
                        <div class="signature-line"></div>
                        <p class="signee-name">MOHD RAZI BIN JUSOH</p>
                        <p class="signee-role">Ketua Jurulatih Bola Sepak / Guru Sukan<br>SK Teruntum, Kuantan</p>
                    </div>

                    <div class="endorsement-col">
                        <h4>PENGESAHAN GURU BESAR / GPK KOKO</h4>
                        <p class="endorsement-desc">
                            Disahkan bahawa pasukan Sekolah Kebangsaan Teruntum ini telah didaftarkan secara rasmi dan layak menyertai kejohanan ini.
                        </p>
                        <div class="signature-line"></div>
                        <p class="signee-name">GURU BESAR / GPK KOKURIKULUM</p>
                        <p class="signee-role">Sekolah Kebangsaan Teruntum<br>Kuantan, Pahang Darul Makmur</p>
                    </div>
                </section>

                <p class="form-computer-footer">
                    Cetakan Komputer Sah: Grassroots Footy SK Teruntum &bull; Sistem Pengurusan Kejohanan Bersepadu MSSD Pahang 2026
                </p>
            </article>
        </section>
    </main>

    <!--website footer-->
    <footer class="main-footer">
        <p>&copy; 2026 SK Teruntum Sports Co-curricular Unit. Grassroots Footy.</p>
    </footer>
</body>
</html>