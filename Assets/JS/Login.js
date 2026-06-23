// popup.js
document.addEventListener("DOMContentLoaded", function () {
    const loginBtn = document.getElementById("loginBtn");
  
    if (loginBtn) {
      loginBtn.addEventListener("click", function (e) {
        e.preventDefault(); // prevent actual submission
        const modal = new bootstrap.Modal(document.getElementById('loginSuccessModal'));
        modal.show();
      });
    }
  });
  