function showForm(formId) {
  document
    .querySelectorAll(".form-box")
    .forEach((form) => form.classList.remove("active"));
  document.getElementById(formId).classList.add("active");
}

// navigation responsiveness
const menuIcon = document.querySelector(".menu-icon");
const navLinks = document.querySelector(".nav-links");
let menuOpen = false;

menuIcon.addEventListener("click", () => {
  if (!menuOpen) {
    navLinks.style.display = "block";
    menuOpen = true;
  } else if (menuOpen == true) {
    navLinks.style.display = "none";
    menuOpen = false;
  }
});
