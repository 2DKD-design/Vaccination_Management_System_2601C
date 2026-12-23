(function () {
  "use strict";

  var child = new URLSearchParams(location.search).get("child");
  if (!child) return;

  var table = document.querySelector("[data-table]");
  if (!table) return;

  table.querySelectorAll("tbody tr").forEach(function (row) {
    var nameCell = row.cells[1];
    row.hidden = !nameCell || nameCell.textContent.trim() !== child;
  });

  var heading = document.querySelector(".card-title");
  var subtitle = heading && heading.nextElementSibling;
  var title = document.querySelector(".page-titles");
  if (subtitle) subtitle.textContent = "Vaccination history for " + child + ".";
  if (heading) heading.textContent = "Vaccination Records — " + child;
  if (title) title.setAttribute("aria-label", "Vaccination records for " + child);
})();
