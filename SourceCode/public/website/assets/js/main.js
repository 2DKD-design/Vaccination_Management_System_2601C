(function () {
  "use strict";

  function setActiveNavLink() {
    var current = window.location.pathname.split("/").pop() || "index.html";
    document.querySelectorAll("[data-nav-link]").forEach(function (link) {
      var target = (link.getAttribute("href") || "").split("/").pop().split("#")[0];
      if (target === current) {
        link.classList.add("active");
        link.setAttribute("aria-current", "page");
      }
    });
  }

  function initHeaderShadow() {
    var header = document.querySelector(".site-header");
    if (!header) return;
    var update = function () {
      header.classList.toggle("is-scrolled", window.scrollY > 8);
    };
    update();
    window.addEventListener("scroll", update, { passive: true });
  }

  function setCurrentYear() {
    var year = String(new Date().getFullYear());
    document.querySelectorAll("[data-current-year]").forEach(function (element) {
      element.textContent = year;
    });
  }

  function initPrintButtons() {
    document.querySelectorAll("[data-print]").forEach(function (button) {
      button.addEventListener("click", function () {
        var targetSelector = button.getAttribute("data-print-target");
        var targets = document.querySelectorAll("[data-print-record]");
        var target = targetSelector ? document.querySelector(targetSelector) : null;

        targets.forEach(function (el) { el.classList.remove("is-print-target"); });
        document.body.classList.remove("printing-record");

        if (!target) {
          window.print();
          return;
        }

        document.body.classList.add("printing-record");
        target.classList.add("is-print-target");

        var cleaned = false;
        var cleanup = function () {
          if (cleaned) return;
          cleaned = true;
          document.body.classList.remove("printing-record");
          targets.forEach(function (el) { el.classList.remove("is-print-target"); });
        };

        window.addEventListener("afterprint", cleanup, { once: true });
        var printMedia = window.matchMedia ? window.matchMedia("print") : null;
        if (printMedia && printMedia.addEventListener) {
          printMedia.addEventListener("change", function (event) {
            if (!event.matches) cleanup();
          }, { once: true });
        }

        window.print();
      });
    });
  }

  // Open modals triggered from the mobile menu only after the menu has closed,
  // so its focus trap does not pull focus away from the modal.
  function initOffcanvasModalLinks() {
    document.querySelectorAll('.offcanvas [data-bs-toggle="modal"]').forEach(function (link) {
      link.addEventListener("click", function (event) {
        var panel = link.closest(".offcanvas");
        var targetSelector = link.getAttribute("data-bs-target");
        if (!panel || !targetSelector || !window.bootstrap) return;

        var target = document.querySelector(targetSelector);
        if (!target) return;

        event.preventDefault();
        event.stopPropagation();

        var showModal = function () {
          window.bootstrap.Modal.getOrCreateInstance(target).show();
        };

        var instance = window.bootstrap.Offcanvas.getInstance(panel);
        if (instance && panel.classList.contains("show")) {
          panel.addEventListener("hidden.bs.offcanvas", showModal, { once: true });
          instance.hide();
        } else {
          showModal();
        }
      });
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    setActiveNavLink();
    initHeaderShadow();
    setCurrentYear();
    initPrintButtons();
    initOffcanvasModalLinks();
  });
})();
