// FormHandler.js

document.addEventListener("DOMContentLoaded", function () {
  const forms = document.querySelectorAll("form");

  forms.forEach(form => {
    form.addEventListener("submit", function (e) {
      e.preventDefault(); // remove this line if you want to actually submit the form
      alert("✅ Successfully submitted!");
      form.reset(); // optional: clears the form
    });
  });
});
