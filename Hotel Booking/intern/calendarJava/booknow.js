function filterRecommendation(type) {
  document.querySelectorAll(".tab").forEach((tab) => {
    tab.classList.remove("active");
    if (tab.innerText === type) tab.classList.add("active");
  });
  document.querySelectorAll(".room-group").forEach((group) => {
    group.style.display =
      group.getAttribute("data-room-type") === type ? "block" : "none";
  });
}

// Popup logic
document.querySelectorAll(".book-btn").forEach((btn) => {
  btn.addEventListener("click", function () {
    const card = this.closest(".room-card");
    document.getElementById("popupImage").src = card.dataset.image;
    document.getElementById("popupRoomName").textContent =
      card.dataset.roomname;
    document.getElementById("popupTitle").textContent = card.dataset.title;
    document.getElementById("popupFacility").textContent =
      card.dataset.facility;
    document.getElementById("popupPrice").textContent = card.dataset.price;
    document.getElementById("popupDate").textContent = "select dat"; // Example fixed date
    document.getElementById("bookingPopup").style.display = "flex";
  });
});

// Close popup
document.querySelector(".close-btn").addEventListener("click", () => {
  document.getElementById("bookingPopup").style.display = "none";
});

//=======Booking Confirm=======//

// Create a reusable custom alert function
function showCustomAlert(message, type) {
  let existingAlert = document.querySelector(".custom-alert");
  if (existingAlert) existingAlert.remove();

  const alertBox = document.createElement("div");
  alertBox.classList.add("custom-alert", type);

  let icon =
    type === "red"
      ? '<i class="fas fa-exclamation-circle"></i>'
      : '<i class="fas fa-info-circle"></i>';

  alertBox.innerHTML = `${icon} <span>${message}</span>`;
  document.body.appendChild(alertBox);

  setTimeout(() => alertBox.classList.add("show"), 10);

  // Hide after 3 seconds
  setTimeout(() => {
    alertBox.classList.remove("show");
    setTimeout(() => alertBox.remove(), 400);
  }, 3000);
}

