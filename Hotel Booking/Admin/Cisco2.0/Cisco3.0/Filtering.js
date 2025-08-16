document.addEventListener("DOMContentLoaded", function () {
  const buttons = document.querySelectorAll(".filter-buttons button");
  const rows = document.querySelectorAll("#roomTableBody tr");

  buttons.forEach((button) => {
    button.addEventListener("click", function () {
      const label = this.textContent.toLowerCase();

      rows.forEach((row) => {
        const status = row.getAttribute("data-status");

        if (label.includes("all room")) {
          row.style.display = "";
        } else if (label.includes("booked")) {
          row.style.display = status === "booked" ? "" : "none";
        } else if (label.includes("available")) {
          row.style.display = status === "available" ? "" : "none";
        }
      });
    });
  });
});
