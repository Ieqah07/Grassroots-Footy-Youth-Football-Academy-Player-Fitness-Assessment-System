document.addEventListener("DOMContentLoaded", function () {
  // Ambil elemen suis peranan, tajuk borang, dan medan input
  const btnCoach = document.getElementById("btnRoleCoach");
  const btnParent = document.getElementById("btnRoleParent");
  const selectedRoleInput = document.getElementById("selectedRole");
  const formTitle = document.getElementById("loginFormTitle");
  const emailInput = document.getElementById("loginEmail");
  const loginForm = document.getElementById("loginForm");
  const forgotLink = document.getElementById("forgotPassLink");

  // 1. Bila pengguna klik butang "Coach"
  btnCoach.addEventListener("click", function () {
    btnCoach.classList.add("active");
    btnParent.classList.remove("active");
    selectedRoleInput.value = "coach";
    formTitle.textContent = "Coach Portal Login";
    emailInput.placeholder = "coach.razi@teruntum.edu.my";
  });

  // 2. Bila pengguna klik butang "Parent / Guardian"
  btnParent.addEventListener("click", function () {
    btnParent.classList.add("active");
    btnCoach.classList.remove("active");
    selectedRoleInput.value = "parent";
    formTitle.textContent = "Parent / Guardian Login";
    emailInput.placeholder = "parent@email.com";
  });

  // 3. Bila borang Log In dihantar (semak peranan & halakan ke portal masing-masing)
  loginForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const chosenRole = selectedRoleInput.value;
    const emailValue = emailInput.value.trim().toLowerCase();

    if (chosenRole === "coach") {
      // Sekat jika email parent cuba masuk melalui tab Coach
      if (emailValue.includes("parent")) {
        alert("This email is registered as a Parent account. Please switch to the 'Parent / Guardian' tab.");
        return;
      }
      window.location.href = "dashboard.html";
    } else {
      // Sekat jika email coach cuba masuk melalui tab Parent
      if (emailValue.includes("coach") || emailValue.endsWith("@teruntum.edu.my")) {
        alert("This email is registered as a Coach account. Please switch to the 'Coach' tab.");
        return;
      }
      window.location.href = "parentdashboard.html";
    }
  });

  // 4. Makluman apabila pautan Forgot password ditekan
  forgotLink.addEventListener("click", function (event) {
    event.preventDefault();
    alert("Please contact SK Teruntum Sports Co-curricular Unit Admin to reset your password.");
  });
});
