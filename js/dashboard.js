document.addEventListener("DOMContentLoaded", function () {
  // 1. Paparkan sesi akademik & tarikh hari ini di header
  const sessionDateEl = document.getElementById("liveSessionDate");
  const today = new Date();

  const options = {
    weekday: "long",
    day: "numeric",
    month: "long",
    year: "numeric"
  };

  if (sessionDateEl) {
    const formattedDate = today.toLocaleDateString("en-MY", options);
    sessionDateEl.innerHTML = `Academic Session ${today.getFullYear()} &bull; ${formattedDate}`;
  }

  // 2. Tukar sorotan aktif (.active-day) pada Training Focus Schedule ikut hari semasa
  // 0 = Ahad, 1 = Isnin, 2 = Selasa, 3 = Rabu, 4 = Khamis, 5 = Jumaat, 6 = Sabtu
  const dayOfWeek = today.getDay();
  const wedBox = document.getElementById("wedScheduleBox");
  const friBox = document.getElementById("friScheduleBox");

  if (wedBox && friBox) {
    if (dayOfWeek === 4 || dayOfWeek === 5) {
      // Jika Khamis atau Jumaat, sorot sesi latihan Jumaat
      wedBox.classList.remove("active-day");
      friBox.classList.add("active-day");
    } else {
      // Selain itu (Sabtu hingga Rabu), sorot sesi latihan Rabu yang akan datang
      friBox.classList.remove("active-day");
      wedBox.classList.add("active-day");
    }
  }
});
