// Drop down arrow

document.addEventListener("DOMContentLoaded", function () {
  const arrow = document.getElementById("dropdownArrow");
  const menu = document.getElementById("dropdownMenu");

  arrow?.addEventListener("click", () => {
    menu.classList.toggle("show");
  });

  // Close dropdown if clicked outside
  document.addEventListener("click", (e) => {
    if (!document.getElementById("profile")?.contains(e.target)) {
      menu?.classList?.remove("show");
    }
  });
});


// manage account * Bookings 
document
  .getElementById("manageAccountBtn")
  .addEventListener("click", function () {
    document.getElementById("manageAccountModal").style.display = "flex";
  });
document
  .getElementById("closeManageAccount")
  .addEventListener("click", function () {
    document.getElementById("manageAccountModal").style.display = "none";
  });
//window.addEventListener("click", function (event) {
//  let modal = document.getElementById("manageAccountModal");
//  if (event.target === modal) {
//    modal.style.display = "none";
//  }
//});

// Sidebar toggle logic
document.querySelectorAll(".sidebar-btn").forEach((btn) => {
  btn.addEventListener("click", function () {
    document
      .querySelectorAll(".sidebar-btn")
      .forEach((b) => b.classList.remove("active"));
    this.classList.add("active");

    // Hide all sections
    document
      .querySelectorAll(".section-content")
      .forEach((sec) => (sec.style.display = "none"));

    // Show selected section
    let sectionId = this.getAttribute("data-section");
    document.getElementById(sectionId).style.display = "block";

    // Update modal title
    document.getElementById("modalTitle").textContent =
      sectionId === "profileSection" ? "Profile details" : "Security settings";
  });
});


// Open My Bookings modal
document.getElementById("myBookingsBtn").addEventListener("click", function() {
  document.getElementById("myBookingsModal").style.display = "flex";
});

// Close modal
document.getElementById("closeBookings").addEventListener("click", function() {
  document.getElementById("myBookingsModal").style.display = "none";
});

// Close modal if clicking outside
//window.addEventListener("click", function(e) {
  //const modal = document.getElementById("myBookingsModal");
  //if (e.target === modal) {
    //modal.style.display = "none";
 // }
//});