<?php
// Projets disponibles, du plus ancien au plus récent : identifiant => [titre, contexte]
$projets = [
  'snake'        => ['Jeu Snake automatisé en C', 'Projet de 1re année · langage C'],
  'football'     => ['Base de données de championnats de football', 'Projet de 1re année · UML et PostgreSQL'],
  'danse'        => ['Planification d’une application pour un club de danse', 'Projet de 1re année · équipe de 4'],
  'jo2024'       => ['Site internet statique sur les JO 2024', 'Projet de 1re année · équipe de 4'],
  'docker'       => ['Conversion d’images avec Docker et PHP', 'Projet de 1re année · Docker et PHP'],
  'publications' => ['Analyse et visualisation de données scientifiques', 'Projet de 2e année · en équipe'],
  'marketplace'  => ['Création d’une marketplace régionale', 'Projet de 2e année · équipe de 7 · project owner'],
  'ildys'        => ['Application de statistiques liée à un outil de planning', 'Stage de 2e année · Fondation ILDYS, Roscoff'],
];

$p = isset($_GET['p']) ? (string) $_GET['p'] : '';
$existe = array_key_exists($p, $projets);

if (!$existe) {
  http_response_code(404);
}

$titre = $existe ? $projets[$p][0] . ' – Armel Kermanac’h' : 'Projet introuvable – Armel Kermanac’h';
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre) ?></title>
  <meta name="description" content="Projet présenté dans le portfolio BUT Informatique d’Armel Kermanac’h.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
