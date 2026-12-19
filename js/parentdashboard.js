/* =========================================================
   GRASSROOTS FOOTY - PARENT PORTAL SCRIPT (parentdashboard.js)
   Kemas kini tarikh semasa, lukis 3 graf perkembangan anak
   secara automatik, dan aktifkan butang Download PDF.
   ========================================================= */

// Data profil & penilaian kecergasan anak (Alfarizqi Rafif)
const childProfile = {
  parentName: "Pn. Siti Sarah",
  playerName: "Alfarizqi Rafif bin Ahmad Refendi",
  squad: "U12 Squad",
  position: "Defensive Midfielder",
  attendance: "94%",
  breakdown: "15 Present • 1 Late • 0 Absent",
  sprintBest: "4.82 s",
  staminaBest: "6 Laps",
  mssdStatus: "Eligible",
  coachRemark: "Alfarizqi demonstrates consistent effort and good stamina during pitch drills.",
  assessments: [
    {
      title: "30m Sprint Progression",
      badge: "-0.28s Faster",
      cardClass: "chart-blue",
      titleClass: "chart-title-blue",
      strokeColor: "#0369a1",
      dates: ["02 Aug", "18 Sep", "29 Oct"],
      labels: ["5.10s", "4.95s", "4.82s"],
      // Koordinat Y dalam SVG (makin laju = garis turun ke bawah)
      yPoints: [26, 36, 45]
    },
    {
      title: "Field Stamina Progression",
      badge: "+1 Lap Gain",
      cardClass: "chart-yellow",
      titleClass: "chart-title-yellow",
      strokeColor: "#b45309",
      dates: ["02 Aug", "18 Sep", "29 Oct"],
      labels: ["5 Laps", "6 Laps", "6 Laps"],
      // Koordinat Y dalam SVG (stamina naik dari 5 ke 6 laps)
      yPoints: [46, 26, 26]
    },
    {
      title: "Agility Score Progression",
      badge: "+1.0 Pt Gain",
      cardClass: "chart-green",
      titleClass: "chart-title-green",
      strokeColor: "#14532d",
      dates: ["02 Aug", "18 Sep", "29 Oct"],
      labels: ["7 / 10", "8 / 10", "8 / 10"],
      // Koordinat Y dalam SVG (agility naik dari 7/10 ke 8/10)
      yPoints: [46, 26, 26]
    }
  ]
};

// 1. Papar nama ibu bapa + tahun & tarikh semasa secara automatik
function updateParentHeaderDate() {
  const sessionEl = document.getElementById("parentSessionDate");
  if (!sessionEl) return;

  const today = new Date();
  const year = today.getFullYear();
  const formattedDate = today.toLocaleDateString("en-GB", {
    weekday: "long",
    day: "numeric",
    month: "long",
    year: "numeric"
  });

  sessionEl.innerHTML = `Parent: ${childProfile.parentName} &bull; Academic Session ${year} &bull; ${formattedDate}`;
}

// 2. Lukis 3 graf perkembangan anak menggunakan SVG ringan
function renderProgressionCharts() {
  const container = document.getElementById("progressionChartsContainer");
  if (!container) return;

  const xPoints = [70, 260, 450]; // Kedudukan mendatar untuk 3 tarikh
  container.innerHTML = "";

  childProfile.assessments.forEach(item => {
    const [x1, x2, x3] = xPoints;
    const [y1, y2, y3] = item.yPoints;

    const cardHTML = `
      <div class="chart-card ${item.cardClass}">
        <div class="chart-top">
          <span class="${item.titleClass}">${item.title}</span>
          <span class="chart-badge" style="color: ${item.strokeColor};">${item.badge}</span>
        </div>

        <svg viewBox="0 0 520 82" class="chart-svg">
          <!-- Garis dasar paksi-X -->
          <line x1="30" y1="60" x2="490" y2="60" stroke="#cbd5e1" stroke-width="1" />

          <!-- Garis putus-putus sambungkan 3 titik -->
          <polyline
            fill="none"
            stroke="${item.strokeColor}"
            stroke-width="2"
            stroke-dasharray="4,4"
            points="${x1},${y1} ${x2},${y2} ${x3},${y3}"
          />

          <!-- Titik 1 & Label -->
          <circle cx="${x1}" cy="${y1}" r="4" fill="#ffffff" stroke="${item.strokeColor}" stroke-width="2" />
          <text x="${x1}" y="${y1 - 9}" text-anchor="middle" font-size="10" fill="#334155">${item.labels[0]}</text>
          <text x="${x1}" y="76" text-anchor="middle" font-size="11" font-weight="700" fill="${item.strokeColor}">${item.dates[0]}</text>

          <!-- Titik 2 & Label -->
          <circle cx="${x2}" cy="${y2}" r="4" fill="#ffffff" stroke="${item.strokeColor}" stroke-width="2" />
          <text x="${x2}" y="${y2 - 9}" text-anchor="middle" font-size="10" fill="#334155">${item.labels[1]}</text>
          <text x="${x2}" y="76" text-anchor="middle" font-size="11" font-weight="700" fill="${item.strokeColor}">${item.dates[1]}</text>

          <!-- Titik 3 (Terkini - diisi penuh) & Label -->
          <circle cx="${x3}" cy="${y3}" r="4.5" fill="${item.strokeColor}" />
          <text x="${x3}" y="${y3 - 9}" text-anchor="middle" font-size="10" font-weight="700" fill="${item.strokeColor}">${item.labels[2]}</text>
          <text x="${x3}" y="76" text-anchor="middle" font-size="11" font-weight="700" fill="${item.strokeColor}">${item.dates[2]}</text>
        </svg>
      </div>
    `;

    container.innerHTML += cardHTML;
  });
}

// 3. Bila klik "Download Child Progress Report (PDF)", terus buka tetingkap cetak/simpan PDF
const downloadBtn = document.getElementById("downloadPdfBtn");
if (downloadBtn) {
  downloadBtn.addEventListener("click", () => {
    window.print();
  });
}

// Jalankan semua fungsi semasa halaman dimuatkan
updateParentHeaderDate();
renderProgressionCharts();