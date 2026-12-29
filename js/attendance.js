
document.addEventListener("DOMContentLoaded", function () {
  // 1. Paparkan tarikh semasa di header & set tarikh hari ini dalam input Training Date
  const sessionDateEl = document.getElementById("liveSessionDate");
  const trainingDateInput = document.getElementById("sessionDate");
  const today = new Date();

  if (sessionDateEl) {
    const formattedDate = today.toLocaleDateString("en-MY", {
      weekday: "long",
      day: "numeric",
      month: "long",
      year: "numeric"
    });
    sessionDateEl.innerHTML = `Academic Session ${today.getFullYear()} &bull; ${formattedDate}`;
  }

  if (trainingDateInput && !trainingDateInput.value) {
    const localDate = new Date(today.getTime() - today.getTimezoneOffset() * 60000);
    trainingDateInput.value = localDate.toISOString().split("T")[0];
  }

  // Ambil elemen utama dalam halaman Attendance
  const logBody = document.getElementById("attendanceLogBody");
  const historyBody = document.getElementById("sessionHistoryBody");
  const searchInput = document.getElementById("searchPlayer");
  const filterSquad = document.getElementById("filterSquad");
  const markAllBtn = document.getElementById("markAllPresentBtn");
  const saveSessionBtn = document.getElementById("saveSessionBtn");

  const historyIntake = document.getElementById("historyIntake");
  const historySquad = document.getElementById("historySquad");

  const prevLogBtn = document.getElementById("prevLogBtn");
  const nextLogBtn = document.getElementById("nextLogBtn");

  let currentPage = 1;
  const rowsPerPage = 10;
  let editingSessionId = null;

  // Simpan rekod attendance dalam localStorage
  let savedSessions = JSON.parse(localStorage.getItem("grassrootsAttendance")) || [];

  // 2. Fungsi mengira & mengemas kini 4 kotak Attendance Overview secara langsung
  function updateOverviewCounts() {
    const rows = logBody.querySelectorAll("tr");
    let visibleTotal = 0;
    let present = 0;
    let late = 0;
    let absent = 0;

    rows.forEach(function (row) {
      if (row.style.display === "none") return;

      visibleTotal++;

      if (row.querySelector(".active-present")) {
        present++;
      } else if (row.querySelector(".active-late")) {
        late++;
      } else if (row.querySelector(".active-absent")) {
        absent++;
      }
    });

    // Papar angka pada 4 kotak statistik atas
    document.getElementById("totalSessionPlayers").textContent = visibleTotal;
    document.getElementById("presentCount").textContent = present;
    document.getElementById("lateCount").textContent = late;
    document.getElementById("absentCount").textContent = absent;

    // Kira peratusan untuk nota kecil di bawah setiap angka
    const pPct = visibleTotal ? ((present / visibleTotal) * 100).toFixed(1) : "0.0";
    const lPct = visibleTotal ? ((late / visibleTotal) * 100).toFixed(1) : "0.0";
    const aPct = visibleTotal ? ((absent / visibleTotal) * 100).toFixed(1) : "0.0";

    document.getElementById("presentPercentNote").textContent = `${pPct}% Checked in on pitch`;
    document.getElementById("latePercentNote").textContent = `${lPct}% Late arrival today`;
    document.getElementById("absentPercentNote").textContent = `${aPct}% Excused / MC updated`;
  }

  // 3. Kawal klik pada pil status (Present / Late / Absent) dalam setiap baris jadual
  logBody.addEventListener("click", function (event) {
    const btn = event.target.closest(".status-pill");
    if (!btn) return;

    const pillGroup = btn.parentElement;
    const allPills = pillGroup.querySelectorAll(".status-pill");

    // Buang kelas aktif lama pada ketiga-tiga pil
    allPills.forEach(function (pill) {
      pill.classList.remove("active-present", "active-late", "active-absent");
    });

    // Aktifkan warna pil mengikut pilihan yang ditekan
    const choice = btn.textContent.trim();

    if (choice === "Present") {
      btn.classList.add("active-present");
    } else if (choice === "Late") {
      btn.classList.add("active-late");
    } else if (choice === "Absent") {
      btn.classList.add("active-absent");
    }

    updateOverviewCounts();
  });

  // 4. Butang "Mark All Present" (tandakan semua pemain yang dipaparkan sebagai Present)
  markAllBtn.addEventListener("click", function () {
    const rows = logBody.querySelectorAll("tr");

    rows.forEach(function (row) {
      if (row.style.display === "none") return;

      const pills = row.querySelectorAll(".status-pill");

      pills.forEach(function (pill) {
        pill.classList.remove("active-present", "active-late", "active-absent");

        if (pill.textContent.trim() === "Present") {
          pill.classList.add("active-present");
        }
      });
    });

    updateOverviewCounts();
  });

  // 5. Penapis Carian Nama & Kategori Skuad (U10 / U12)
  function filterAttendanceRows() {
    const keyword = searchInput.value.trim().toLowerCase();
    const squadValue = filterSquad.value;
    const rows = logBody.querySelectorAll("tr");

    rows.forEach(function (row) {
      const playerText = row.cells[1].textContent.toLowerCase();
      const rowSquad = row.cells[2].textContent.trim();

      const matchName = playerText.includes(keyword);
      const matchSquad = squadValue === "ALL" || rowSquad === squadValue;

      row.style.display = matchName && matchSquad ? "" : "none";
    });

    updateOverviewCounts();
  }

  searchInput.addEventListener("input", function () {
    currentPage = 1;
    filterAttendanceRows();
  });

  filterSquad.addEventListener("change", function () {
    currentPage = 1;
    filterAttendanceRows();
  });

  // 6. Butang "Save Attendance Session" (simpan rekod ke jadual sejarah)
  saveSessionBtn.addEventListener("click", function () {
    const dateVal = trainingDateInput.value;

    if (!dateVal) {
      alert("Please select a Training Date before saving.");
      return;
    }

    const squadVal = filterSquad.value === "ALL" ? "U10 & U12" : filterSquad.value;

    const parsedDate = new Date(dateVal + "T00:00:00");

    const displayDate = parsedDate.toLocaleDateString("en-GB", {
      day: "2-digit",
      month: "short",
      year: "numeric"
    });

    const dayShort = parsedDate.toLocaleDateString("en-US", {
      weekday: "short"
    });

    // Ambil data setiap pemain termasuk status dan remarks
    const playerRecords = [];

    const rows = logBody.querySelectorAll("tr");

    rows.forEach(function (row) {
      const squad = row.cells[2].textContent.trim();

      if (squadVal !== "U10 & U12" && squad !== squadVal) return;

      let status = "Present";

      if (row.querySelector(".active-late")) {
        status = "Late";
      } else if (row.querySelector(".active-absent")) {
        status = "Absent";
      }

      playerRecords.push({
        name: row.cells[1].textContent.trim(),
        squad: squad,
        status: status,
        remarks: row.querySelector(".remarks-input").value,
        attendanceRate: row.querySelector(".att-rate-text").textContent
      });
    });

    const present = playerRecords.filter(p => p.status === "Present").length;
    const late = playerRecords.filter(p => p.status === "Late").length;
    const absent = playerRecords.filter(p => p.status === "Absent").length;
    const total = playerRecords.length;

    // Cipta objek rekod sesi
    const sessionRecord = {
      id: editingSessionId || Date.now(),
      date: dateVal,
      displayDate: `${displayDate} (${dayShort})`,
      intake: parsedDate.getFullYear(),
      squad: squadVal,
      present: present,
      late: late,
      absent: absent,
      total: total,
      players: playerRecords
    };

    if (editingSessionId !== null) {
      const index = savedSessions.findIndex(function (session) {
        return session.id === editingSessionId;
      });

      if (index !== -1) {
        savedSessions[index] = sessionRecord;
      }

      editingSessionId = null;
      saveSessionBtn.textContent = "Save Attendance Session";
    } else {
      savedSessions.unshift(sessionRecord);
    }

    // Simpan data ke localStorage
    localStorage.setItem("grassrootsAttendance", JSON.stringify(savedSessions));

    // Kemas kini jadual sejarah
    displayHistory();

    alert(`Attendance session for ${displayDate} (${squadVal}) has been saved!`);
  });

  // 7. Kawal klik View / Edit dan Delete pada jadual sejarah sesi
  historyBody.addEventListener("click", function (event) {
    const target = event.target;

    if (!target.classList.contains("action-link")) return;

    event.preventDefault();

    const row = target.closest("tr");
    const sessionId = Number(row.dataset.sessionId);

    const sessionRecord = savedSessions.find(function (session) {
      return session.id === sessionId;
    });

    const sessionLabel = row.cells[1].textContent;

    if (target.classList.contains("delete-link")) {
      if (confirm(`Delete saved attendance record for ${sessionLabel}?`)) {
        savedSessions = savedSessions.filter(function (session) {
          return session.id !== sessionId;
        });

        localStorage.setItem("grassrootsAttendance", JSON.stringify(savedSessions));

        displayHistory();
      }
    } else if (target.classList.contains("edit-link")) {
      if (!sessionRecord) {
        alert("This is an example record. No saved player details are available to edit.");
        return;
      }

      // Pulihkan tarikh sesi
      trainingDateInput.value = sessionRecord.date;

      // Pulihkan pilihan squad
      filterSquad.value = sessionRecord.squad === "U10 & U12" ? "ALL" : sessionRecord.squad;

      searchInput.value = "";

      // Pulihkan status dan remarks pemain
      const playerRows = logBody.querySelectorAll("tr");

      playerRows.forEach(function (playerRow) {
        const playerName = playerRow.cells[1].textContent.trim();

        const savedPlayer = sessionRecord.players.find(function (player) {
          return player.name === playerName;
        });

        if (savedPlayer) {
          const pills = playerRow.querySelectorAll(".status-pill");

          pills.forEach(function (pill) {
            pill.classList.remove("active-present", "active-late", "active-absent");

            if (pill.textContent.trim() === savedPlayer.status) {
              pill.classList.add("active-" + savedPlayer.status.toLowerCase());
            }
          });

          playerRow.querySelector(".remarks-input").value = savedPlayer.remarks;
        }
      });

      editingSessionId = sessionId;
      saveSessionBtn.textContent = "Update Attendance Session";

      filterAttendanceRows();
      updateOverviewCounts();

      alert(`Loaded attendance log for ${sessionLabel}. You can now update player statuses above.`);

      window.scrollTo({
        top: 0,
        behavior: "smooth"
      });
    }
  });

  // 8. Paparkan rekod sejarah attendance
  function displayHistory() {
    const intakeValue = historyIntake.value;
    const squadValue = historySquad.value;

    const filteredSessions = savedSessions.filter(function (session) {
      const matchIntake = intakeValue === "ALL" || String(session.intake) === intakeValue;

      const matchSquad = squadValue === "ALL" ||
        session.squad === squadValue ||
        session.squad === "U10 & U12";

      return matchIntake && matchSquad;
    });

    historyBody.innerHTML = "";

    filteredSessions.forEach(function (session, index) {
      const newRow = document.createElement("tr");

      newRow.dataset.sessionId = session.id;

      newRow.innerHTML = `
        <td>${index + 1}</td>
        <td>${session.displayDate}</td>
        <td>${session.intake}</td>
        <td>${session.squad}</td>
        <td>${session.present}</td>
        <td>${session.late}</td>
        <td>${session.absent}</td>
        <td>${session.total}</td>
        <td>
          <a href="#" class="action-link edit-link">View / Edit</a> |
          <a href="#" class="action-link delete-link">Delete</a>
        </td>
      `;

      historyBody.appendChild(newRow);
    });

    // Rekod contoh asal dikekalkan jika belum ada rekod yang disimpan
    if (savedSessions.length === 0) {
      historyBody.querySelectorAll("tr").forEach(function (row) {
        row.dataset.sessionId = "";
      });
    }
  }

  // 9. History Filter
  historyIntake.addEventListener("change", displayHistory);
  historySquad.addEventListener("change", displayHistory);

  // 10. Pagination untuk jadual pemain
  function updatePagination() {
    const rows = Array.from(logBody.querySelectorAll("tr"));

    const filteredRows = rows.filter(function (row) {
      return row.style.display !== "none";
    });

    const totalPages = Math.max(1, Math.ceil(filteredRows.length / rowsPerPage));

    if (currentPage > totalPages) {
      currentPage = totalPages;
    }

    filteredRows.forEach(function (row, index) {
      const start = (currentPage - 1) * rowsPerPage;
      const end = start + rowsPerPage;

      row.style.display = index >= start && index < end ? "" : "none";
    });

    prevLogBtn.disabled = currentPage === 1;
    nextLogBtn.disabled = currentPage === totalPages;

    updateOverviewCounts();
  }

  prevLogBtn.addEventListener("click", function () {
    if (currentPage > 1) {
      currentPage--;
      updatePagination();
    }
  });

  nextLogBtn.addEventListener("click", function () {
    currentPage++;
    updatePagination();
  });

  // Jalankan kiraan awal semasa halaman mula dibuka
  // Paparkan rekod yang pernah disimpan
  displayHistory();

  // Paparkan pagination jika jumlah pemain melebihi 10
  updatePagination();
});
