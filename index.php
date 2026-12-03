<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Armel Kermanac’h – Portfolio BUT Informatique</title>
  <meta name="description" content="Portfolio d’Armel Kermanac’h, étudiant en 3e année de BUT Informatique (parcours C : administration, gestion et exploitation des données) à l’IUT de Lannion.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
</head>
<body>

  <a class="skip-link" href="#competences">Aller aux compétences</a>

  <header class="site-header">
    <nav class="nav container" aria-label="Navigation principale">
      <a href="#accueil" class="logo-link"><img src="images/logo.png" alt="Accueil – Armel Kermanac’h" width="50" height="50" class="logo"></a>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-links" aria-label="Ouvrir le menu">
        <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
      <ul class="nav-links" id="nav-links">
        <li><a href="#competences">Compétences</a></li>
        <li><a href="#projets">Projets</a></li>
        <li><a href="#bilan">Sur moi</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>

    <!-- ===================== INTRODUCTION ===================== -->
    <section id="accueil" class="hero container">
      <div class="hero-text">
        <p class="kicker">Portfolio · BUT Informatique · IUT de Lannion</p>
        <h1>Armel Kermanac’h</h1>
        <p class="lead">Étudiant en <strong>3e année de BUT Informatique, en formation initiale</strong>, dans le parcours <strong>C – Administration, gestion et exploitation des données</strong>.</p>
        <div class="actions">
          <a href="#competences" class="btn btn-dark">Voir les compétences</a>
          <a href="mailto:armel.kermanach@outlook.fr" class="btn btn-outline">Me contacter</a>
          <a href="documents/CV_Armel_KERMANACH.pdf" class="btn btn-outline" target="_blank" rel="noopener">Mon CV</a>
        </div>
        <ul class="meta">
          <li>
            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
            Morlaix (29), Bretagne
          </li>
          <li>
            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v14H4z"/><path d="M8 9h8M8 13h5"/></svg>
            Français, anglais B2, breton B2
          </li>
        </ul>
      </div>
      <div class="hero-photo">
        <img src="images/Armel_KERMANACH.jpg" alt="Portrait d’Armel Kermanac’h" width="352" height="440">
      </div>
    </section>

    <!-- ===================== VUE D'ENSEMBLE DES 6 COMPÉTENCES ===================== -->
    <section id="competences" class="overview">
      <div class="container">
        <h2 class="section-title on-dark">Les six compétences du BUT</h2>
        <p class="section-intro on-dark">Chaque compétence est illustrée par des traces issues de mes projets, SAÉ et de mon stage.</p>

        <ul class="overview-list overview-grid">
          <li><a href="#c1" class="ov-item"><span class="ov-num">C1</span><span class="ov-tag">Réaliser</span><span class="ov-label">Réaliser un développement d’application</span></a></li>
          <li><a href="#c2" class="ov-item"><span class="ov-num">C2</span><span class="ov-tag">Optimiser</span><span class="ov-label">Optimiser des applications informatiques</span></a></li>
          <li><a href="#c3" class="ov-item"><span class="ov-num">C3</span><span class="ov-tag">Administrer</span><span class="ov-label">Administrer des systèmes informatiques communicants complexes</span></a></li>
          <li><a href="#c4" class="ov-item"><span class="ov-num">C4</span><span class="ov-tag">Gérer</span><span class="ov-label">Gérer des données de l’information</span></a></li>
          <li><a href="#c5" class="ov-item"><span class="ov-num">C5</span><span class="ov-tag">Conduire</span><span class="ov-label">Conduire un projet</span></a></li>
          <li><a href="#c6" class="ov-item"><span class="ov-num">C6</span><span class="ov-tag">Collaborer</span><span class="ov-label">Collaborer au sein d’une équipe informatique</span></a></li>
        </ul>
      </div>
    </section>

    <div class="container comp-wrap">

      <!-- ===================== C1 RÉALISER ===================== -->
      <section id="c1" class="comp" aria-labelledby="c1-title">
        <header class="comp-head">
          <div class="comp-id"><span class="comp-num">C1</span><span class="tag tag-comp">réaliser</span></div>
          <h2 id="c1-title">Réaliser un développement d’application</h2>
          <p class="comp-desc">Concevoir, coder, tester et intégrer une solution informatique qui répond aux besoins d’un client ou d’un utilisateur.</p>
        </header>

        <div class="traces">
          <a class="trace" href="projet.php?p=ildys#ildys-c1">
            <span class="trace-title">Application de statistiques pour un outil de planning</span>
            <span class="trace-meta">Stage 2e année · Fondation ILDYS</span>
          </a>

          <a class="trace" href="projet.php?p=snake#snake-c1">
            <span class="trace-title">Programmer un jeu Snake complet en C</span>
            <span class="trace-meta">Projet 1re année</span>
          </a>

          <a class="trace" href="projet.php?p=jo2024#jo2024-c1">
            <span class="trace-title">Développer un site statique sur les JO 2024</span>
            <span class="trace-meta">Projet 1re année · équipe de 4</span>
          </a>

          <a class="trace" href="projet.php?p=docker#docker-c1">
            <span class="trace-title">Programme PHP de modification d’images</span>
            <span class="trace-meta">Projet 1re année · Docker et PHP</span>
          </a>
        </div>
      </section>

      <!-- ===================== C2 OPTIMISER ===================== -->
      <section id="c2" class="comp" aria-labelledby="c2-title">
        <header class="comp-head">
          <div class="comp-id"><span class="comp-num">C2</span><span class="tag tag-comp">optimiser</span></div>
          <h2 id="c2-title">Optimiser des applications informatiques</h2>
          <p class="comp-desc">Proposer des applications optimisées selon des critères précis : temps d’exécution, coût, mémoire, choix des algorithmes et des outils.</p>
        </header>

        <div class="traces">
          <a class="trace" href="projet.php?p=publications#publications-c2">
            <span class="trace-title">Traitement des données de publications scientifiques</span>
            <span class="trace-meta">Projet 2e année · en équipe</span>
          </a>

          <a class="trace" href="projet.php?p=snake#snake-c2">
            <span class="trace-title">Automatiser le serpent avec un algorithme</span>
            <span class="trace-meta">Projet 1re année · Snake en C</span>
          </a>
        </div>
      </section>

      <!-- ===================== C3 ADMINISTRER ===================== -->
      <section id="c3" class="comp" aria-labelledby="c3-title">
        <header class="comp-head">
          <div class="comp-id"><span class="comp-num">C3</span><span class="tag tag-comp">administrer</span></div>
          <h2 id="c3-title">Administrer des systèmes informatiques communicants complexes</h2>
          <p class="comp-desc">Installer, configurer, mettre à disposition et maintenir en fonctionnement des infrastructures, des services et des réseaux.</p>
        </header>

        <div class="traces">
          <a class="trace" href="projet.php?p=docker#docker-c3">
            <span class="trace-title">Faire tourner un traitement d’images dans Docker</span>
            <span class="trace-meta">Projet 1re année · Docker et PHP</span>
          </a>
        </div>
      </section>

      <!-- ===================== C4 GÉRER ===================== -->
      <section id="c4" class="comp" aria-labelledby="c4-title">
        <header class="comp-head">
          <div class="comp-id"><span class="comp-num">C4</span><span class="tag tag-comp">gérer</span></div>
          <h2 id="c4-title">Gérer des données de l’information</h2>
          <p class="comp-desc">Concevoir, gérer, administrer et exploiter les données d’une organisation.</p>
        </header>

        <div class="traces">
          <a class="trace" href="projet.php?p=ildys#ildys-c4">
            <span class="trace-title">Données de planning et statistiques de places</span>
            <span class="trace-meta">Stage 2e année · Fondation ILDYS</span>
          </a>

          <a class="trace" href="projet.php?p=publications#publications-c4">
            <span class="trace-title">Analyse et visualisation de données scientifiques</span>
            <span class="trace-meta">Projet 2e année · en équipe</span>
          </a>

          <a class="trace" href="projet.php?p=marketplace#marketplace-c4">
            <span class="trace-title">Modélisation de la base d’une marketplace</span>
            <span class="trace-meta">Projet 2e année · équipe de 7</span>
          </a>

          <a class="trace" href="projet.php?p=football#football-c4">
            <span class="trace-title">Base de données de championnats de football</span>
            <span class="trace-meta">Projet 1re année · UML et PostgreSQL</span>
          </a>
        </div>
      </section>

      <!-- ===================== C5 CONDUIRE ===================== -->
      <section id="c5" class="comp" aria-labelledby="c5-title">
        <header class="comp-head">
          <div class="comp-id"><span class="comp-num">C5</span><span class="tag tag-comp">conduire</span></div>
          <h2 id="c5-title">Conduire un projet</h2>
          <p class="comp-desc">Satisfaire les besoins des utilisateurs en tenant compte de la chaîne de valeur du client.</p>
        </header>

        <div class="traces">
          <a class="trace" href="projet.php?p=ildys#ildys-c5">
            <span class="trace-title">Intégrer un outil au système d’information d’ILDYS</span>
            <span class="trace-meta">Stage 2e année · Fondation ILDYS</span>
          </a>

          <a class="trace" href="projet.php?p=marketplace#marketplace-c5">
            <span class="trace-title">Project owner d’une marketplace en méthode Agile</span>
            <span class="trace-meta">Projet 2e année · équipe de 7</span>
          </a>

          <a class="trace" href="projet.php?p=danse#danse-c5">
            <span class="trace-title">Planifier la création d’une application pour un club de danse</span>
            <span class="trace-meta">Projet 1re année · équipe de 4</span>
          </a>
        </div>
      </section>

      <!-- ===================== C6 COLLABORER ===================== -->
      <section id="c6" class="comp" aria-labelledby="c6-title">
        <header class="comp-head">
          <div class="comp-id"><span class="comp-num">C6</span><span class="tag tag-comp">collaborer</span></div>
          <h2 id="c6-title">Collaborer au sein d’une équipe informatique</h2>
          <p class="comp-desc">Développer les aptitudes pour travailler efficacement en équipe.</p>
        </header>

        <div class="traces">
          <a class="trace" href="projet.php?p=marketplace#marketplace-c6">
            <span class="trace-title">Faire le lien entre le besoin et une équipe de sept</span>
            <span class="trace-meta">Projet 2e année · project owner</span>
          </a>

          <a class="trace" href="projet.php?p=danse#danse-c6">
            <span class="trace-title">Premier projet en équipe de quatre</span>
            <span class="trace-meta">Projet 1re année · club de danse</span>
          </a>

          <a class="trace" href="projet.php?p=jo2024#jo2024-c6">
            <span class="trace-title">Construire un site à quatre</span>
            <span class="trace-meta">Projet 1re année · JO 2024</span>
          </a>
        </div>
      </section>
    </div>

    <!-- ===================== PROJETS × COMPÉTENCES ===================== -->
    <section id="projets" class="section container">
      <h2 class="section-title">Mes projets et les compétences mobilisées</h2>
      <p class="section-intro">Chaque projet apporte des preuves pour une ou plusieurs compétences.</p>

      <div class="matrix-wrap" tabindex="0" role="region" aria-label="Tableau des projets et des compétences">
        <table class="matrix">
          <thead>
            <tr>
              <th scope="col">Projet</th>
              <th scope="col"><a href="#c1">réaliser</a></th>
              <th scope="col"><a href="#c2">optimiser</a></th>
              <th scope="col"><a href="#c3">administrer</a></th>
              <th scope="col"><a href="#c4">gérer</a></th>
              <th scope="col"><a href="#c5">conduire</a></th>
              <th scope="col"><a href="#c6">collaborer</a></th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th scope="row"><a href="projet.php?p=ildys">Statistiques de planning</a><span>Stage 2e année · ILDYS</span></th>
              <td><span class="dot" role="img" aria-label="oui"></span></td><td></td><td></td><td><span class="dot" role="img" aria-label="oui"></span></td><td><span class="dot" role="img" aria-label="oui"></span></td><td></td>
            </tr>
            <tr>
              <th scope="row"><a href="projet.php?p=marketplace">Marketplace régionale</a><span>Projet 2e année · project owner</span></th>
              <td></td><td></td><td></td><td><span class="dot" role="img" aria-label="oui"></span></td><td><span class="dot" role="img" aria-label="oui"></span></td><td><span class="dot" role="img" aria-label="oui"></span></td>
            </tr>
            <tr>
              <th scope="row"><a href="projet.php?p=publications">Publications scientifiques</a><span>Projet 2e année</span></th>
              <td></td><td><span class="dot" role="img" aria-label="oui"></span></td><td></td><td><span class="dot" role="img" aria-label="oui"></span></td><td></td><td></td>
            </tr>
            <tr>
              <th scope="row"><a href="projet.php?p=danse">Planning d’un club de danse</a><span>Projet 1re année · équipe de 4</span></th>
              <td></td><td></td><td></td><td></td><td><span class="dot" role="img" aria-label="oui"></span></td><td><span class="dot" role="img" aria-label="oui"></span></td>
            </tr>
            <tr>
              <th scope="row"><a href="projet.php?p=football">Championnats de football</a><span>Projet 1re année · base de données</span></th>
              <td></td><td></td><td></td><td><span class="dot" role="img" aria-label="oui"></span></td><td></td><td></td>
            </tr>
            <tr>
              <th scope="row"><a href="projet.php?p=snake">Snake automatisé</a><span>Projet 1re année · C</span></th>
              <td><span class="dot" role="img" aria-label="oui"></span></td><td><span class="dot" role="img" aria-label="oui"></span></td><td></td><td></td><td></td><td></td>
            </tr>
            <tr>
              <th scope="row"><a href="projet.php?p=jo2024">Site sur les JO 2024</a><span>Projet 1re année · équipe de 4</span></th>
              <td><span class="dot" role="img" aria-label="oui"></span></td><td></td><td></td><td></td><td></td><td><span class="dot" role="img" aria-label="oui"></span></td>
            </tr>
            <tr>
              <th scope="row"><a href="projet.php?p=docker">Conversion d’images</a><span>Projet 1re année · Docker et PHP</span></th>
              <td><span class="dot" role="img" aria-label="oui"></span></td><td></td><td><span class="dot" role="img" aria-label="oui"></span></td><td></td><td></td><td></td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="toolbox">
        <h3 class="sub-title">Boîte à outils</h3>
        <dl class="tools">
          <div><dt>Bases de données</dt><dd>PostgreSQL, modélisation UML</dd></div>
          <div><dt>Langages</dt><dd>Python, Java, C, C++</dd></div>
          <div><dt>Web</dt><dd>HTML, CSS, PHP, JavaScript</dd></div>
          <div><dt>Outils</dt><dd>Docker, GitHub, Figma, Microsoft 365, Atlassian</dd></div>
        </dl>
      </div>
    </section>

    <!-- ===================== PLUS D'INFORMATIONS ===================== -->
    <section id="bilan" class="section container narrow">
      <h2 class="section-title">Plus d'informations</h2>
      <div class="extras">
        <div>
          <h3 class="sub-title">Langues</h3>
          <dl class="langs">
            <div><dt>Français</dt><dd>Natif</dd></div>
            <div><dt>Anglais</dt><dd>B2</dd></div>
            <div><dt>Breton</dt><dd>B2</dd></div>
          </dl>
        </div>
        <div>
          <h3 class="sub-title">Qualités</h3>
          <ul class="pills pills-soft">
            <li>Calme</li><li>Organisé</li><li>Efficace</li><li>Ouvert d’esprit</li>
          </ul>
        </div>
        <div>
          <h3 class="sub-title">Centres d’intérêt</h3>
          <ul class="pills pills-outline">
            <li>Jeux de société</li><li>Comédies musicales</li><li>Jeux vidéo et modding</li>
          </ul>
        </div>
      </div>
    </section>
  </main>

  <!-- ===================== CONTACT ===================== -->
  <footer id="contact" class="site-footer">
    <div class="container footer-inner">
      <h2>Un stage en analyse de données ? Parlons-en.</h2>
      <div class="actions">
        <a href="mailto:armel.kermanach@outlook.fr" class="btn btn-light">
          <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
          armel.kermanach@outlook.fr
        </a>
        <a href="tel:+33781800348" class="btn btn-ghost">
          <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></svg>
          +33 (0)7 81 80 03 48
        </a>
        <a href="https://www.linkedin.com/in/armel-kermanac-h-97b547358" class="btn btn-ghost" target="_blank" rel="noopener">
          <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10v7M8 7v.01M12 17v-4a2 2 0 0 1 4 0v4M12 10v7"/></svg>
          LinkedIn
        </a>
      </div>
      <div class="footer-bottom">
        <span>© <span id="year">2026</span> Armel Kermanac’h · Site réalisé en HTML, CSS, PHP et JavaScript</span>
      </div>
    </div>
  </footer>

</body>
</html>
