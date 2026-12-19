/* =========================================================
   GRASSROOTS FOOTY - PLAYERS PAGE SCRIPT (players.js)
   handle senarai pemain, search & filter secara live, tambah
   pemain baharu dan bawa user ke page Fitness bila klik nama.
   ========================================================= */

// Data contoh pemain (selari dengan skrin Attendance, Fitness & MSSD)
let playersData = [
  {
    name: "Alfarizqi Rafif bin Ahmad Refendi",
    mykid: "142301-06-0123",
    squad: "U12",
    intake: "2026",
    position: "Defensive Midfielder",
    contact: "019-8372954 (father)",
    att: 94,
    status: "Active"
  },
  {
    name: "Aliyy Aisy Anaqi bin Mohd Azmil",
    mykid: "151906-06-0495",
    squad: "U12",
    intake: "2026",
    position: "Right Wing",
    contact: "011-2955492 (father)",
    att: 91,
    status: "Active"
  },
  {
    name: "Muhammad Aqil Fayyadh bin Mohd Nassri",
    mykid: "140808-06-5481",
    squad: "U12",
    intake: "2026",
    position: "Right Wing",
    contact: "019-3503053 (father)",
    att: 88,
    status: "Active"
  },
  {
    name: "Muhammad Aryan Harraz bin Mohd Hafiz",
    mykid: "142110-06-1423",
    squad: "U12",
    intake: "2026",
    position: "Centre Back",
    contact: "017-3535294 (mother)",
    att: 85,
    status: "Active"
  },
  {
    name: "Muhammad Rayyan Rizqi bin Abdul Rahim",
    mykid: "140109-06-9011",
    squad: "U12",
    intake: "2026",
    position: "Forwards",
    contact: "014-3829148 (mother)",
    att: 72,
    status: "Injured"
  },
  {
    name: "Riyadh Hafizh bin Fikri",
    mykid: "142211-06-5739",
    squad: "U12",
    intake: "2026",
    position: "Right Back",
    contact: "012-3218395 (mother)",
    att: 100,
    status: "Active"
  }
];

// Ambil elemen penting dari HTML
const tableBody = document.getElementById("playerTableBody");
const searchInput = document.getElementById("searchInput");
const filterSquad = document.getElementById("filterSquad");
const filterIntake = document.getElementById("filterIntake");
const sortBy = document.getElementById("sortBy");

// Fungsi utama untuk lukis semula baris jadual mengikut carian & penapis
function renderTable() {
  const keyword = searchInput.value.toLowerCase();
  const squadVal = filterSquad.value;
  const intakeVal = filterIntake.value;
  const sortVal = sortBy.value;

  // 1. Tapis data ikut search box, squad, dan intake
  let filtered = playersData.filter(player => {
    const matchText =
      player.name.toLowerCase().includes(keyword) ||
      player.mykid.includes(keyword);
    const matchSquad = squadVal === "ALL" || player.squad === squadVal;
    const matchIntake = intakeVal === "ALL" || player.intake === intakeVal;
    return matchText && matchSquad && matchIntake;
  });

  // 2. Susun ikut pilihan Sort By
  if (sortVal === "AZ") {
    filtered.sort((a, b) => a.name.localeCompare(b.name));
  } else if (sortVal === "ZA") {
    filtered.sort((a, b) => b.name.localeCompare(a.name));
  } else if (sortVal === "ATT") {
    filtered.sort((a, b) => b.att - a.att);
  }

  // 3. Masukkan baris ke dalam <tbody>
  tableBody.innerHTML = "";
  filtered.forEach((player, index) => {
    const attClass = player.att >= 75 ? "att-high" : "att-low";
    const statusClass = player.status === "Active" ? "status-active" : "status-injured";

    // Bila klik nama pemain, simpan nama dalam URL & terus buka page fitness.html
    const fitnessUrl = `fitness.html?player=${encodeURIComponent(player.name)}`;

    const row = `
      <tr>
        <td>${index + 1}</td>
        <td><a href="${fitnessUrl}" class="player-link">${player.name}</a></td>
        <td>${player.mykid}</td>
        <td>${player.squad}</td>
        <td>${player.intake}</td>
        <td>${player.position}</td>
        <td>${player.contact}</td>
        <td class="${attClass}">${player.att}%</td>
        <td class="${statusClass}">${player.status}</td>
        <td>
          <button class="action-link" onclick="viewPlayer('${player.name}')">View</button> |
          <button class="action-link" onclick="editPlayer('${player.name}')">Edit</button>
        </td>
      </tr>
    `;
    tableBody.innerHTML += row;
  });
}

// Buka atau tutup borang Register New Player bila klik tajuk kad
const toggleHeader = document.getElementById("toggleRegisterHeader");
const registerForm = document.getElementById("registerPlayerForm");
const toggleArrow = document.getElementById("toggleArrow");

toggleHeader.addEventListener("click", () => {
  const isHidden = registerForm.style.display === "none";
  registerForm.style.display = isHidden ? "block" : "none";
  toggleArrow.innerHTML = isHidden ? "&#9660;" : "&#9654;";
});

// Tambah pemain baharu ke dalam jadual bila klik butang Register
registerForm.addEventListener("submit", function (e) {
  e.preventDefault(); // Halang page daripada refresh

  const newPlayer = {
    name: document.getElementById("playerName").value.trim(),
    mykid: document.getElementById("myKidNo").value.trim(),
    squad: document.querySelector('input[name="squadCategory"]:checked').value,
    intake: document.querySelector('input[name="intakeYear"]:checked').value,
    position: document.getElementById("positionSelect").value,
    contact: document.getElementById("guardianPhone").value.trim(),
    att: 100, // Pemain baharu mula dengan 100% kehadiran
    status: "Active"
  };

  playersData.push(newPlayer);
  renderTable();
  registerForm.reset();
  alert(`Player "${newPlayer.name}" has been registered successfully!`);
});

// Contoh fungsi ringkas untuk butang View & Edit
function viewPlayer(name) {
  alert("Viewing full profile for: " + name);
}

function editPlayer(name) {
  alert("Edit mode enabled for: " + name);
}

// Jalankan penapis setiap kali user menaip atau tukar dropdown
searchInput.addEventListener("input", renderTable);
filterSquad.addEventListener("change", renderTable);
filterIntake.addEventListener("change", renderTable);
sortBy.addEventListener("change", renderTable);

// Papar jadual kali pertama bila page dibuka
renderTable();


// Papar sesi akademik & tarikh sebenar hari ini secara automatik
function updateLiveSessionDate() {
  const dateElement = document.getElementById("liveSessionDate");
  if (!dateElement) return;

  const today = new Date();
  const currentYear = today.getFullYear();

  // Formatkan tarikh jadi contoh: "Saturday, 19 December 2026"
  const formattedDate = today.toLocaleDateString("en-GB", {
    weekday: "long",
    day: "numeric",
    month: "long",
    year: "numeric"
  });

  dateElement.innerHTML = `Academic Session ${currentYear} &bull; ${formattedDate}`;
}

// Terus jalankan sebaik sahaja halaman dibuka
updateLiveSessionDate();