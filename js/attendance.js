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
    trainingDateInput.value = today.toISOString().split("T")[0];
  }

  // Ambil elemen utama dalam halaman Attendance
  const logBody = document.getElementById("attendanceLogBody");
  const historyBody = document.getElementById("sessionHistoryBody");
  const searchInput = document.getElementById("searchPlayer");
  const filterSquad = document.getElementById("filterSquad");
  const markAllBtn = document.getElementById("markAllPresentBtn");
  const saveSessionBtn = document.getElementById("saveSessionBtn");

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

  searchInput.addEventListener("input", filterAttendanceRows);
  filterSquad.addEventListener("change", filterAttendanceRows);

  // 6. Butang "Save Attendance Session" (tambah rekod baharu ke jadual sejarah di bawah)
  saveSessionBtn.addEventListener("click", function () {
    const dateVal = trainingDateInput.value;
    if (!dateVal) {
      alert("Please select a Training Date before saving.");
      return;
    }

    const squadVal = filterSquad.value === "ALL" ? "U10 & U12" : filterSquad.value;
    const present = document.getElementById("presentCount").textContent;
    const late = document.getElementById("lateCount").textContent;
    const absent = document.getElementById("absentCount").textContent;
    const total = document.getElementById("totalSessionPlayers").textContent;

    // Formatkan tarikh jadi lebih kemas (contoh: 26 Dec 2026 (Sat))
    const parsedDate = new Date(dateVal + "T00:00:00");
    const displayDate = parsedDate.toLocaleDateString("en-GB", {
      day: "2-digit",
      month: "short",
      year: "numeric"
    });
    const dayShort = parsedDate.toLocaleDateString("en-US", { weekday: "short" });

    // Cipta baris baharu di bahagian paling atas jadual Saved Attendance Session History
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

    // Kemas kini nombor turutan baris dalam sejarah
    Array.from(historyBody.rows).forEach(function (r, idx) {
      r.cells[0].textContent = idx + 1;
    });

    alert(`Attendance session for ${displayDate} (${squadVal}) has been saved!`);
  });

  // 7. Kawal klik View / Edit dan Delete pada jadual sejarah sesi
  historyBody.addEventListener("click", function (event) {
    const target = event.target;
    if (!target.classList.contains("action-link")) return;
    event.preventDefault();

    const row = target.closest("tr");
    const sessionLabel = row.cells[1].textContent;

    if (target.classList.contains("delete-link")) {
      if (confirm(`Delete saved attendance record for ${sessionLabel}?`)) {
        row.remove();
        Array.from(historyBody.rows).forEach(function (r, idx) {
          r.cells[0].textContent = idx + 1;
        });
      }
    } else if (target.classList.contains("edit-link")) {
      alert(`Loaded attendance log for ${sessionLabel}. You can now update player statuses above.`);
      window.scrollTo({ top: 0, behavior: "smooth" });
    }
  });

  // Jalankan kiraan awal semasa halaman mula dibuka
  updateOverviewCounts();
});