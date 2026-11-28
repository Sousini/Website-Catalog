document.addEventListener("DOMContentLoaded", () => {
  const menuToggle = document.getElementById("mobile-menu");
  const navList = document.querySelector(".nav-list");

  if (!menuToggle || !navList) return;

  function definirMenu(aberto) {
    menuToggle.classList.toggle("active", aberto);
    navList.classList.toggle("active", aberto);
    menuToggle.setAttribute("aria-expanded", aberto ? "true" : "false");
    menuToggle.setAttribute("aria-label", aberto ? "Fechar menu" : "Abrir menu");
  }

  menuToggle.addEventListener("click", () => {
    definirMenu(!navList.classList.contains("active"));
  });

  // Fecha o menu ao clicar num link ou com a tecla Esc
  document.querySelectorAll(".nav-list a").forEach(link => {
    link.addEventListener("click", () => definirMenu(false));
  });

  document.addEventListener("keydown", e => {
    if (e.key === "Escape" && navList.classList.contains("active")) definirMenu(false);
  });
});
