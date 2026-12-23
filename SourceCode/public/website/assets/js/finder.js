(function () {
  "use strict";

  var state = {
    district: "",
    vaccine: "",
    day: "",
    cost: "",
    language: "",
    walkIn: false,
    female: false,
    wheelchair: false,
    sort: "name-asc",
    view: "cards"
  };

  function uniqueValues(items) {
    return Array.from(new Set(items)).filter(Boolean).sort();
  }

  function fillSelect(select, values, allLabel) {
    if (!select) return;
    select.innerHTML = '<option value="">' + allLabel + "</option>";
    values.forEach(function (value) {
      var option = document.createElement("option");
      option.value = value;
      option.textContent = value;
      select.appendChild(option);
    });
  }

  function costLabel(cost) {
    if (cost === "free") return "Free";
    if (cost === "subsidized") return "Subsidized";
    return "Paid";
  }

  function filteredHospitals() {
    var hospitals = HCHA_HOSPITALS.filter(function (hospital) {
      return (!state.district || hospital.district === state.district)
        && (!state.vaccine || hospital.vaccines.indexOf(state.vaccine) !== -1)
        && (!state.day || hospital.days.indexOf(state.day) !== -1)
        && (!state.cost || hospital.cost === state.cost)
        && (!state.language || hospital.languages.indexOf(state.language) !== -1)
        && (!state.walkIn || hospital.walkIns)
        && (!state.female || hospital.femaleStaff)
        && (!state.wheelchair || hospital.wheelchair);
    });

    hospitals.sort(function (a, b) {
      if (state.sort === "name-desc") return b.name.localeCompare(a.name);
      if (state.sort === "district-asc") return a.district.localeCompare(b.district) || a.name.localeCompare(b.name);
      if (state.sort === "cost-asc") {
        var rank = { free: 0, subsidized: 1, paid: 2 };
        return rank[a.cost] - rank[b.cost] || a.name.localeCompare(b.name);
      }
      return a.name.localeCompare(b.name);
    });
    return hospitals;
  }

  function renderCards(hospitals) {
    var container = document.getElementById("resultsCards");
    if (!container) return;
    container.innerHTML = hospitals.map(function (hospital) {
      var vaccineText = hospital.vaccines.join(", ");
      var features = [];
      if (hospital.walkIns) features.push('<span><i class="bi bi-person-check" aria-hidden="true"></i> Walk-ins</span>');
      if (hospital.femaleStaff) features.push('<span><i class="bi bi-person-heart" aria-hidden="true"></i> Female staff</span>');
      if (hospital.wheelchair) features.push('<span><i class="bi bi-universal-access" aria-hidden="true"></i> Wheelchair access</span>');
      return [
        '<div class="col-md-6">',
        '<article class="hospital-card">',
        '<div class="card-body">',
        '<div class="d-flex align-items-start justify-content-between gap-2">',
        '<h3 class="hospital-name"><a href="hospital-details.html?id=' + encodeURIComponent(hospital.id) + '">' + hospital.name + "</a></h3>",
        '<span class="status-badge cost-' + hospital.cost + '">' + costLabel(hospital.cost) + "</span>",
        "</div>",
        '<p class="hospital-meta mb-0"><span><i class="bi bi-geo-alt" aria-hidden="true"></i> ' + hospital.area + ', ' + hospital.district + "</span></p>",
        '<p class="small text-muted mb-0"><strong>Vaccines:</strong> ' + vaccineText + "</p>",
        '<p class="small text-muted mb-0"><strong>Hours:</strong> ' + hospital.hours + "</p>",
        '<p class="small text-muted mb-0"><strong>Languages:</strong> ' + hospital.languages.join(", ") + "</p>",
        '<div class="feature-row">' + features.join("") + "</div>",
        '<div class="hospital-actions">',
        '<a class="btn btn-sm btn-primary" href="hospital-details.html?id=' + encodeURIComponent(hospital.id) + '">Hospital details</a>',
        '<a class="btn btn-sm btn-outline-primary" href="tel:' + hospital.phone.replace(/[^0-9+]/g, "") + '"><i class="bi bi-telephone" aria-hidden="true"></i> Call</a>',
        "</div>",
        "</div>",
        "</article>",
        "</div>"
      ].join("");
    }).join("");
  }

  function renderTable(hospitals) {
    var body = document.getElementById("resultsTableBody");
    if (!body) return;
    body.innerHTML = hospitals.map(function (hospital) {
      var access = [];
      if (hospital.walkIns) access.push("Walk-ins");
      if (hospital.femaleStaff) access.push("Female staff");
      if (hospital.wheelchair) access.push("Wheelchair");
      return [
        "<tr>",
        '<td><a href="hospital-details.html?id=' + encodeURIComponent(hospital.id) + '"><strong>' + hospital.name + "</strong></a><br><span class=\"small text-muted\">" + hospital.phone + "</span></td>",
        "<td>" + hospital.area + "<br><span class=\"small text-muted\">" + hospital.district + "</span></td>",
        "<td>" + hospital.vaccines.join(", ") + "</td>",
        "<td>" + hospital.days.join(", ") + "<br><span class=\"small text-muted\">" + hospital.hours + "</span></td>",
        "<td><span class=\"status-badge cost-" + hospital.cost + "\">" + costLabel(hospital.cost) + "</span></td>",
        "<td>" + (access.join(", ") || "No listed access features") + "</td>",
        '<td><a class="btn btn-sm btn-outline-primary" href="hospital-details.html?id=' + encodeURIComponent(hospital.id) + '">Details</a></td>',
        "</tr>"
      ].join("");
    }).join("");
  }

  function setView(view) {
    state.view = view;
    var cardsPanel = document.getElementById("resultsCardsPanel");
    var tablePanel = document.getElementById("resultsTablePanel");
    var cardsButton = document.getElementById("viewCards");
    var tableButton = document.getElementById("viewTable");
    if (cardsPanel) cardsPanel.hidden = view !== "cards";
    if (tablePanel) tablePanel.hidden = view !== "table";
    if (cardsButton) {
      cardsButton.classList.toggle("active", view === "cards");
      cardsButton.setAttribute("aria-pressed", view === "cards" ? "true" : "false");
    }
    if (tableButton) {
      tableButton.classList.toggle("active", view === "table");
      tableButton.setAttribute("aria-pressed", view === "table" ? "true" : "false");
    }
  }

  function render() {
    var hospitals = filteredHospitals();
    renderCards(hospitals);
    renderTable(hospitals);
    var count = document.getElementById("resultCount");
    if (count) count.textContent = hospitals.length + (hospitals.length === 1 ? " hospital found" : " hospitals found");
    var empty = document.getElementById("finderEmpty");
    if (empty) empty.hidden = hospitals.length !== 0;
  }

  function syncControls() {
    document.getElementById("filterDistrict").value = state.district;
    document.getElementById("filterVaccine").value = state.vaccine;
    document.getElementById("filterDay").value = state.day;
    document.getElementById("filterCost").value = state.cost;
    document.getElementById("filterLanguage").value = state.language;
    document.getElementById("filterWalkin").checked = state.walkIn;
    document.getElementById("filterFemale").checked = state.female;
    document.getElementById("filterWheelchair").checked = state.wheelchair;
    document.getElementById("finderSort").value = state.sort;
  }

  function init() {
    if (typeof HCHA_HOSPITALS === "undefined") return;
    fillSelect(document.getElementById("filterDistrict"), uniqueValues(HCHA_HOSPITALS.map(function (h) { return h.district; })), "All districts");
    fillSelect(document.getElementById("filterVaccine"), uniqueValues(HCHA_HOSPITALS.flatMap(function (h) { return h.vaccines; })), "Any vaccine");
    fillSelect(document.getElementById("filterDay"), ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"], "Any day");
    fillSelect(document.getElementById("filterLanguage"), uniqueValues(HCHA_HOSPITALS.flatMap(function (h) { return h.languages; })), "Any language");

    var params = new URLSearchParams(window.location.search);
    state.district = params.get("district") || "";
    state.vaccine = params.get("vaccine") || "";
    state.cost = params.get("cost") || "";
    state.view = params.get("view") === "table" ? "table" : "cards";
    syncControls();
    setView(state.view);
    render();

    document.getElementById("finderFilters").addEventListener("change", function (event) {
      state.district = document.getElementById("filterDistrict").value;
      state.vaccine = document.getElementById("filterVaccine").value;
      state.day = document.getElementById("filterDay").value;
      state.cost = document.getElementById("filterCost").value;
      state.language = document.getElementById("filterLanguage").value;
      state.walkIn = document.getElementById("filterWalkin").checked;
      state.female = document.getElementById("filterFemale").checked;
      state.wheelchair = document.getElementById("filterWheelchair").checked;
      render();
    });

    document.getElementById("finderSort").addEventListener("change", function () {
      state.sort = this.value;
      render();
    });
    document.getElementById("viewCards").addEventListener("click", function () { setView("cards"); });
    document.getElementById("viewTable").addEventListener("click", function () { setView("table"); });
    document.getElementById("resetFilters").addEventListener("click", function () {
      state.district = "";
      state.vaccine = "";
      state.day = "";
      state.cost = "";
      state.language = "";
      state.walkIn = false;
      state.female = false;
      state.wheelchair = false;
      state.sort = "name-asc";
      syncControls();
      render();
    });
  }

  document.addEventListener("DOMContentLoaded", init);
})();
