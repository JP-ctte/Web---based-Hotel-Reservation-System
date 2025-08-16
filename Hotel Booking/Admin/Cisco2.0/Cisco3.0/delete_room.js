//fas fa-ellipsis-h ellipsis-icon three dots
document.querySelectorAll(".ellipsis-icon").forEach((icon) => {
  icon.addEventListener("click", function () {
    // Close any other open dropdowns
    document.querySelectorAll(".dropdown-menu").forEach((menu) => {
      menu.style.display = "none";
    });

    const dropdown = this.nextElementSibling;
    dropdown.style.display =
      dropdown.style.display === "block" ? "none" : "block";
  });
});

// Close dropdown if clicked outside
document.addEventListener("click", function (e) {
  if (!e.target.matches(".ellipsis-icon")) {
    document.querySelectorAll(".dropdown-menu").forEach((menu) => {
      menu.style.display = "none";
    });
  }
});

// Handle delete
document.querySelectorAll(".delete-btn").forEach((btn) => {
  btn.addEventListener("click", function () {
    const id = this.getAttribute("data-id");

    if (confirm("Are you sure you want to delete this room?")) {
      fetch("/Admin/Cisco4.0/delete_room.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + id,
      })
        .then((res) => res.text())
        .then((response) => {
          if (response.trim() === "success") {
            // Remove the row from the table
            const row = this.closest("tr");
            row.parentNode.removeChild(row);
          } else {
            alert("Failed to delete room.");
          }
        });
    }
  });
});

//serching key points

function handleSearch() {
  const input = document
    .querySelector('.filter-search input[type="search"]')
    .value.toLowerCase();
  const rows = document.querySelectorAll("#roomTableBody tr");

  rows.forEach((row) => {
    const cells = row.querySelectorAll("td");
    const rowText = Array.from(cells)
      .map((cell) => cell.innerText.toLowerCase())
      .join(" ");

    if (rowText.includes(input)) {
      row.style.display = "";
    } else {
      row.style.display = "none";
    }
  });
}

// Optional: Live search while typing
document
  .querySelector('.filter-search input[type="search"]')
  .addEventListener("keyup", handleSearch);
