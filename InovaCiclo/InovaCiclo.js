// Função para abrir e fechar o menu lateral
function toggleMenu() {
    var sidenav = document.getElementById("mySidenav");
    if (sidenav.style.width === "250px") {
        sidenav.style.width = "0";
    } else {
        sidenav.style.width = "250px";
    }
    sidenav.style.backgroundColor = "#D86E8A";
}