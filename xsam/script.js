const menuButton = document.getElementById("menuButton");
const sidebar = document.getElementById("sidebar");
const overlay = document.getElementById("overlay");


menuButton.addEventListener("click", function () {

    sidebar.classList.toggle("show");
    overlay.classList.toggle("show");

});


overlay.addEventListener("click", function () {

    sidebar.classList.remove("show");
    overlay.classList.remove("show");

});