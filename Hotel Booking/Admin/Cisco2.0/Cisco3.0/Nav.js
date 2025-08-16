//highlight the navigator
document.addEventListener("DOMContentLoaded", () => {
  const navLinks = document.querySelectorAll(".nav a");
  const currentPath = window.location.pathname;

  navLinks.forEach((link) => {
    // Automatically highlight the link matching current path
    if (link.getAttribute("href") === currentPath) {
      link.classList.add("active");
    }

    link.addEventListener("click", (e) => {
      // Optional: Prevent page reload if already on the page
      if (link.getAttribute("href") === currentPath) {
        e.preventDefault();
      }

      // Remove 'active' from all links
      navLinks.forEach((l) => l.classList.remove("active"));

      // Add 'active' to the clicked one
      link.classList.add("active");
    });

    // Accessibility enhancement: focus style
    link.addEventListener("focus", () => {
      link.classList.add("focus-visible");
    });
    link.addEventListener("blur", () => {
      link.classList.remove("focus-visible");
    });
  });
});
