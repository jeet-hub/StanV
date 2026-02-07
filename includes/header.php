<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stan Ventures</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
</head>
<body>

<header class="header" id="mainHeader">
    <div class="nav-container">

        <!-- LOGO -->
        <div class="logo">
            <img src="assets/images/logo.png" alt="Stan Ventures">
        </div>

        <!-- DESKTOP NAV -->
        <nav class="nav-links">
            <a href="#services">Services <i class="fa-solid fa-chevron-down"></i></a>
            <a href="#">Resources <i class="fa-solid fa-chevron-down"></i></a>
            <a href="#">Case Studies</a>
            <a href="#">About Us <i class="fa-solid fa-chevron-down"></i></a>
        </nav>

        <!-- CTA -->
        <a href="#" class="btn-primary desktop-only">Get a Proposal</a>

        <!-- HAMBURGER -->
        <div class="hamburger" id="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>

    </div>

    <!-- MOBILE MENU -->
    <div class="mobile-menu" id="mobileMenu">
        <a href="#">Services</a>
        <a href="#">Resources</a>
        <a href="#">Case Studies</a>
        <a href="#">About Us</a>
        <a href="#" class="mobile-btn">Get a Proposal</a>
    </div>
</header>

<script>
    const header = document.getElementById("mainHeader");
const hamburger = document.getElementById("hamburger");

window.addEventListener("scroll", () => {
    header.classList.toggle("scrolled", window.scrollY > 40);
});

hamburger.addEventListener("click", () => {
    header.classList.toggle("menu-open");
});

</script>


<!-- <header class="header">
    <div class="container nav">
        <div class="logo">Stan Ventures</div>
        <nav>
            <a href="#">Services</a>
            <a href="#">Resources</a>
            <a href="#">Case Studies</a>
            <a href="#">About</a>
        </nav>
        <a class="btn-primary" href="#">Get a Proposal</a>
    </div>
</header> -->
