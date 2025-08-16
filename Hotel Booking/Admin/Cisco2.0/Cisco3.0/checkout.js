document.addEventListener("DOMContentLoaded", () => {
  //guest checkout
  // Show/Hide action menu on ellipsis click
  document.querySelectorAll(".action-icon").forEach((icon) => {
    icon.addEventListener("click", function (e) {
      e.stopPropagation();
      document
        .querySelectorAll(".action-menu")
        .forEach((menu) => (menu.style.display = "none"));
      this.nextElementSibling.style.display = "block";
    });
  });

  // Hide menu when clicking outside
  document.addEventListener("click", () => {
    document
      .querySelectorAll(".action-menu")
      .forEach((menu) => (menu.style.display = "none"));
  });

  // Handle "Check Out" click
  document.querySelectorAll(".checkout-btn").forEach((btn) => {
    btn.addEventListener("click", function () {
      const row = this.closest("tr");
      const guestName = row.dataset.name;

      if (!confirm(`Are you sure you want to check out ${guestName}?`)) return;

      fetch("/Admin/Cisco4.0/delete_guest.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },
        body: `guest_name=${encodeURIComponent(guestName)}`,
      })
        .then((res) => res.json())
        .then((data) => {
          if (data.success) {
            row.remove(); // Instantly remove row from table
          } else {
            alert("Error: " + (data.error || "Unable to delete guest."));
          }
        })
        .catch((err) => {
          alert("Error: " + err);
        });
    });
  });
});
