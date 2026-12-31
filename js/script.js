/* ==========================================================================
   GRASSROOTS FOOTY - GLOBAL JAVASCRIPT (js/script.js)
   Fail JS tunggal untuk semua 7 halaman sistem SK Teruntum Football Portal.
   Setiap bahagian dibungkus dengan semakan elemen supaya tiada error di page lain.
   ========================================================================== */

document.addEventListener("DOMContentLoaded", function () {

  /* ########################################################################
     [GLOBAL] DARK MODE & TARIKH SEMASA HEADER (Semua Halaman Portal)
     ####################################################################### */
  const darkModeBtn = document.getElementById("darkModeToggle");
  const liveSessionDateEl = document.getElementById("liveSessionDate");
  const today = new Date();

  // 1. Kekalkan pilihan Dark Mode pengguna merentasi semua halaman
  if (localStorage.getItem("grassrootsTheme") === "dark") {
    document.body.classList.add("dark-mode");
    if (darkModeBtn) darkModeBtn.textContent = "Light Mode";
  }

  if (darkModeBtn) {
    darkModeBtn.addEventListener("click", function () {
      document.body.classList.toggle("dark-mode");
      const isDark = document.body.classList.contains("dark-mode");
      localStorage.setItem("grassrootsTheme", isDark ? "dark" : "light");
      darkModeBtn.textContent = isDark ? "Light Mode" : "Dark Mode";
    });
  }

  // 2. Paparkan tarikh semasa secara automatik pada header hijau
  if (liveSessionDateEl) {
    const formattedDate = today.toLocaleDateString("en-MY", {
      weekday: "long",
      day: "numeric",
      month: "long",
      year: "numeric"
    });

    // Kekalkan info parent jika ada pada parentdashboard.html
    if (liveSessionDateEl.dataset.prefix) {
      liveSessionDateEl.innerHTML = `${liveSessionDateEl.dataset.prefix} &bull; Academic Session ${today.getFullYear()}`;
    } else {
      liveSessionDateEl.innerHTML = `Academic Session ${today.getFullYear()} &bull; ${formattedDate}`;
    }
  }


  /* ------------------------------------------------------------------------
     1. KHAS UNTUK: login.html (Suis Coach / Parent & Validasi Peranan)
     ------------------------------------------------------------------------ */
  const loginForm = document.getElementById("loginForm");
  const btnCoach = document.getElementById("btnRoleCoach");
  const btnParent = document.getElementById("btnRoleParent");
  const selectedRoleInput = document.getElementById("selectedRole");
  const formTitle = document.getElementById("loginFormTitle");
  const emailInput = document.getElementById("loginEmail");
  const forgotLink = document.getElementById("forgotPassLink");

  // Tukar pilihan kepada Coach
  if (btnCoach && selectedRoleInput && emailInput) {
    btnCoach.addEventListener("click", function () {
      btnCoach.classList.add("active");

      if (btnParent) {
        btnParent.classList.remove("active");
      }

      selectedRoleInput.value = "COACH";

      if (formTitle) {
        formTitle.textContent = "Coach Portal Login";
      }

      emailInput.placeholder = "coach.razi@teruntum.edu.my";
    });
  }

  // Tukar pilihan kepada Parent / Guardian
  if (btnParent && selectedRoleInput && emailInput) {
    btnParent.addEventListener("click", function () {
      btnParent.classList.add("active");

      if (btnCoach) {
        btnCoach.classList.remove("active");
      }

      selectedRoleInput.value = "PARENT";

      if (formTitle) {
        formTitle.textContent = "Parent / Guardian Login";
      }

      emailInput.placeholder = "parent@email.com";
    });
  }

  // Makluman Forgot Password
  if (forgotLink) {
    forgotLink.addEventListener("click", function (event) {
      event.preventDefault();

      alert(
        "Please contact SK Teruntum Sports Co-curricular Unit Admin to reset your password."
      );
    });
  }

  // Papar mesej jika login gagal
  const loginParams = new URLSearchParams(window.location.search);

  if (loginParams.get("error") === "1") {
    alert("Invalid email, password or account role. Please try again.");
  }

  /* ------------------------------------------------------------------------
     2. KHAS UNTUK: dashboard.html (Sorotan Jadual Rabu / Jumaat Automatik)
     ------------------------------------------------------------------------ */
  const wedScheduleBox = document.getElementById("wedScheduleBox");
  const friScheduleBox = document.getElementById("friScheduleBox");
  if (wedScheduleBox && friScheduleBox) {
    const dayOfWeek = today.getDay(); // 4 = Khamis, 5 = Jumaat
    if (dayOfWeek === 4 || dayOfWeek === 5) {
      wedScheduleBox.classList.remove("active-day");
      friScheduleBox.classList.add("active-day");
    } else {
      friScheduleBox.classList.remove("active-day");
      wedScheduleBox.classList.add("active-day");
    }
  }


  /* ------------------------------------------------------------------------
     3. KHAS UNTUK: players.html (Tutup/Buka Borang, Daftar, Cari & Tapis)
     ------------------------------------------------------------------------ */
  const registerPlayerForm = document.getElementById("registerPlayerForm");
  if (registerPlayerForm) {
    const toggleHeader = document.getElementById("toggleRegisterHeader");
    const toggleArrow = document.getElementById("toggleArrow");
    const playerTableBody = document.getElementById("playerTableBody");
    const searchInput = document.getElementById("searchInput");
    const filterSquad = document.getElementById("filterSquad");
    const filterIntake = document.getElementById("filterIntake");
    const sortBy = document.getElementById("sortBy");

    // Tutup / buka borang Register New Player bila klik tajuk
    if (toggleHeader) {
      toggleHeader.addEventListener("click", function () {
        const isHidden = registerPlayerForm.style.display === "none";
        registerPlayerForm.style.display = isHidden ? "block" : "none";
        if (toggleArrow) toggleArrow.innerHTML = isHidden ? "&#9660;" : "&#9654;";
      });
    }

    // Data awal pemain (selari dengan mockup Players & Attendance)
    let playersData = [
      { name: "Alfarizqi Rafif bin Ahmad Refendi", mykid: "142301-06-0123", squad: "U12", intake: "2026", position: "Defensive Midfielder", phone: "019-8372954 (father)", att: 94, status: "Active" },
      { name: "Aliyy Aisy Anaqi bin Mohd Azmir", mykid: "151908-06-0495", squad: "U12", intake: "2026", position: "Right Wing", phone: "011-2953492 (father)", att: 91, status: "Active" },
      { name: "Muhammad Aqil Fayyadh bin Mohd Naseri", mykid: "140808-06-5481", squad: "U12", intake: "2026", position: "Right Wing", phone: "019-3503053 (father)", att: 88, status: "Active" },
      { name: "Muhammad Aryan Harraz bin Mohd Hafiz", mykid: "142110-06-1423", squad: "U12", intake: "2026", position: "Centre Back", phone: "017-3535294 (mother)", att: 85, status: "Active" },
      { name: "Muhammad Rayyan Rizqi bin Abdul Rahim", mykid: "140108-06-9011", squad: "U12", intake: "2026", position: "Forwards", phone: "014-3829148 (mother)", att: 72, status: "Injured" },
      { name: "Riyadh Hafizh bin Fikri", mykid: "142211-06-5739", squad: "U12", intake: "2026", position: "Right Back", phone: "012-3218395 (mother)", att: 100, status: "Active" }
    ];

    function renderPlayersTable() {
      if (!playerTableBody) return;
      const keyword = searchInput ? searchInput.value.trim().toLowerCase() : "";
      const squadVal = filterSquad ? filterSquad.value : "ALL";
      const intakeVal = filterIntake ? filterIntake.value : "ALL";
      const sortVal = sortBy ? sortBy.value : "AZ";

      let filtered = playersData.filter(function (p) {
        const matchSearch = p.name.toLowerCase().includes(keyword) || p.mykid.includes(keyword);
        const matchSquad = squadVal === "ALL" || p.squad === squadVal;
        const matchIntake = intakeVal === "ALL" || p.intake === intakeVal;
        return matchSearch && matchSquad && matchIntake;
      });

      if (sortVal === "AZ") filtered.sort((a, b) => a.name.localeCompare(b.name));
      if (sortVal === "ZA") filtered.sort((a, b) => b.name.localeCompare(a.name));
      if (sortVal === "ATT") filtered.sort((a, b) => b.att - a.att);

      playerTableBody.innerHTML = "";
      filtered.forEach(function (p, index) {
        const attClass = p.att >= 75 ? "att-high" : "att-low";
        const statusClass = p.status === "Active" ? "status-active" : "status-injured";
        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td>${index + 1}</td>
          <td><a href="fitness.html" class="player-link">${p.name}</a></td>
          <td>${p.mykid}</td>
          <td>${p.squad}</td>
          <td>${p.intake}</td>
          <td>${p.position}</td>
          <td>${p.phone}</td>
          <td class="${attClass}">${p.att}%</td>
          <td class="${statusClass}">${p.status}</td>
          <td><button type="button" class="action-link">View | Edit</button></td>
        `;
        playerTableBody.appendChild(tr);
      });
    }

    registerPlayerForm.addEventListener("submit", function (event) {
      event.preventDefault();
      const name = document.getElementById("playerName").value.trim();
      const mykid = document.getElementById("myKidNo").value.trim();
      const squad = document.querySelector('input[name="squadCategory"]:checked').value;
      const intake = document.querySelector('input[name="intakeYear"]:checked').value;
      const position = document.getElementById("positionSelect").value;
      const phone = document.getElementById("guardianPhone").value.trim();

      playersData.push({
        name: name,
        mykid: mykid,
        squad: squad,
        intake: intake,
        position: position,
        phone: phone,
        att: 100,
        status: "Active"
      });

      const countEl = document.getElementById("totalPlayersCount");
      if (countEl) countEl.textContent = parseInt(countEl.textContent || "30", 10) + 1;

      registerPlayerForm.reset();
      renderPlayersTable();
      alert(`Player "${name}" has been registered successfully!`);
    });

    if (searchInput) searchInput.addEventListener("input", renderPlayersTable);
    if (filterSquad) filterSquad.addEventListener("change", renderPlayersTable);
    if (filterIntake) filterIntake.addEventListener("change", renderPlayersTable);
    if (sortBy) sortBy.addEventListener("change", renderPlayersTable);

    renderPlayersTable();
  }


  /* ------------------------------------------------------------------------
     4. KHAS UNTUK: attendance.html (Pil Status, Kiraan Overview & Simpan Sesi)
     ------------------------------------------------------------------------ */
  const attendanceLogBody = document.getElementById("attendanceLogBody");
  if (attendanceLogBody) {
    const trainingDateInput = document.getElementById("sessionDate");
    const historyBody = document.getElementById("sessionHistoryBody");
    const searchAttInput = document.getElementById("searchPlayer");
    const filterAttSquad = document.getElementById("filterSquad");
    const markAllBtn = document.getElementById("markAllPresentBtn");
    const saveSessionBtn = document.getElementById("saveSessionBtn");

    if (trainingDateInput && !trainingDateInput.value) {
      trainingDateInput.value = today.toISOString().split("T")[0];
    }

    function updateOverviewCounts() {
      const rows = attendanceLogBody.querySelectorAll("tr");
      let visibleTotal = 0, present = 0, late = 0, absent = 0;

      rows.forEach(function (row) {
        if (row.style.display === "none") return;
        visibleTotal++;
        if (row.querySelector(".active-present")) present++;
        else if (row.querySelector(".active-late")) late++;
        else if (row.querySelector(".active-absent")) absent++;
      });

      const totalEl = document.getElementById("totalSessionPlayers");
      const presEl = document.getElementById("presentCount");
      const lateEl = document.getElementById("lateCount");
      const absEl = document.getElementById("absentCount");

      if (totalEl) totalEl.textContent = visibleTotal;
      if (presEl) presEl.textContent = present;
      if (lateEl) lateEl.textContent = late;
      if (absEl) absEl.textContent = absent;

      const pPct = visibleTotal ? ((present / visibleTotal) * 100).toFixed(1) : "0.0";
      const lPct = visibleTotal ? ((late / visibleTotal) * 100).toFixed(1) : "0.0";
      const aPct = visibleTotal ? ((absent / visibleTotal) * 100).toFixed(1) : "0.0";

      const pNote = document.getElementById("presentPercentNote");
      const lNote = document.getElementById("latePercentNote");
      const aNote = document.getElementById("absentPercentNote");

      if (pNote) pNote.textContent = `${pPct}% Checked in on pitch`;
      if (lNote) lNote.textContent = `${lPct}% Late arrival today`;
      if (aNote) aNote.textContent = `${aPct}% Excused / MC updated`;
    }

    attendanceLogBody.addEventListener("click", function (event) {
      const btn = event.target.closest(".status-pill");
      if (!btn) return;

      btn.parentElement.querySelectorAll(".status-pill").forEach(function (pill) {
        pill.classList.remove("active-present", "active-late", "active-absent");
      });

      const choice = btn.textContent.trim();
      if (choice === "Present") btn.classList.add("active-present");
      else if (choice === "Late") btn.classList.add("active-late");
      else if (choice === "Absent") btn.classList.add("active-absent");

      updateOverviewCounts();
    });

    if (markAllBtn) {
      markAllBtn.addEventListener("click", function () {
        attendanceLogBody.querySelectorAll("tr").forEach(function (row) {
          if (row.style.display === "none") return;
          row.querySelectorAll(".status-pill").forEach(function (pill) {
            pill.classList.remove("active-present", "active-late", "active-absent");
            if (pill.textContent.trim() === "Present") pill.classList.add("active-present");
          });
        });
        updateOverviewCounts();
      });
    }

    function filterAttendanceRows() {
      const keyword = searchAttInput ? searchAttInput.value.trim().toLowerCase() : "";
      const squadValue = filterAttSquad ? filterAttSquad.value : "ALL";

      attendanceLogBody.querySelectorAll("tr").forEach(function (row) {
        const playerText = row.cells[1].textContent.toLowerCase();
        const rowSquad = row.cells[2].textContent.trim();
        const matchName = playerText.includes(keyword);
        const matchSquad = squadValue === "ALL" || rowSquad === squadValue;
        row.style.display = matchName && matchSquad ? "" : "none";
      });
      updateOverviewCounts();
    }

    if (searchAttInput) searchAttInput.addEventListener("input", filterAttendanceRows);
    if (filterAttSquad) filterAttSquad.addEventListener("change", filterAttendanceRows);

    if (saveSessionBtn && historyBody) {
      saveSessionBtn.addEventListener("click", function () {
        const dateVal = trainingDateInput ? trainingDateInput.value : "";
        if (!dateVal) {
          alert("Please select a Training Date before saving.");
          return;
        }
        const squadVal = filterAttSquad && filterAttSquad.value !== "ALL" ? filterAttSquad.value : "U10 & U12";
        const present = document.getElementById("presentCount").textContent;
        const late = document.getElementById("lateCount").textContent;
        const absent = document.getElementById("absentCount").textContent;
        const total = document.getElementById("totalSessionPlayers").textContent;

        const parsedDate = new Date(dateVal + "T00:00:00");
        const displayDate = parsedDate.toLocaleDateString("en-GB", { day: "2-digit", month: "short", year: "numeric" });
        const dayShort = parsedDate.toLocaleDateString("en-US", { weekday: "short" });

        const newRow = document.createElement("tr");
        newRow.innerHTML = `
          <td>1</td>
          <td>${displayDate} (${dayShort})</td>
          <td>${parsedDate.getFullYear()}</td>
          <td>${squadVal}</td>
          <td>${present}</td>
          <td>${late}</td>
          <td>${absent}</td>
          <td>${total}</td>
          <td>
            <a href="#" class="action-link edit-link">View / Edit</a> |
            <a href="#" class="action-link delete-link">Delete</a>
          </td>
        `;
        historyBody.insertBefore(newRow, historyBody.firstChild);
        Array.from(historyBody.rows).forEach((r, idx) => (r.cells[0].textContent = idx + 1));
        alert(`Attendance session for ${displayDate} (${squadVal}) has been saved!`);
      });
    }

    updateOverviewCounts();
  }


  /* -----------------------------------------------------------------------
     5. KHAS UNTUK: fitness.html (SIMPAN REKOD, PENAPIS & SEJARAH INDIVIDU)
     ----------------------------------------------------------------------- */
  const fitnessForm = document.getElementById("recordFitnessForm");
  const fitnessRecordsBody = document.getElementById("fitnessRecords");
  const toggleFitnessHeader = document.getElementById("toggleFitnessHeader");
  const toggleFitnessArrow = document.getElementById("toggleFitnessArrow");

  if (toggleFitnessHeader && fitnessForm) {
    toggleFitnessHeader.addEventListener("click", function () {
      const isHidden = fitnessForm.style.display === "none";
      fitnessForm.style.display = isHidden ? "block" : "none";
      if (toggleFitnessArrow) toggleFitnessArrow.innerHTML = isHidden ? "&#9660;" : "&#9654;";
    });
  }

  if (fitnessForm && fitnessRecordsBody) {
    fitnessForm.addEventListener("submit", function (e) {
      e.preventDefault();
      const player = document.getElementById("fitnessPlayerSelect").value;
      const sprint = parseFloat(document.getElementById("sprintInput").value);
      const stamina = parseInt(document.getElementById("staminaInput").value, 10);
      const agility = parseInt(document.getElementById("agilityInput").value, 10);

      const isHigh = sprint <= 5.0 && stamina >= 6 && agility >= 8;
      const statusLabel = isHigh ? "High Fitness" : "Good";
      const badgeClass = isHigh ? "badge-high" : "badge-good";
      const nextNo = fitnessRecordsBody.rows.length + 1;

      const row = document.createElement("tr");
      row.setAttribute("data-intake", "2026");
      row.setAttribute("data-squad", "U12");
      row.setAttribute("data-status", statusLabel);
      row.innerHTML = `
        <td>${nextNo}</td>
        <td>${player}</td>
        <td>U12</td>
        <td>2026</td>
        <td>${sprint.toFixed(2)} s</td>
        <td>${stamina} Laps</td>
        <td>${agility} / 10</td>
        <td><span class="badge-pill ${badgeClass}">${statusLabel}</span></td>
        <td><button type="button" class="action-link edit-link">Edit</button> | <button type="button" class="action-link delete-link">Delete</button></td>
      `;
      fitnessRecordsBody.appendChild(row);
      fitnessForm.reset();
    });

    // Penapis langsung (Search, Intake, Squad, Status)
    const searchFit = document.getElementById("searchFitnessPlayer");
    const intakeFit = document.getElementById("fitnessIntakeFilter");
    const squadFit = document.getElementById("fitnessSquadFilter");
    const statusFit = document.getElementById("fitnessStatusFilter");

    function filterFitnessTable() {
      const q = (searchFit ? searchFit.value : "").toLowerCase();
      const intakeVal = intakeFit ? intakeFit.value : "all";
      const squadVal = squadFit ? squadFit.value : "all";
      const statusVal = statusFit ? statusFit.value : "all";

      Array.from(fitnessRecordsBody.rows).forEach(function (tr) {
        const text = tr.cells[1].textContent.toLowerCase();
        const matchName = text.includes(q);
        const matchIntake = intakeVal === "all" || tr.dataset.intake === intakeVal;
        const matchSquad = squadVal === "all" || tr.dataset.squad === squadVal;
        const matchStatus = statusVal === "all" || tr.dataset.status === statusVal;
        tr.style.display = (matchName && matchIntake && matchSquad && matchStatus) ? "" : "none";
      });
    }

    [searchFit, intakeFit, squadFit, statusFit].forEach(function (el) {
      if (el) el.addEventListener("input", filterFitnessTable);
      if (el) el.addEventListener("change", filterFitnessTable);
    });

    // Butang Delete dalam jadual Fitness
    fitnessRecordsBody.addEventListener("click", function (e) {
      if (e.target.classList.contains("delete-link")) {
        const row = e.target.closest("tr");
        if (row && confirm("Remove this fitness record?")) row.remove();
      }
    });
  }

  // Tukar sejarah individu bila dropdown Selected Player berubah
  const historySelect = document.getElementById("historyPlayerSelect");
  const historyBody = document.getElementById("individualHistoryBody");
  const trendBadge = document.getElementById("playerTrendBadge");

  if (historySelect && historyBody) {
    const historyData = {
      alfarizqi: {
        trend: "&#128200; Overall Trend: Improving (-0.08s faster)",
        rows: [
          ["1", "29 Oct 2026", "4.82 s", "6 Laps", "8 / 10", "High Fitness", "badge-high", "Personal best sprint time"],
          ["2", "10 Sep 2026", "4.90 s", "6 Laps", "8 / 10", "High Fitness", "badge-high", "Consistent agility cone drill"],
          ["3", "02 Aug 2026", "5.10 s", "5 Laps", "7 / 10", "Good", "badge-good", "Baseline fitness assessment"]
        ]
      },
      aliyy: {
        trend: "&#128200; Overall Trend: Steady (+1 stamina lap)",
        rows: [
          ["1", "29 Oct 2026", "4.95 s", "6 Laps", "8 / 10", "High Fitness", "badge-high", "Strong endurance finish"],
          ["2", "10 Sep 2026", "5.02 s", "5 Laps", "8 / 10", "Good", "badge-good", "Good wing sprint recovery"]
        ]
      },
      riyadh: {
        trend: "&#128200; Overall Trend: Top Squad Benchmark",
        rows: [
          ["1", "29 Oct 2026", "4.75 s", "7 Laps", "9 / 10", "High Fitness", "badge-high", "Fastest 30m sprint in U12"],
          ["2", "10 Sep 2026", "4.80 s", "7 Laps", "9 / 10", "High Fitness", "badge-high", "Excellent stamina & agility"]
        ]
      }
    };

    historySelect.addEventListener("change", function () {
      const selected = historyData[this.value];
      if (!selected) return;
      if (trendBadge) trendBadge.innerHTML = selected.trend;
      historyBody.innerHTML = selected.rows.map(function (r) {
        return `<tr>
          <td>${r[0]}</td><td>${r[1]}</td><td>${r[2]}</td><td>${r[3]}</td><td>${r[4]}</td>
          <td><span class="badge-pill ${r[6]}">${r[5]}</span></td><td>${r[7]}</td>
        </tr>`;
      }).join("");
    });
  }


  /* ------------------------------------------------------------------------
     6. KHAS UNTUK: mssd-export.html (PENAPIS TAHUN/SKUAD & CETAK PDF RASMI)
     ------------------------------------------------------------------------ */
  const mssdYearSelect = document.getElementById("mssdYearSelect");
  const mssdSquadSelect = document.getElementById("mssdSquadSelect");
  const printMssdPdfBtn = document.getElementById("printMssdPdfBtn");
  const mssdRosterBody = document.getElementById("mssdRosterBody");

  if (mssdYearSelect && mssdSquadSelect && mssdRosterBody) {
    const u12DefaultRows = mssdRosterBody.innerHTML;

    const u10ArchiveRows = `
      <tr><td>1</td><td><strong>ADAM HARITH BIN ZULKIFLI</strong></td><td>160412-06-3311</td><td>U10</td><td>Striker</td><td><strong>92%</strong></td><td><strong>Qualified</strong></td></tr>
      <tr><td>2</td><td><strong>AIDIL ZAFUAN BIN ROSLAN</strong></td><td>160819-06-4421</td><td>U10</td><td>Goalkeeper</td><td><strong>96%</strong></td><td><strong>Qualified</strong></td></tr>
      <tr><td>3</td><td><strong>DANISH HAKIMI BIN FAIZAL</strong></td><td>160225-06-1189</td><td>U10</td><td>Centre Midfielder</td><td><strong>89%</strong></td><td><strong>Qualified</strong></td></tr>
      <tr><td>4</td><td><strong>IRFAN SYAHMI BIN KAMARUL</strong></td><td>161103-06-7745</td><td>U10</td><td>Left Back</td><td><strong>84%</strong></td><td><strong>Qualified</strong></td></tr>
      <tr><td>5</td><td><strong>MUHAMMAD RAYYAN BIN HAFIZ</strong></td><td>160714-06-5523</td><td>U10</td><td>Right Wing</td><td><strong>90%</strong></td><td><strong>Qualified</strong></td></tr>
      <tr><td>6</td><td><strong>ZARIF IMAN BIN SHAHRUL</strong></td><td>160930-06-2297</td><td>U10</td><td>Centre Back</td><td><strong>88%</strong></td><td><strong>Qualified</strong></td></tr>
    `;

    function updateMssdPreview() {
      const year = mssdYearSelect.value;
      const squad = mssdSquadSelect.value;
      const categoryLabel = squad === "U12" ? "Bawah 12 Tahun Lelaki" : "Bawah 10 Tahun Lelaki";

      document.getElementById("mssdRefCode").textContent = `Nombor Rujukan: MSSD-KTN/${year}/${squad}-01`;
      document.getElementById("mssdFormMainTitle").textContent = `BORANG PENDAFTARAN PEMAIN KEJOHANAN BOLA SEPAK MSSD KUANTAN ${year}`;
      document.getElementById("mssdFormCategorySub").textContent = `Kategori: ${categoryLabel}`;

      if (squad === "U12") {
        mssdRosterBody.innerHTML = u12DefaultRows;
        document.getElementById("mssdQuotaBadge").textContent = "12 / 18 Squad Quota Filled";
        document.getElementById("mssdEndorsementText").innerHTML =
          `Saya mengesahkan bahawa 12 pemain di atas telah memenuhi syarat kelayakan minimum kehadiran (&ge; 75%) dan lulus saringan fizikal MSSD Kuantan ${year}.`;
      } else {
        mssdRosterBody.innerHTML = u10ArchiveRows;
        document.getElementById("mssdQuotaBadge").textContent = "6 / 18 Squad Quota Filled";
        document.getElementById("mssdEndorsementText").innerHTML =
          `Saya mengesahkan bahawa 6 pemain di atas telah memenuhi syarat kelayakan minimum kehadiran (&ge; 75%) dan lulus saringan fizikal MSSD Kuantan ${year}.`;
      }
    }

    mssdYearSelect.addEventListener("change", updateMssdPreview);
    mssdSquadSelect.addEventListener("change", updateMssdPreview);
  }

  if (printMssdPdfBtn) {
    printMssdPdfBtn.addEventListener("click", function () {
      window.print();
    });
  }


/* ------------------------------------------------------------------------
   7. KHAS UNTUK: parentdashboard.html (1 Anak vs >1 Anak Dropdown & PDF)
   ------------------------------------------------------------------------ */
  const singleChildPill = document.getElementById("singleChildPill");
  const multiChildPillWrap = document.getElementById("multiChildPillWrap");
  const childDropdown = document.getElementById("parentChildSelect");
  const downloadChildPdfBtn = document.getElementById("downloadPdfBtn");

  if (singleChildPill || childDropdown) {
    // Pangkalan data simulasi akaun Parent & anak-anak mereka (1:M relationship)
    const parentAccounts = {
      // Akaun 1: Mempunyai 1 orang anak sahaja (Pn. Siti Sarah)
      "parent@email.com": {
        parentName: "Pn. Siti Sarah",
        children: [
          {
            id: "alfarizqi",
            name: "Alfarizqi Rafif bin Ahmad Refendi",
            squadPos: "U12 Squad • Defensive Midfielder",
            attendance: "94%",
            attDetail: "15 Present • 1 Late • 0 Absent",
            sprint: "4.82 s",
            stamina: "6 Laps",
            eligibility: "Eligible",
            coachRemark: "Alfarizqi demonstrates consistent effort and good stamina during pitch drills."
          }
        ]
      },
      // Akaun 2: Mempunyai lebih daripada 1 orang anak (Pn. Amalina Salbah)
      "amalina@email.com": {
        parentName: "Pn. Amalina Salbah",
        children: [
          {
            id: "riyadh",
            name: "Riyadh Hafizh bin Fikri",
            squadPos: "U12 Squad • Right Back",
            attendance: "100%",
            attDetail: "16 Present • 0 Late • 0 Absent",
            sprint: "4.75 s",
            stamina: "7 Laps",
            eligibility: "Eligible",
            coachRemark: "Riyadh demonstrates outstanding consistency and speed on the right flank during pitch drills."
          },
          {
            id: "rayyan_adik",
            name: "Rizqi Hakimi bin Fikri",
            squadPos: "U10 Squad • Left Wing",
            attendance: "88%",
            attDetail: "14 Present • 2 Late • 0 Absent",
            sprint: "5.10 s",
            stamina: "5 Laps",
            eligibility: "Eligible",
            coachRemark: "Rizqi shows strong dribbling agility and good teamwork in U10 small-sided games."
          }
        ]
      }
    };

    // Fungsi untuk kemas kini semua kad dalam Parent Dashboard mengikut anak yang dipilih
    function loadChildDashboard(child) {
      const squadPill = document.getElementById("parentSquadPill");
      const attStat = document.getElementById("parentAttStat");
      const attSub = document.getElementById("parentAttSub");
      const sprintStat = document.getElementById("parentSprintStat");
      const staminaStat = document.getElementById("parentStaminaStat");
      const remarkText = document.getElementById("parentCoachRemark");

      if (squadPill) squadPill.textContent = child.squadPos;
      if (attStat) attStat.textContent = child.attendance;
      if (attSub) attSub.textContent = child.attDetail;
      if (sprintStat) sprintStat.textContent = child.sprint;
      if (staminaStat) staminaStat.textContent = child.stamina;
      if (remarkText) remarkText.textContent = child.coachRemark;
    }

    // Ambil akaun parent berdasarkan email login (lalai: parent@email.com jika dibuka terus)
    const savedEmail = sessionStorage.getItem("loggedInParentEmail") || "parent@email.com";
    const currentParent = parentAccounts[savedEmail] || parentAccounts["parent@email.com"];

    // Paparkan nama ibu/bapa di baris bawah header
    const parentMetaEl = document.getElementById("parentHeaderMeta");
    if (parentMetaEl) {
      parentMetaEl.innerHTML = `Parent: ${currentParent.parentName} &bull; Academic Session ${today.getFullYear()}`;
    }

    // Semak bilangan anak: 1 anak -> pil biasa | >1 anak -> pil dropdown
    if (currentParent.children.length === 1) {
      const onlyChild = currentParent.children[0];
      if (singleChildPill) {
        singleChildPill.style.display = "inline-block";
        singleChildPill.textContent = `Player: ${onlyChild.name}`;
      }
      if (multiChildPillWrap) multiChildPillWrap.style.display = "none";
      loadChildDashboard(onlyChild);
    } else if (currentParent.children.length > 1) {
      if (singleChildPill) singleChildPill.style.display = "none";
      if (multiChildPillWrap) multiChildPillWrap.style.display = "inline-flex";

      if (childDropdown) {
        childDropdown.innerHTML = "";
        currentParent.children.forEach(function (child, idx) {
          const opt = document.createElement("option");
          opt.value = idx;
          opt.textContent = child.name;
          childDropdown.appendChild(opt);
        });

        // Papar data anak pertama secara lalai
        loadChildDashboard(currentParent.children[0]);

        // Tukar data papan pemuka setiap kali parent pilih anak lain
        childDropdown.addEventListener("change", function () {
          const selectedChild = currentParent.children[parseInt(this.value, 10)];
          if (selectedChild) loadChildDashboard(selectedChild);
        });
      }
    }

    if (downloadChildPdfBtn) {
      downloadChildPdfBtn.addEventListener("click", function () {
        window.print();
      });
    }
  }

});