(function () {
  "use strict";

  document.querySelectorAll("[data-open-stock],[data-stock-vaccine]").forEach(function (link) {
    link.addEventListener("click", function () {
      var editor = document.getElementById("stock-editor");
      var vaccine = document.getElementById("vaccine");
      if (editor) editor.open = true;
      if (vaccine && link.dataset.stockVaccine) vaccine.value = link.dataset.stockVaccine;
    });
  });
})();
