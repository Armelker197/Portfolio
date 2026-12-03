// Portfolio BUT Informatique – Armel Kermanac’h

document.addEventListener("DOMContentLoaded", () => {
  // --- Menu mobile ---
  const toggle = document.querySelector(".nav-toggle");
  const links = document.getElementById("nav-links");

  const closeMenu = () => {
    links.classList.remove("is-open");
    toggle.setAttribute("aria-expanded", "false");
    toggle.setAttribute("aria-label", "Ouvrir le menu");
  };

  toggle.addEventListener("click", () => {
    const open = links.classList.toggle("is-open");
    toggle.setAttribute("aria-expanded", String(open));
    toggle.setAttribute("aria-label", open ? "Fermer le menu" : "Ouvrir le menu");
  });

  links.querySelectorAll("a").forEach((a) => a.addEventListener("click", closeMenu));

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && links.classList.contains("is-open")) {
      closeMenu();
      toggle.focus();
    }
  });

  // --- Lien actif dans le menu selon la section visible ---
  const navLinks = [...links.querySelectorAll('a[href^="#"]')];
  const sections = navLinks
    .map((a) => document.querySelector(a.getAttribute("href")))
    .filter(Boolean);

  if ("IntersectionObserver" in window) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          navLinks.forEach((a) => {
            const active = a.getAttribute("href") === "#" + entry.target.id;
            a.classList.toggle("is-active", active);
            if (active) a.setAttribute("aria-current", "true");
            else a.removeAttribute("aria-current");
          });
        });
      },
      { rootMargin: "-45% 0px -50% 0px" }
    );
    sections.forEach((s) => observer.observe(s));
  }

  // --- Page projet : affiche le projet demandé via ?p=identifiant ---
  const articles = [...document.querySelectorAll("article[data-projet]")];
  if (articles.length) {
    const id = new URLSearchParams(location.search).get("p");
    const actif = articles.find((a) => a.dataset.projet === id);

    if (actif) {
      actif.hidden = false;
      const h1 = actif.querySelector("h1");
      if (h1) document.title = h1.textContent.trim() + " – Armel Kermanac’h";
      document.querySelectorAll(".other-projects a").forEach((a) => {
        const lien = new URL(a.href, location.href).searchParams.get("p");
        if (lien === id) a.setAttribute("aria-current", "page");
      });
      // Les ancres (#snake-c1) n’existaient pas encore au chargement : on y va maintenant
      if (location.hash) {
        const cible = document.getElementById(decodeURIComponent(location.hash.slice(1)));
        if (cible) cible.scrollIntoView();
      }
    } else {
      document.title = "Projet introuvable – Armel Kermanac’h";
      const nf = document.getElementById("introuvable");
      if (nf) nf.hidden = false;
    }
  }

  // --- Année du copyright ---
  const year = document.getElementById("year");
  if (year) year.textContent = new Date().getFullYear();
});