document.addEventListener("DOMContentLoaded", function () {
  const popup = document.getElementById("bookingPopup");
  const closeBtn = document.querySelector(".close-btn");
  const confirmBtn = document.getElementById("confirm");

  let selectedRoom = {};
  let guestCounters = { room: 1, adult: 2, child: 0 }; // default values

  // Guest selector elements
  const guestTrigger = document.getElementById("guestTrigger");
  const guestWrapper = document.getElementById("guest-wrapper");

  // Position guest selector under trigger
  function positionGuestBox() {
    const rect = guestTrigger.getBoundingClientRect();
    guestWrapper.style.top = rect.bottom + window.scrollY + "px";
    guestWrapper.style.left = rect.left + "px";
  }

  // Open/close guest selector
  function openGuestSelector() {
    if (guestWrapper.innerHTML.trim() === "") {
      fetch("/intern/Guest.php")
        .then((res) => res.text())
        .then((html) => {
          guestWrapper.innerHTML = html;
          guestWrapper.style.display = "block";
          positionGuestBox();
          setupGuestEvents();
        })
        .catch((err) => {
          guestWrapper.innerHTML = `<p class="error-msg">${err.message}</p>`;
          guestWrapper.style.display = "block";
        });
    } else {
      const isVisible = guestWrapper.style.display === "block";
      guestWrapper.style.display = isVisible ? "none" : "block";
      if (!isVisible) positionGuestBox();
    }
  }

  guestTrigger?.addEventListener("click", (e) => {
    e.stopPropagation();
    openGuestSelector();
  });

  document.addEventListener("click", (e) => {
    if (!guestWrapper.contains(e.target) && !guestTrigger.contains(e.target)) {
      guestWrapper.style.display = "none";
    }
  });

  function setupGuestEvents() {
    document.querySelectorAll(".btn-plus").forEach((btn) => {
      btn.addEventListener("click", () => {
        const type = btn.dataset.type;
        guestCounters[type]++;
        document.getElementById(type + "Count").textContent =
          guestCounters[type];
      });
    });

    document.querySelectorAll(".btn-minus").forEach((btn) => {
      btn.addEventListener("click", () => {
        const type = btn.dataset.type;
        if (guestCounters[type] > 0) {
          guestCounters[type]--;
          document.getElementById(type + "Count").textContent =
            guestCounters[type];
        }
      });
    });

    document.querySelector(".update-btn").addEventListener("click", () => {
      const totalGuests = guestCounters.adult + guestCounters.child;
      document.getElementById(
        "guestSummary"
      ).textContent = `${guestCounters.room} Room, ${totalGuests} Guests`;
      guestWrapper.style.display = "none";
    });
  }

  // Booking popup
  document.querySelectorAll(".book-btn").forEach((btn) => {
    btn.addEventListener("click", function () {
      if (!isLoggedIn) {
        showCustomAlert("You must log in to book a room.", "red");
        setTimeout(() => {
          window.location.href = "Login.php";
        }, 2000);
        return;
      }

      const card = this.closest(".room-card");
      selectedRoom = {
        image: card.dataset.image,
        name: card.dataset.roomname,
        type: card.dataset.title,
        facility: card.dataset.facility,
        price: card.dataset.price.replace("₱", ""),
      };

      document.getElementById("popupImage").src = selectedRoom.image;
      document.getElementById("popupRoomName").textContent = selectedRoom.name;
      document.getElementById("popupTitle").textContent = selectedRoom.type;
      document.getElementById("popupFacility").textContent =
        selectedRoom.facility;
      document.getElementById("popupPrice").textContent =
        "₱" + selectedRoom.price;

      document.getElementById("popupDate").textContent =
        checkInDate && checkOutDate
          ? formatDateRange(checkInDate, checkOutDate)
          : "Select check-in & check-out";

      popup.style.display = "flex";
    });
  });

  closeBtn.addEventListener("click", () => (popup.style.display = "none"));

  confirmBtn.addEventListener("click", function () {
    if (!checkInDate || !checkOutDate) {
      showCustomAlert("Please select check-in and check-out dates.", "blue");
      return;
    }

    fetch("/Admin/Cisco4.0/save_booking.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: new URLSearchParams({
        roomName: selectedRoom.name,
        roomType: selectedRoom.type,
        facility: selectedRoom.facility,
        price: selectedRoom.price,
        image: selectedRoom.image,
        checkInDate: checkInDate.toISOString().split("T")[0],
        checkOutDate: checkOutDate.toISOString().split("T")[0],
        bookedDate: formatDateRange(checkInDate, checkOutDate),
        roomCount: guestCounters.room, // added
        adultCount: guestCounters.adult, // added
        childCount: guestCounters.child, // added
      }),
    })
      .then((res) => res.text())
      .then((data) => {
        showCustomAlert(data, "blue");
        popup.style.display = "none";
        setTimeout(() => location.reload(), 2000);
      })
      .catch((err) => console.error(err));
  });

  function formatDateRange(checkIn, checkOut) {
    const suffix = (d) => {
      if (d > 3 && d < 21) return "th";
      switch (d % 10) {
        case 1:
          return "st";
        case 2:
          return "nd";
        case 3:
          return "rd";
        default:
          return "th";
      }
    };

    const ciMonth = checkIn.toLocaleString("en-US", { month: "short" });
    const ciDay = checkIn.getDate();

    const coMonth = checkOut.toLocaleString("en-US", { month: "short" });
    const coDay = checkOut.getDate();

    if (ciMonth === coMonth) {
      return `${ciMonth} ${ciDay}${suffix(ciDay)} - ${coDay}${suffix(coDay)}`;
    } else {
      return `${ciMonth} ${ciDay}${suffix(ciDay)} - ${coMonth} ${coDay}${suffix(
        coDay
      )}`;
    }
  }
});