</head>
<body>

  <a class="skip-link" href="#contenu">Aller au contenu</a>

  <header class="site-header">
    <nav class="nav container" aria-label="Navigation principale">
      <a href="index.php" class="logo-link"><img src="images/logo.png" alt="Accueil – Armel Kermanac’h" width="50" height="50" class="logo"></a>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-links" aria-label="Ouvrir le menu">
        <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
      <ul class="nav-links" id="nav-links">
        <li><a href="index.php#competences">Compétences</a></li>
        <li><a href="index.php#projets">Projets</a></li>
        <li><a href="index.php#bilan">Sur moi</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main id="contenu" class="container project-page">
    <a href="index.php#competences" class="back-link">
      <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
      Retour aux compétences
    </a>

    <?php if (!$existe): ?>
      <!-- Message affiché si le projet demandé n’existe pas -->
      <h1 class="not-found-title">Projet introuvable</h1>
      <p class="not-found">Ce projet n’existe pas. Choisissez un projet dans la liste ci-dessous.</p>
    <?php endif; ?>

    <!-- ===================== PROJET : snake (1re année) ===================== -->
    <?php if ($p === 'snake'): ?>
    <article class="project" data-projet="snake" aria-labelledby="titre-snake">
      <header class="project-head">
        <p class="kicker">Projet de 1re année · langage C</p>
        <h1 id="titre-snake">Jeu Snake automatisé en C</h1>
        <p class="lead-2">Création du jeu Snake en langage C, puis automatisation de la partie : le serpent se déplace seul, sans intervention du joueur.</p>
        <ul class="tags"><li>C</li><li>Algorithmique</li></ul>
        <div class="project-comps">
          <span class="project-comps-label">Compétences mobilisées</span>
          <ul class="comp-chips"><li><a href="#snake-c1" class="tag tag-comp">réaliser</a></li><li><a href="#snake-c2" class="tag tag-comp">optimiser</a></li></ul>
        </div>
      </header>

      <section class="project-comp" id="snake-c1" data-comp="c1">
        <div class="comp-id"><span class="comp-num">C1</span><a href="index.php#c1" class="tag tag-comp">réaliser</a></div>
        <h2>Réaliser un développement d’application</h2>
        <h3 class="trace-angle">Programmer un jeu Snake complet en C</h3>
        <dl class="star">
          <div><dt>Situation</dt><dd>Projet de 1re année de BUT Informatique, en langage C.</dd></div>
          <div><dt>Tâche</dt><dd>Programmer un jeu Snake jouable : déplacement du serpent, apparition de la nourriture, croissance du serpent et détection des collisions.</dd></div>
        </dl>
        <ul class="tags"><li>C</li></ul>
      </section>

      <section class="project-comp" id="snake-c2" data-comp="c2">
        <div class="comp-id"><span class="comp-num">C2</span><a href="index.php#c2" class="tag tag-comp">optimiser</a></div>
        <h2>Optimiser des applications informatiques</h2>
        <h3 class="trace-angle">Automatiser le serpent avec un algorithme</h3>
        <dl class="star">
          <div><dt>Situation</dt><dd>Une fois le jeu fonctionnel, la seconde partie du projet consistait à le faire jouer seul.</dd></div>
          <div><dt>Tâche</dt><dd>Concevoir un algorithme qui choisit les déplacements du serpent pour atteindre la nourriture en évitant les collisions.</dd></div>
        </dl>
        <ul class="tags"><li>C</li><li>Algorithmique</li></ul>
      </section>
    </article>
    <?php endif; ?>

    <!-- ===================== PROJET : football (1re année) ===================== -->
    <?php if ($p === 'football'): ?>
    <article class="project" data-projet="football" aria-labelledby="titre-football">
      <header class="project-head">
        <p class="kicker">Projet de 1re année · UML et PostgreSQL</p>
        <h1 id="titre-football">Base de données de championnats de football</h1>
        <p class="lead-2">Conception d’une base de données sur des championnats de football, de la modélisation UML jusqu’à sa mise en place sous PostgreSQL.</p>
        <ul class="tags"><li>UML</li><li>PostgreSQL</li><li>SQL</li></ul>
        <div class="project-comps">
          <span class="project-comps-label">Compétences mobilisées</span>
          <ul class="comp-chips"><li><a href="#football-c4" class="tag tag-comp">gérer</a></li></ul>
        </div>
      </header>

      <section class="project-comp" id="football-c4" data-comp="c4">
        <div class="comp-id"><span class="comp-num">C4</span><a href="index.php#c4" class="tag tag-comp">gérer</a></div>
        <h2>Gérer des données de l’information</h2>
        <h3 class="trace-angle">De la modélisation UML à la base PostgreSQL</h3>
        <dl class="star">
          <div><dt>Situation</dt><dd>Projet de 1re année de BUT Informatique portant sur des championnats de football.</dd></div>
          <div><dt>Tâche</dt><dd>Modéliser les données des championnats, puis créer la base de données correspondante.</dd></div>
        </dl>
        <ul class="tags"><li>UML</li><li>PostgreSQL</li><li>SQL</li></ul>
      </section>
    </article>
    <?php endif; ?>

    <!-- ===================== PROJET : danse (1re année) ===================== -->
    <?php if ($p === 'danse'): ?>
    <article class="project" data-projet="danse" aria-labelledby="titre-danse">
      <header class="project-head">
        <p class="kicker">Projet de 1re année · équipe de 4</p>
        <h1 id="titre-danse">Planification d’une application pour un club de danse</h1>
        <p class="lead-2">En équipe de quatre, nous avons préparé la création d’une application de planning pour un club de danse. Le projet portait sur la planification et la conception : l’application elle-même n’a pas été développée.</p>
        <ul class="tags"><li>Gestion de projet</li><li>Analyse du besoin</li><li>Planification</li></ul>
        <div class="project-comps">
          <span class="project-comps-label">Compétences mobilisées</span>
          <ul class="comp-chips"><li><a href="#danse-c5" class="tag tag-comp">conduire</a></li><li><a href="#danse-c6" class="tag tag-comp">collaborer</a></li></ul>
        </div>
      </header>

      <section class="project-comp" id="danse-c5" data-comp="c5">
        <div class="comp-id"><span class="comp-num">C5</span><a href="index.php#c5" class="tag tag-comp">conduire</a></div>
        <h2>Conduire un projet</h2>
        <h3 class="trace-angle">Planifier la création d’une application</h3>
        <dl class="star">
          <div><dt>Situation</dt><dd>Un club de danse a besoin d’un outil pour organiser son planning.</dd></div>
          <div><dt>Tâche</dt><dd>Préparer le projet de création de l’application : comprendre le besoin et planifier les étapes, sans passer au développement.</dd></div>
        </dl>
        <ul class="tags"><li>Gestion de projet</li><li>Analyse du besoin</li></ul>
      </section>

      <section class="project-comp" id="danse-c6" data-comp="c6">
        <div class="comp-id"><span class="comp-num">C6</span><a href="index.php#c6" class="tag tag-comp">collaborer</a></div>
        <h2>Collaborer au sein d’une équipe informatique</h2>
        <h3 class="trace-angle">Premier projet en équipe de quatre</h3>
        <dl class="star">
          <div><dt>Situation</dt><dd>Projet mené à quatre étudiants en 1re année.</dd></div>
          <div><dt>Tâche</dt><dd>Se répartir le travail et produire un dossier de planification commun.</dd></div>
        </dl>
        <ul class="tags"><li>Travail en équipe</li></ul>
      </section>
    </article>
    <?php endif; ?>

    <!-- ===================== PROJET : jo2024 (1re année) ===================== -->
    <?php if ($p === 'jo2024'): ?>
    <article class="project" data-projet="jo2024" aria-labelledby="titre-jo2024">
      <header class="project-head">
        <p class="kicker">Projet de 1re année · équipe de 4</p>
        <h1 id="titre-jo2024">Site internet statique sur les JO 2024</h1>
        <p class="lead-2">Création à quatre d’un site internet statique consacré aux Jeux olympiques de Paris 2024.</p>
        <ul class="tags"><li>HTML</li><li>CSS</li></ul>
        <div class="project-comps">
          <span class="project-comps-label">Compétences mobilisées</span>
          <ul class="comp-chips"><li><a href="#jo2024-c1" class="tag tag-comp">réaliser</a></li><li><a href="#jo2024-c6" class="tag tag-comp">collaborer</a></li></ul>
        </div>
      </header>

      <section class="project-comp" id="jo2024-c1" data-comp="c1">
        <div class="comp-id"><span class="comp-num">C1</span><a href="index.php#c1" class="tag tag-comp">réaliser</a></div>
        <h2>Réaliser un développement d’application</h2>
        <h3 class="trace-angle">Développer un site statique en HTML et CSS</h3>
        <dl class="star">
          <div><dt>Situation</dt><dd>Projet de 1re année : réaliser un site internet sur les JO de Paris 2024.</dd></div>
          <div><dt>Tâche</dt><dd>Concevoir et coder un site statique, lisible et cohérent sur l’ensemble de ses pages.</dd></div>
        </dl>
        <ul class="tags"><li>HTML</li><li>CSS</li></ul>
      </section>

      <section class="project-comp" id="jo2024-c6" data-comp="c6">
        <div class="comp-id"><span class="comp-num">C6</span><a href="index.php#c6" class="tag tag-comp">collaborer</a></div>
        <h2>Collaborer au sein d’une équipe informatique</h2>
        <h3 class="trace-angle">Construire un site à quatre</h3>
        <dl class="star">
          <div><dt>Situation</dt><dd>Site réalisé en équipe de quatre étudiants.</dd></div>
          <div><dt>Tâche</dt><dd>Se répartir les pages et garder un site cohérent malgré plusieurs auteurs.</dd></div>
        </dl>
        <ul class="tags"><li>Travail en équipe</li></ul>
      </section>
    </article>
    <?php endif; ?>

    <!-- ===================== PROJET : docker (1re année) ===================== -->
    <?php if ($p === 'docker'): ?>
    <article class="project" data-projet="docker" aria-labelledby="titre-docker">
      <header class="project-head">
        <p class="kicker">Projet de 1re année · Docker et PHP</p>
        <h1 id="titre-docker">Conversion d’images avec Docker et PHP</h1>
        <p class="lead-2">Programme PHP de modification et de conversion d’images, exécuté dans des conteneurs Docker.</p>
        <ul class="tags"><li>Docker</li><li>PHP</li></ul>
        <div class="project-comps">
          <span class="project-comps-label">Compétences mobilisées</span>
          <ul class="comp-chips"><li><a href="#docker-c3" class="tag tag-comp">administrer</a></li><li><a href="#docker-c1" class="tag tag-comp">réaliser</a></li></ul>
        </div>
      </header>

      <section class="project-comp" id="docker-c3" data-comp="c3">
        <div class="comp-id"><span class="comp-num">C3</span><a href="index.php#c3" class="tag tag-comp">administrer</a></div>
        <h2>Administrer des systèmes informatiques communicants complexes</h2>
        <h3 class="trace-angle">Faire tourner un traitement d’images dans Docker</h3>
        <dl class="star">
          <div><dt>Situation</dt><dd>Projet de 1re année : traiter des images à l’aide de Docker et d’un programme PHP.</dd></div>
          <div><dt>Tâche</dt><dd>Mettre en place l’environnement Docker dans lequel le programme modifie et convertit les images.</dd></div>
        </dl>
        <ul class="tags"><li>Docker</li><li>Conteneurs</li></ul>
      </section>

      <section class="project-comp" id="docker-c1" data-comp="c1">
        <div class="comp-id"><span class="comp-num">C1</span><a href="index.php#c1" class="tag tag-comp">réaliser</a></div>
        <h2>Réaliser un développement d’application</h2>
        <h3 class="trace-angle">Programme PHP de modification d’images</h3>
        <dl class="star">
          <div><dt>Situation</dt><dd>Le traitement des images est piloté par un programme écrit en PHP.</dd></div>
          <div><dt>Tâche</dt><dd>Écrire le programme qui applique les modifications et conversions voulues.</dd></div>
        </dl>
        <ul class="tags"><li>PHP</li></ul>
      </section>
    </article>
    <?php endif; ?>

    <!-- ===================== PROJET : publications (2e année) ===================== -->
    <?php if ($p === 'publications'): ?>
    <article class="project" data-projet="publications" aria-labelledby="titre-publications">
      <header class="project-head">
        <p class="kicker">Projet de 2e année · en équipe</p>
        <h1 id="titre-publications">Analyse et visualisation de données scientifiques</h1>
        <p class="lead-2">Application de gestion de publications scientifiques : plusieurs chercheurs partagent une même bibliographie, et l’application permet d’analyser ces données.</p>
        <ul class="tags"><li>PostgreSQL</li><li>HTML</li><li>CSS</li><li>PHP</li><li>JavaScript</li><li>C</li><li>Python</li></ul>
        <div class="project-comps">
          <span class="project-comps-label">Compétences mobilisées</span>
          <ul class="comp-chips"><li><a href="#publications-c2" class="tag tag-comp">optimiser</a></li><li><a href="#publications-c4" class="tag tag-comp">gérer</a></li></ul>
        </div>
      </header>

      <section class="project-comp" id="publications-c2" data-comp="c2">
        <div class="comp-id"><span class="comp-num">C2</span><a href="index.php#c2" class="tag tag-comp">optimiser</a></div>
        <h2>Optimiser des applications informatiques</h2>
        <h3 class="trace-angle">Traitement des données de publications scientifiques</h3>
        <dl class="star">
          <div><dt>Situation</dt><dd>Application de gestion d’une bibliographie partagée entre plusieurs chercheurs.</dd></div>
          <div><dt>Tâche</dt><dd>Traiter et analyser les données de publications.</dd></div>
        </dl>
        <ul class="tags"><li>C</li><li>Python</li></ul>
      </section>

      <section class="project-comp" id="publications-c4" data-comp="c4">
        <div class="comp-id"><span class="comp-num">C4</span><a href="index.php#c4" class="tag tag-comp">gérer</a></div>
        <h2>Gérer des données de l’information</h2>
        <h3 class="trace-angle">Analyse et visualisation de données scientifiques</h3>
        <dl class="star">
          <div><dt>Situation</dt><dd>Plusieurs chercheurs doivent partager et exploiter une même bibliographie.</dd></div>
          <div><dt>Tâche</dt><dd>Concevoir la base de données de l’application et analyser les données de publications.</dd></div>
        </dl>
        <ul class="tags"><li>PostgreSQL</li><li>Python</li><li>C</li><li>PHP</li><li>JavaScript</li></ul>
      </section>
    </article>
    <?php endif; ?>

    <!-- ===================== PROJET : marketplace (2e année) ===================== -->
    <?php if ($p === 'marketplace'): ?>
    <article class="project" data-projet="marketplace" aria-labelledby="titre-marketplace">
      <header class="project-head">
        <p class="kicker">Projet de 2e année · équipe de 7 · project owner · méthode Agile</p>
        <h1 id="titre-marketplace">Création d’une marketplace régionale</h1>
        <p class="lead-2">Marketplace régionale réalisée à sept selon la méthode Agile, du maquettage et de la charte graphique jusqu’au site et à sa base de données. J’y tenais le rôle de <strong>project owner</strong>.</p>
        <ul class="tags"><li>HTML</li><li>CSS</li><li>PHP</li><li>JavaScript</li><li>PostgreSQL</li><li>UML</li><li>Figma</li><li>Canva</li></ul>
        <div class="project-comps">
          <span class="project-comps-label">Compétences mobilisées</span>
          <ul class="comp-chips"><li><a href="#marketplace-c5" class="tag tag-comp">conduire</a></li><li><a href="#marketplace-c6" class="tag tag-comp">collaborer</a></li><li><a href="#marketplace-c4" class="tag tag-comp">gérer</a></li></ul>
        </div>
      </header>

      <section class="project-comp" id="marketplace-c5" data-comp="c5">
        <div class="comp-id"><span class="comp-num">C5</span><a href="index.php#c5" class="tag tag-comp">conduire</a></div>
        <h2>Conduire un projet</h2>
        <h3 class="trace-angle">Project owner d’une marketplace en méthode Agile</h3>
        <dl class="star">
          <div><dt>Situation</dt><dd>Projet de 2e année : créer une marketplace régionale en équipe de sept, selon la méthode Agile.</dd></div>
          <div><dt>Tâche</dt><dd>En tant que project owner, porter la vision du produit : définir les fonctionnalités attendues et décider de leur priorité.</dd></div>
        </dl>
        <ul class="tags"><li>Agile</li><li>Project owner</li><li>Backlog</li></ul>
      </section>

      <section class="project-comp" id="marketplace-c6" data-comp="c6">
        <div class="comp-id"><span class="comp-num">C6</span><a href="index.php#c6" class="tag tag-comp">collaborer</a></div>
        <h2>Collaborer au sein d’une équipe informatique</h2>
        <h3 class="trace-angle">Faire le lien entre le besoin et une équipe de sept</h3>
        <dl class="star">
          <div><dt>Situation</dt><dd>Développement de la marketplace à sept étudiants.</dd></div>
          <div><dt>Tâche</dt><dd>Comme project owner, transmettre le besoin à l’équipe et s’assurer que chacun avance dans la même direction.</dd></div>
        </dl>
        <ul class="tags"><li>Agile</li><li>GitHub</li><li>Atlassian</li></ul>
      </section>

      <section class="project-comp" id="marketplace-c4" data-comp="c4">
        <div class="comp-id"><span class="comp-num">C4</span><a href="index.php#c4" class="tag tag-comp">gérer</a></div>
        <h2>Gérer des données de l’information</h2>
        <h3 class="trace-angle">Modélisation de la base d’une marketplace</h3>
        <dl class="star">
          <div><dt>Situation</dt><dd>Création en équipe d’une marketplace régionale.</dd></div>
          <div><dt>Tâche</dt><dd>Modéliser et mettre en place la base de données du site.</dd></div>
        </dl>
        <ul class="tags"><li>UML</li><li>PostgreSQL</li></ul>
      </section>
    </article>
    <?php endif; ?>

    <!-- ===================== PROJET : ildys (stage 2e année) ===================== -->
    <?php if ($p === 'ildys'): ?>
    <article class="project" data-projet="ildys" aria-labelledby="titre-ildys">
      <header class="project-head">
        <p class="kicker">Stage de 2e année · Fondation ILDYS, Roscoff · avril – juillet 2026</p>
        <h1 id="titre-ildys">Application de statistiques liée à un outil de planning</h1>
        <p class="lead-2">Pendant mon stage au département informatique de la Fondation ILDYS, j’ai conçu une application de suivi statistique connectée à un outil de planification. Elle permet de visualiser le nombre de places disponibles par plateau technique sur une semaine donnée.</p>
        <ul class="tags"><li>Python</li><li>HTML</li><li>PostgreSQL</li></ul>
        <div class="project-comps">
          <span class="project-comps-label">Compétences mobilisées</span>
          <ul class="comp-chips"><li><a href="#ildys-c1" class="tag tag-comp">réaliser</a></li><li><a href="#ildys-c4" class="tag tag-comp">gérer</a></li><li><a href="#ildys-c5" class="tag tag-comp">conduire</a></li></ul>
        </div>
      </header>

      <section class="project-comp" id="ildys-c1" data-comp="c1">
        <div class="comp-id"><span class="comp-num">C1</span><a href="index.php#c1" class="tag tag-comp">réaliser</a></div>
        <h2>Réaliser un développement d’application</h2>
        <h3 class="trace-angle">Application de statistiques pour un outil de planning</h3>
        <dl class="star">
          <div><dt>Situation</dt><dd>Stage au département informatique de la Fondation ILDYS (Roscoff), d’avril à juillet 2026. La fondation utilise un outil de planification pour ses plateaux techniques.</dd></div>
          <div><dt>Tâche</dt><dd>Concevoir une application de suivi statistique connectée à cet outil, pour visualiser le nombre de places disponibles par plateau technique sur une semaine donnée.</dd></div>
        </dl>
        <ul class="tags"><li>Python</li><li>HTML</li><li>PostgreSQL</li></ul>
      </section>

      <section class="project-comp" id="ildys-c4" data-comp="c4">
        <div class="comp-id"><span class="comp-num">C4</span><a href="index.php#c4" class="tag tag-comp">gérer</a></div>
        <h2>Gérer des données de l’information</h2>
        <h3 class="trace-angle">Données de planning et statistiques de places</h3>
        <dl class="star">
          <div><dt>Situation</dt><dd>Les données de réservation de la fondation sont stockées dans son outil de planification.</dd></div>
          <div><dt>Tâche</dt><dd>Exploiter ces données pour calculer les places disponibles par plateau technique et par semaine.</dd></div>
        </dl>
        <ul class="tags"><li>PostgreSQL</li><li>Python</li><li>Statistiques</li></ul>
      </section>

      <section class="project-comp" id="ildys-c5" data-comp="c5">
        <div class="comp-id"><span class="comp-num">C5</span><a href="index.php#c5" class="tag tag-comp">conduire</a></div>
        <h2>Conduire un projet</h2>
        <h3 class="trace-angle">Intégrer un outil au système d’information d’ILDYS</h3>
        <dl class="star">
          <div><dt>Situation</dt><dd>L’application devait se connecter à l’outil de planification déjà utilisé par la fondation.</dd></div>
          <div><dt>Tâche</dt><dd>Répondre au besoin de suivi des places sans perturber l’outil existant.</dd></div>
        </dl>
        <ul class="tags"><li>Besoin utilisateur</li><li>Système d’information</li></ul>
      </section>
    </article>
    <?php endif; ?>

    <nav class="other-projects" aria-labelledby="autres-titre">
      <h2 id="autres-titre" class="sub-title">Tous les projets</h2>
      <ul>
        <?php foreach ($projets as $id => [$nom, $meta]): ?>
          <li>
            <a href="projet.php?p=<?= urlencode($id) ?>"<?= $id === $p ? ' aria-current="page"' : '' ?>>
              <span class="op-title"><?= htmlspecialchars($nom) ?></span>
              <span class="op-meta"><?= htmlspecialchars($meta) ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </main>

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
