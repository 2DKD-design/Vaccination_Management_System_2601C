(function () {
  "use strict";

  function initForms() {
    document.querySelectorAll("[data-form]").forEach(function (form) {
      form.addEventListener("submit", function (event) {
        event.preventDefault();

        if (!form.checkValidity()) {
          form.classList.add("was-validated");
          var invalid = form.querySelector(":invalid");
          if (invalid) invalid.focus();
          return;
        }

        var notice = form.querySelector("[data-notice]");
        if (notice) {
          notice.hidden = false;
          notice.textContent = form.getAttribute("data-message") || "Submitted successfully.";
          notice.focus();
        }
        form.reset();
        form.classList.remove("was-validated");
      });
    });
  }

  document.addEventListener("DOMContentLoaded", initForms);
})();
