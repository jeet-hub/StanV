
const header = document.getElementById("mainHeader");
const hamburger = document.getElementById("hamburger");

window.addEventListener("scroll", () => {
    header.classList.toggle("scrolled", window.scrollY > 40);
});

hamburger.addEventListener("click", () => {
    header.classList.toggle("menu-open");
});
