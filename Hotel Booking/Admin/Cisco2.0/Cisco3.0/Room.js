//image function
function handleImageSelect(event) {
  const file = event.target.files[0];
  if (!file) return;

  const reader = new FileReader();
  reader.onload = function (e) {
    document.getElementById("selectedImage").src = e.target.result;
    document.getElementById("imageData").value = e.target.result;
  };
  reader.readAsDataURL(file);
}

function prepareImage() {
  const encoded = document.getElementById("imageData").value;
  if (!encoded) {
    alert("Please select an image before submitting.");
    return false;
  }
  return true;
}

//fas fa-sort function
let sortDirection = {}; // To remember sort direction per column

document.querySelectorAll("th i.fa-sort").forEach((icon, index) => {
  icon.style.cursor = "pointer";
  icon.addEventListener("click", () => sortTableByColumn(index));
});

function sortTableByColumn(columnIndex) {
  const tbody = document.getElementById("roomTableBody");
  const rows = Array.from(tbody.querySelectorAll("tr"));

  const direction = sortDirection[columnIndex] === "asc" ? "desc" : "asc";
  sortDirection[columnIndex] = direction;

  const compare = (a, b) => {
    const aText = a.children[columnIndex].innerText.trim().toLowerCase();
    const bText = b.children[columnIndex].innerText.trim().toLowerCase();

    // Numeric sort fallback
    const aVal = isNaN(aText) ? aText : parseFloat(aText);
    const bVal = isNaN(bText) ? bText : parseFloat(bText);

    if (aVal < bVal) return direction === "asc" ? -1 : 1;
    if (aVal > bVal) return direction === "asc" ? 1 : -1;
    return 0;
  };

  rows.sort(compare);
  rows.forEach((row) => tbody.appendChild(row)); // Re-render sorted rows
}
