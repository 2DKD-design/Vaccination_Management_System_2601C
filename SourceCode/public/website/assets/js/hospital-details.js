(function () {
  "use strict";

  function addDetail(list, label, value) {
    var item = document.createElement("div");
    item.className = "col-md-6";
    var term = document.createElement("dt");
    term.className = "small text-muted";
    term.textContent = label;
    var description = document.createElement("dd");
    description.className = "mb-0";
    description.textContent = value;
    var wrapper = document.createElement("div");
    wrapper.className = "p-3 border rounded-hcha h-100";
    wrapper.append(term, description);
    item.appendChild(wrapper);
    list.appendChild(item);
  }

  function init() {
    var hospitalId = new URLSearchParams(window.location.search).get("id");
    var hospital = Array.isArray(window.HCHA_HOSPITALS)
      ? window.HCHA_HOSPITALS.find(function (entry) { return entry.id === hospitalId; })
      : null;
    var container = document.getElementById("hospitalDetails");
    var title = document.getElementById("hospitalName");
    var location = document.getElementById("hospitalLocation");

    if (!hospital) {
      title.textContent = "Hospital not found";
      location.textContent = "";
      var message = document.createElement("div");
      message.className = "callout";
      message.textContent = "This hospital link is missing or no longer available. Return to the hospital finder to choose a listing.";
      var backLink = document.createElement("a");
      backLink.className = "btn btn-primary mt-3";
      backLink.href = "find-hospital.html";
      backLink.textContent = "Find a hospital";
      container.replaceChildren(message, backLink);
      return;
    }

    document.title = hospital.name + " | Hamdam Child Health Alliance";
    title.textContent = hospital.name;
    location.textContent = hospital.area + ", " + hospital.district + " District, Karachi";

    var row = document.createElement("div");
    row.className = "row g-4";
    var detailsColumn = document.createElement("div");
    detailsColumn.className = "col-lg-8";
    var detailsCard = document.createElement("section");
    detailsCard.className = "card h-100";
    detailsCard.setAttribute("aria-labelledby", "hospitalDetailsTitle");
    var cardBody = document.createElement("div");
    cardBody.className = "card-body";
    var heading = document.createElement("h2");
    heading.className = "h4";
    heading.id = "hospitalDetailsTitle";
    heading.textContent = "Vaccination services and facility information";
    var details = document.createElement("dl");
    details.className = "row g-3 mb-0";
    addDetail(details, "Area", hospital.area + ", " + hospital.district + " District, Karachi");
    addDetail(details, "Vaccines offered", hospital.vaccines.join(", "));
    addDetail(details, "Service days", hospital.days.join(", "));
    addDetail(details, "Service hours", hospital.hours);
    addDetail(details, "Cost", hospital.cost.charAt(0).toUpperCase() + hospital.cost.slice(1));
    addDetail(details, "Walk-ins", hospital.walkIns ? "Available" : "Not listed");
    addDetail(details, "Female staff", hospital.femaleStaff ? "Available" : "Not listed");
    addDetail(details, "Wheelchair access", hospital.wheelchair ? "Available" : "Not listed");
    addDetail(details, "Languages", hospital.languages.join(", "));
    cardBody.append(heading, details);
    detailsCard.appendChild(cardBody);
    detailsColumn.appendChild(detailsCard);

    var contactColumn = document.createElement("aside");
    contactColumn.className = "col-lg-4";
    var contactCard = document.createElement("section");
    contactCard.className = "card h-100";
    contactCard.setAttribute("aria-labelledby", "hospitalContactTitle");
    var contactBody = document.createElement("div");
    contactBody.className = "card-body";
    var contactHeading = document.createElement("h2");
    contactHeading.className = "h5";
    contactHeading.id = "hospitalContactTitle";
    contactHeading.textContent = "Contact and next steps";
    var phone = document.createElement("a");
    phone.className = "btn btn-outline-primary w-100 mb-2";
    phone.href = "tel:" + hospital.phone.replace(/[^0-9+]/g, "");
    var phoneIcon = document.createElement("i");
    phoneIcon.className = "bi bi-telephone";
    phoneIcon.setAttribute("aria-hidden", "true");
    phone.append(phoneIcon, document.createTextNode(" " + hospital.phone));
    var map = document.createElement("a");
    map.className = "btn btn-outline-primary w-100 mb-2";
    map.href = "https://www.google.com/maps/search/?api=1&query=" + encodeURIComponent(hospital.lat + "," + hospital.lng);
    map.target = "_blank";
    map.rel = "noopener noreferrer";
    var mapIcon = document.createElement("i");
    mapIcon.className = "bi bi-map";
    mapIcon.setAttribute("aria-hidden", "true");
    map.append(mapIcon, document.createTextNode(" Open map location"));
    var book = document.createElement("a");
    book.className = "btn btn-primary w-100 mb-3";
    book.href = "book-appointment.html?hospital=" + encodeURIComponent(hospital.id);
    var bookIcon = document.createElement("i");
    bookIcon.className = "bi bi-calendar-plus";
    bookIcon.setAttribute("aria-hidden", "true");
    book.append(bookIcon, document.createTextNode(" Book an appointment"));
    var note = document.createElement("p");
    note.className = "small text-muted mb-0";
    note.textContent = "Please call to confirm vaccine availability, fees, and opening hours.";
    contactBody.append(contactHeading, phone, map, book, note);
    contactCard.appendChild(contactBody);
    contactColumn.appendChild(contactCard);

    row.append(detailsColumn, contactColumn);
    container.replaceChildren(row);
  }

  document.addEventListener("DOMContentLoaded", init);
})();
