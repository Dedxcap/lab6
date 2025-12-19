document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("header").innerHTML = `
    <nav class="navbar">
    <div class="logo">YumNum</div>
    <ul class="nav-links" id="navLinks">
        <li><a href="index.html">Home</a></li>
        <li><a href="about.html">About Us</a></li>
        <li><a href="contact.html">Contact</a></li>
    </ul>
    <div class="hamburger" onclick="toggleMenu()">☰</div>
    </nav>`;});

function toggleMenu() {
    document.getElementById("navLinks").classList.toggle("active");}