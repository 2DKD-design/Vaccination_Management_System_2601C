/* Small front-desk behaviours for the Hospital portal (no backend: changes last until reload). */
(function () {
  "use strict";
  var BADGE = { Approved: "success", Denied: "danger", Vaccinated: "success" };

  function toast(msg) {
    var t = document.createElement("div");
    t.className = "hp-toast"; t.setAttribute("role", "status"); t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(function () { t.remove(); }, 3200);
  }

  function setStatus(tr, status, note, actionsHtml) {
    tr.setAttribute("data-status-value", status);
    tr.querySelector("[data-status]").innerHTML = '<span class="badge badge-' + BADGE[status] + ' px-2">' + status + "</span>";
    var n = tr.querySelector("[data-note]");
    if (n) { n.className = ""; n.textContent = note; }
    tr.querySelector("[data-actions]").innerHTML = actionsHtml;
  }

  function recount() {
    var rows = document.querySelectorAll("table[data-table] tbody tr[data-status-value]");
    var c = { Pending: 0, Approved: 0, Denied: 0 };
    rows.forEach(function (r) { var s = r.getAttribute("data-status-value"); if (s in c) c[s]++; });
    var map = { pending: c.Pending, approved: c.Approved, denied: c.Denied, total: rows.length };
    Object.keys(map).forEach(function (k) {
      document.querySelectorAll('[data-count="' + k + '"]').forEach(function (el) { el.textContent = map[k]; });
    });
  }

  document.addEventListener("click", function (ev) {
    var btn = ev.target.closest("[data-act]");
    if (!btn) return;
    var tr = btn.closest("tr");
    var act = btn.getAttribute("data-act");
    if (act === "approve") {
      setStatus(tr, "Approved", "Booking created", '<span class="text-muted"><i class="fa fa-check-circle text-success"></i> Reviewed</span>');
      toast("Request approved. A booking was created.");
    } else if (act === "deny") {
      var why = window.prompt("Reason for denying (sent to the parent):", "Selected slot already full");
      if (why === null) return;
      setStatus(tr, "Denied", why || "No reason given", '<span class="text-muted"><i class="fa fa-times-circle text-danger"></i> Reviewed</span>');
      toast("Request denied. The parent will see your reason.");
    } else if (act === "vaccinate") {
      setStatus(tr, "Vaccinated", "", '<span class="text-muted"><i class="fa fa-check-circle text-success"></i> Done</span>');
      toast("Marked as vaccinated. The record was added.");
    }
    recount();
  });

  function applyFilter(wrap) {
    var q = (wrap.querySelector("[data-filter-text]") || {}).value || "";
    var st = (wrap.querySelector("[data-filter-status]") || {}).value || "";
    q = q.toLowerCase();
    var shown = 0;
    wrap.querySelectorAll("tbody tr").forEach(function (tr) {
      var ok = (!q || tr.textContent.toLowerCase().indexOf(q) > -1) &&
               (!st || tr.getAttribute("data-status-value") === st);
      tr.hidden = !ok; if (ok) shown++;
    });
    var empty = wrap.querySelector(".hp-empty");
    if (empty) empty.hidden = shown > 0;
  }
  document.querySelectorAll(".hp-toolbar").forEach(function (bar) {
    var wrap = bar.closest(".card-body");
    bar.addEventListener("input", function () { applyFilter(wrap); });
    bar.addEventListener("change", function () { applyFilter(wrap); });
  });

  document.querySelectorAll("form[data-toast]").forEach(function (f) {
    f.addEventListener("submit", function (ev) { ev.preventDefault(); toast(f.getAttribute("data-toast")); });
  });
  var v = new URLSearchParams(location.search).get("vaccine"), sel = document.getElementById("vaccine");
  if (v && sel) sel.value = v;
})();
