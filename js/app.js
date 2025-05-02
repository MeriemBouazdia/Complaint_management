// Wait for the DOM to be fully loaded
document.addEventListener("DOMContentLoaded", function () {
  const toggleBtn = document.getElementById("toggle-btn");
  const sidebar = document.getElementById("sidebar");
  const body = document.body;
  
  // Sidebar toggle
  if (toggleBtn && sidebar) {
    toggleBtn.addEventListener("click", function () {
      sidebar.classList.toggle("collapsed");
      body.classList.toggle("sidebar-collapsed"); // Important: use a consistent class name
    });
  }

  // Submit button logic
  const submitBtn = document.querySelector(".submit");
  if (submitBtn) {
    submitBtn.addEventListener("click", function () {
      submitBtn.classList.add("active");
    });
  }

  // Dropdown toggle logic
  const dropdownToggleBtn = document.getElementById("dropdownToggle");
  const menu = document.getElementById("dropdownMenu");

  if (dropdownToggleBtn && menu) {
    dropdownToggleBtn.addEventListener("click", function () {
      menu.classList.toggle("visible");
    });
  }
});

// Function for external menu toggle
function toggleMenu() {
  const menu = document.getElementById("dropdownMenu");
  if (menu) {
    menu.classList.toggle("visible");
  }
}
