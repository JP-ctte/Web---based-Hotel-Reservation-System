const calendarWrapper = document.getElementById("calendar-wrapper");
const checkInTrigger = document.getElementById("checkInTrigger");
const checkOutTrigger = document.getElementById("checkOutTrigger");
const checkInValue = checkInTrigger.querySelector(".value");
const checkOutValue = checkOutTrigger.querySelector(".value");

let checkInDate = null;
let checkOutDate = null;
let selecting = ""; // 'checkin' or 'checkout'

// Show calendar
function openCalendar() {
  if (calendarWrapper.innerHTML.trim() === "") {
    fetch("/intern/calendar.php")
      .then((response) => response.text())
      .then((data) => {
        calendarWrapper.innerHTML = data;
        calendarWrapper.style.display = "block";
      })
      .catch((error) => {
        calendarWrapper.innerHTML = `<p class="error-msg">${error.message}</p>`;
        calendarWrapper.style.display = "block";
      });
  } else {
    calendarWrapper.style.display = "block";
  }
}

// Triggers
checkInTrigger.addEventListener("click", () => {
  selecting = "checkin";
  openCalendar();
});

checkOutTrigger.addEventListener("click", () => {
  selecting = "checkout";
  openCalendar();
});

// Month navigation
function changeMonth(monthIndex) {
  fetch(`/intern/calendar.php?month=${monthIndex}`)
    .then((response) => response.text())
    .then((data) => {
      calendarWrapper.innerHTML = data;
    })
    .catch((error) => {
      calendarWrapper.innerHTML = `<p class="error-msg">${error.message}</p>`;
    });
}

// Select date logic
function selectDate(monthName, day) {
  const selectedDate = new Date(`${monthName} ${day}, 2025`);

  if (selecting === "checkin") {
    checkInDate = selectedDate;
    checkInValue.innerText = selectedDate.toLocaleDateString("en-US", {
      weekday: "short",
      month: "short",
      day: "numeric",
    });

    // Reset check-out if it's before check-in
    if (checkOutDate && checkOutDate <= checkInDate) {
      checkOutDate = null;
      checkOutValue.innerText = "Select date";
    }
  } else if (selecting === "checkout") {
    if (!checkInDate) {
      alert("Please select a check-in date first.");
      return;
    }

    if (selectedDate <= checkInDate) {
      alert("Check-out must be after check-in.");
      return;
    }

    checkOutDate = selectedDate;
    checkOutValue.innerText = selectedDate.toLocaleDateString("en-US", {
      weekday: "short",
      month: "short",
      day: "numeric",
    });
  }

  highlightCalendar();

  // Optionally close calendar after selection
  calendarWrapper.style.display = "none";
}

// Highlight logic
function highlightCalendar() {
  const allDayDivs = document.querySelectorAll(".calendar-container .days div");

  allDayDivs.forEach((el) => {
    el.classList.remove("selected-day", "range-day");
    const dayText = parseInt(el.textContent.trim());
    if (!dayText || isNaN(dayText)) return;

    const monthName = el
      .closest(".month")
      .querySelector(".month-header div")
      ?.textContent.trim();
    const monthIndex = new Date(`${monthName} 1, 2025`).getMonth();
    const date = new Date(2025, monthIndex, dayText);

    if (checkInDate && date.getTime() === checkInDate.getTime()) {
      el.classList.add("selected-day");
    }

    if (checkOutDate && date.getTime() === checkOutDate.getTime()) {
      el.classList.add("selected-day");
    }

    if (
      checkInDate &&
      checkOutDate &&
      date > checkInDate &&
      date < checkOutDate
    ) {
      el.classList.add("range-day");
    }
  });
}

// Close calendar on outside click
document.addEventListener("click", (e) => {
  if (
    !calendarWrapper.contains(e.target) &&
    !checkInTrigger.contains(e.target) &&
    !checkOutTrigger.contains(e.target)
  ) {
    calendarWrapper.style.display = "none";
  }
});
