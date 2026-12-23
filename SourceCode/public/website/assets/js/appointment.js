(function () {
  "use strict";

  function localDateValue(date) {
    var year = date.getFullYear();
    var month = String(date.getMonth() + 1).padStart(2, "0");
    var day = String(date.getDate()).padStart(2, "0");
    return year + "-" + month + "-" + day;
  }

  function init() {
    var form = document.getElementById("appointmentForm");
    var hospitalSelect = document.getElementById("appointmentHospital");
    var hospitalInfo = document.getElementById("appointmentHospitalInfo");
    var hospitalLink = document.getElementById("appointmentHospitalDetailsLink");
    var prepareButton = document.getElementById("prepareAppointment");
    var reviewModalElement = document.getElementById("appointmentReviewModal");
    var reviewSummary = document.getElementById("appointmentReviewSummary");
    var confirmButton = document.getElementById("confirmAppointmentDetails");
    var vaccineSelect = document.getElementById("appointmentVaccineSelect");
    var lastDoseContainer = document.getElementById("appointmentLastDose");
    var lastDoseInput = document.getElementById("appointmentLastDoseDate");
    var dateSelect = document.getElementById("appointmentPreferredDate");
    var timeSelect = document.getElementById("appointmentTime");
    var hospitalNameDisplay = document.getElementById("appointmentHospitalNameDisplay");
    var availabilityNote = document.getElementById("appointmentAvailabilityNote");
    var notice = document.getElementById("appointmentNotice");
    var hospitals = window.HCHA_HOSPITALS;

    if (!form || !hospitalSelect || !dateSelect || !timeSelect || !prepareButton || !reviewModalElement || !reviewSummary || !confirmButton || !vaccineSelect || !lastDoseContainer || !lastDoseInput || !Array.isArray(hospitals)) {
      console.error("Appointment review could not initialize because required page elements or hospital data are missing.");
      return;
    }

    if (!window.bootstrap || !window.bootstrap.Modal) {
      console.error("Appointment review modal could not initialize because Bootstrap is unavailable.");
      return;
    }

    var reviewModal = window.bootstrap.Modal.getOrCreateInstance(reviewModalElement);
    var focusConfirmationAfterClose = false;

    function appendReviewSection(container, title, rows) {
      var section = document.createElement("section");
      section.className = "mb-4";
      var heading = document.createElement("h3");
      heading.className = "h6";
      heading.textContent = title;
      var list = document.createElement("dl");
      list.className = "row mb-0";

      rows.forEach(function (row) {
        var term = document.createElement("dt");
        term.className = "col-sm-4";
        term.textContent = row.label;
        var value = document.createElement("dd");
        value.className = "col-sm-8";
        value.textContent = row.value || "Not provided";
        list.append(term, value);
      });

      section.append(heading, list);
      container.appendChild(section);
    }

    function selectedOptionText(select) {
      var option = select.options[select.selectedIndex];
      return option ? option.textContent.trim() : "";
    }

    function renderReviewSummary(hospital) {
      var selectedVaccineOption = vaccineSelect.options[vaccineSelect.selectedIndex];
      var selectedVaccine = selectedVaccineOption && selectedVaccineOption.value ? selectedVaccineOption.textContent.trim() : "";
      if (selectedVaccine && !lastDoseContainer.hidden) {
        selectedVaccine += " â€” most recent dose: " + (lastDoseInput.value || "Not provided");
      }

      reviewSummary.replaceChildren();
      function chosenSelectText(id) {
        var select = document.getElementById(id);
        var option = select && select.options[select.selectedIndex];
        return option && option.value ? option.textContent.trim() : "";
      }

      var birthWeight = document.getElementById("appointmentBirthWeight").value.trim();

      appendReviewSection(reviewSummary, "Child details", [
        { label: "Full name", value: document.getElementById("appointmentChildName").value.trim() },
        { label: "Date of birth", value: document.getElementById("appointmentChildDob").value },
        { label: "Gender", value: chosenSelectText("appointmentChildGender") },
        { label: "Blood group", value: chosenSelectText("appointmentChildBloodGroup") },
        { label: "Birth weight", value: birthWeight ? birthWeight + " kg" : "" },
        { label: "Place of birth", value: document.getElementById("appointmentBirthplace").value.trim() },
        { label: "Medical notes / allergies", value: document.getElementById("appointmentMedicalNotes").value.trim() },
        { label: "Relationship to child", value: chosenSelectText("appointmentGuardianRelation") }
      ]);
      appendReviewSection(reviewSummary, "Vaccine", [
        { label: "Selected", value: selectedVaccine }
      ]);
      appendReviewSection(reviewSummary, "Appointment", [
        { label: "Hospital", value: hospital.name + " â€” " + hospital.area + ", " + hospital.district },
        { label: "Hospital phone", value: hospital.phone },
        { label: "Appointment date", value: selectedOptionText(dateSelect) || dateSelect.value },
        { label: "Appointment time", value: selectedOptionText(timeSelect) }
      ]);
      appendReviewSection(reviewSummary, "Parent or guardian", [
        { label: "Name", value: document.getElementById("appointmentParentName").value.trim() },
        { label: "Mobile number", value: document.getElementById("appointmentMobile").value.trim() },
        { label: "Email address", value: document.getElementById("appointmentEmail").value.trim() },
        { label: "Contact method", value: selectedOptionText(document.getElementById("appointmentContactMethod")) },
        { label: "Preferred language", value: selectedOptionText(document.getElementById("appointmentLanguage")) },
        { label: "Accessibility needs", value: document.getElementById("appointmentAccessibility").value.trim() }
      ]);
    }

    hospitals.forEach(function (hospital) {
      var option = document.createElement("option");
      option.value = hospital.id;
      option.textContent = hospital.name + " â€” " + hospital.area;
      hospitalSelect.appendChild(option);
    });

    function formatShortDate(value) {
      var parts = value.split("-");
      if (parts.length !== 3) return value;
      var date = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
      if (isNaN(date.getTime())) return value;
      return date.toLocaleDateString("en-GB", { weekday: "short", day: "numeric", month: "short", year: "numeric" });
    }

    function populateSelect(select, values, placeholder, formatter) {
      select.innerHTML = "";
      var first = document.createElement("option");
      first.value = "";
      first.textContent = placeholder;
      select.appendChild(first);
      values.forEach(function (value) {
        var option = document.createElement("option");
        option.value = value;
        option.textContent = formatter ? formatter(value) : value;
        select.appendChild(option);
      });
    }

    function availableDates(hospital) {
      var dates = [];
      var cursor = new Date();
      cursor.setHours(0, 0, 0, 0);
      var limit = new Date(cursor.getFullYear(), cursor.getMonth(), cursor.getDate() + 60);
      var dayNames = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
      var allowed = (hospital && hospital.days) || [];
      while (cursor <= limit && dates.length < 24) {
        if (allowed.indexOf(dayNames[cursor.getDay()]) !== -1) {
          dates.push(localDateValue(cursor));
        }
        cursor.setDate(cursor.getDate() + 1);
      }
      return dates;
    }

    function availableTimes(hospital) {
      var raw = (hospital && hospital.hours) || "";
      var match = raw.match(/([0-9]{1,2}):([0-9]{2})\s*(am|pm)\s*[–-]\s*([0-9]{1,2}):([0-9]{2})\s*(am|pm)/i);
      if (!match) return ["Morning", "Afternoon"];
      function toMinutes(hour, minute, period) {
        var h = Number(hour) % 12;
        if (period.toLowerCase() === "pm") h += 12;
        return h * 60 + Number(minute);
      }
      function toLabel(total) {
        var h = Math.floor(total / 60);
        var m = total % 60;
        var period = h >= 12 ? "pm" : "am";
        var hour12 = h % 12 || 12;
        return hour12 + ":" + String(m).padStart(2, "0") + " " + period;
      }
      var start = toMinutes(match[1], match[2], match[3]);
      var end = toMinutes(match[4], match[5], match[6]);
      var times = [];
      for (var t = start; t <= end && times.length < 12; t += 60) {
        times.push(toLabel(t));
      }
      if (times.length < 2) return ["Morning", "Afternoon"];
      return times;
    }

    function updateAvailability() {
      var hospital = hospitals.find(function (entry) { return entry.id === hospitalSelect.value; });
      if (!hospital) {
        populateSelect(dateSelect, [], "Choose an available date");
        populateSelect(timeSelect, [], "Choose an available time");
        if (availabilityNote) availabilityNote.textContent = "";
        return;
      }

      var selectedDate = dateSelect.value;
      var selectedTime = timeSelect.value;
      var dates = availableDates(hospital);
      var times = availableTimes(hospital);
      populateSelect(dateSelect, dates, "Choose an available date", formatShortDate);
      populateSelect(timeSelect, times, "Choose an available time");
      if (dates.indexOf(selectedDate) !== -1) dateSelect.value = selectedDate;
      if (times.indexOf(selectedTime) !== -1) timeSelect.value = selectedTime;
      if (availabilityNote) {
        availabilityNote.textContent = "Available on " + hospital.days.join(", ") + " · " + hospital.hours + ". Please call to confirm.";
      }
    }

    function updateHospitalInformation() {
      var hospital = hospitals.find(function (entry) { return entry.id === hospitalSelect.value; });
      if (!hospital) {
        hospitalInfo.textContent = "";
        if (hospitalNameDisplay) {
          hospitalNameDisplay.hidden = true;
          hospitalNameDisplay.textContent = "";
        }
        hospitalLink.href = "find-hospital.html";
        updateAvailability();
        return null;
      }
      hospitalInfo.textContent = "Selected: " + hospital.name + " · " + hospital.area + ", " + hospital.district + " · " + hospital.phone;
      if (hospitalNameDisplay) {
        hospitalNameDisplay.hidden = false;
        hospitalNameDisplay.textContent = "Booking for: " + hospital.name;
      }
      hospitalLink.href = "hospital-details.html?id=" + encodeURIComponent(hospital.id);
      updateAvailability();
      return hospital;
    }
    function updateVaccineOptions() {
      var showLastDose = Boolean(vaccineSelect.value) && vaccineSelect.value !== "BCG";
      lastDoseContainer.hidden = !showLastDose;
      lastDoseInput.max = localDateValue(new Date());
      if (!showLastDose) lastDoseInput.value = "";
    }

    function clearAppointmentNotice() {
      notice.hidden = true;
      notice.textContent = "";
      notice.classList.remove("alert-success");
      notice.classList.add("alert-info");
    }

    var today = localDateValue(new Date());
    document.querySelectorAll('[data-date-limit="past"]').forEach(function (input) {
      input.max = today;
    });

    var requestedHospitalId = new URLSearchParams(window.location.search).get("hospital");
    var invalidRequestedHospital = false;
    if (requestedHospitalId) {
      if (hospitals.some(function (hospital) { return hospital.id === requestedHospitalId; })) {
        hospitalSelect.value = requestedHospitalId;
      } else {
        invalidRequestedHospital = true;
      }
    }
    updateHospitalInformation();
    if (invalidRequestedHospital) {
      hospitalInfo.textContent = "The selected hospital could not be found. Please choose a hospital from the list.";
    }
    updateVaccineOptions();

    hospitalSelect.addEventListener("change", updateHospitalInformation);
    form.addEventListener("input", clearAppointmentNotice);
    form.addEventListener("change", clearAppointmentNotice);
    vaccineSelect.addEventListener("change", updateVaccineOptions);

    form.addEventListener("submit", function (event) {
      event.preventDefault();
    });

    prepareButton.addEventListener("click", function () {
      form.classList.add("was-validated");
      if (!form.checkValidity()) {
        var invalid = form.querySelector(":invalid");
        if (invalid) invalid.focus();
        return;
      }

      var hospital = updateHospitalInformation();
      clearAppointmentNotice();
      renderReviewSummary(hospital);
      reviewModal.show();
    });

    confirmButton.addEventListener("click", function () {
      var hospital = updateHospitalInformation();
      notice.hidden = false;
      notice.classList.remove("alert-info");
      notice.classList.add("alert-success");
      notice.textContent = "Visit details prepared. Please contact " + hospital.name + " at " + hospital.phone + " to confirm your appointment time and availability.";
      focusConfirmationAfterClose = true;
      reviewModal.hide();
    });

    reviewModalElement.addEventListener("hidden.bs.modal", function () {
      if (focusConfirmationAfterClose) {
        focusConfirmationAfterClose = false;
        notice.focus();
      }
    });
  }

  document.addEventListener("DOMContentLoaded", init);
})();
