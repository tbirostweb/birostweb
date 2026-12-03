<?php
require dirname(__DIR__) . '/inc/site.php';
$page = site_page('/realisations');
site_page_start($page);
?>
<section class="phead">
  <div class="wrap">
    <?= site_breadcrumb_html($page) ?>
    <span class="eyebrow" style="margin-top:22px">Réalisations</span>
    <h1>Réalisations : sites et applications web</h1>
    <p class="lead">Deux sites réalisés pour des clients pendant mes stages, deux projets personnels et quelques expériences en ligne. Pour chacun, vous trouvez le contexte, mon rôle et les choix techniques, expliqués simplement.</p>
    <div class="phead__cta">
      <a href="/#contact" class="btn btn-accent btn-lg">Parler de votre projet</a>
      <a href="/a-propos" class="btn btn-ghost btn-lg">Qui je suis</a>
    </div>
  </div>
</section>

<section class="psec">
  <div class="wrap">
    <div class="prose">
      <h2>Les études de cas</h2>
      <p>Je suis développeur web freelance. Les projets ci-dessous sont en ligne : vous pouvez les ouvrir et juger par vous-même. Deux sont des projets clients menés pendant un stage, deux sont des projets personnels, présentés comme tels.</p>
    </div>
    <div class="related" style="margin-top:24px">
      <a class="rcard" href="/realisations/maison-du-bonheur">
        <img class="case-shot" src="<?= asset('/img/maisondubonheur.webp') ?>" alt="Page d’accueil du site Maison du Bonheur, deux appartements meublés à Troyes et Sainte-Savine" width="1400" height="875" decoding="async">
        <span class="rcard__k">Projet client · Site vitrine</span>
        <span class="rcard__t">Maison du Bonheur</span>
        <span class="rcard__d">Le site de deux logements touristiques à Troyes et Sainte-Savine, pensé pour mener jusqu’à la réservation. Voir l’<span class="inline-link">étude de cas Maison du Bonheur</span>.</span>
      </a>
      <a class="rcard" href="/realisations/hydrogen-business-for-climate">
        <img class="case-shot" src="<?= asset('/img/hydrogen_website.webp') ?>" alt="Site du forum Hydrogen Business for Climate, refonte bilingue français et anglais" width="1400" height="804" loading="lazy" decoding="async">
        <span class="rcard__k">Projet client · Refonte WordPress</span>
        <span class="rcard__t">Hydrogen Business for Climate</span>
        <span class="rcard__d">La refonte du site d’un forum B2B international de la filière hydrogène, pour l’agence économique régionale de Bourgogne-Franche-Comté. Voir l’<span class="inline-link">étude de cas Hydrogen Business for Climate</span>.</span>
      </a>
      <a class="rcard" href="/realisations/generique">
        <img class="case-shot" src="<?= asset('/img/generique.webp') ?>" alt="Application web Générique, index de films, d’interprètes et de réalisateurs" width="1400" height="875" loading="lazy" decoding="async">
        <span class="rcard__k">Projet personnel · Application web</span>
        <span class="rcard__t">Générique</span>
        <span class="rcard__d">Un index de films, d’interprètes et de réalisateurs avec recherche instantanée. Voir l’<span class="inline-link">étude de cas de l’application Générique</span>.</span>
      </a>
      <a class="rcard" href="/realisations/jeu-du-clicker">
        <img class="case-shot" src="<?= asset('/img/clicker_img.webp') ?>" alt="Jeu du clicker, jeu de clic old-school avec améliorations et classement" width="1400" height="741" loading="lazy" decoding="async">
        <span class="rcard__k">Projet personnel · Jeu web</span>
        <span class="rcard__t">Jeu du clicker</span>
        <span class="rcard__d">Un jeu de clic old-school : front, back et déploiement Docker faits maison. Voir l’<span class="inline-link">étude de cas du jeu du clicker</span>.</span>
      </a>
    </div>
  </div>
</section>

<section class="psec">
  <div class="wrap psec__grid">
    <div class="prose">
      <h2>Ce que ces projets montrent</h2>
      <p>Les deux projets clients couvrent deux situations fréquentes. Maison du Bonheur est une création de site de zéro, pour une activité locale : c’est ce que je propose dans l’offre <a href="/creation-site-vitrine">site vitrine sur mesure</a>. Hydrogen Business for Climate est la reprise complète d’un site existant, sur un contenu dense et en deux langues : c’est le sujet de l’offre <a href="/refonte-site-web">refonte de site web</a>.</p>
      <p>Les deux projets personnels montrent ce que je sais construire quand il n’y a pas de cadre imposé : une application avec recherche et données, et un jeu complet avec serveur. Si vous avez un besoin plus spécifique, la logique est la même que pour l’<a href="/#offres">application web sur mesure</a>.</p>
      <p>Aucun avis client n’est affiché ici : je préfère vous montrer des sites en ligne que vous pouvez vérifier. <?= todo('résultats vérifiables (trafic, réservations, retours du client…) à fournir pour les études de cas') ?></p>

      <h2 style="margin-top:34px">Autres projets</h2>
      <p>Des expériences plus courtes, hébergées à part. Elles n’ont pas de page dédiée, mais elles sont en ligne et vous pouvez les essayer.</p>
      <ul>
        <li><strong><a href="https://onepage.birostweb.fr" target="_blank" rel="noopener">One Page Challenge</a></strong> : un défi personnel, concevoir et coder une landing page complète en une heure, en partant de zéro. Quatre pages à ce jour (e-commerce, voyage, tech, SaaS). Vue 3, Vite, Tailwind, HTML.</li>
        <li><strong><a href="https://jeu.birostweb.fr/" target="_blank" rel="noopener">Sidequest</a></strong> : une collection de mini-jeux dans le navigateur : dactylographie, lancer de dés, morpion et Snake.</li>
        <li><strong><a href="https://carte.theo-birost.fr" target="_blank" rel="noopener">Empire Culturel</a></strong> : un jeu incrémental de collection de monuments, avec boosters, arbre technologique, classement et sauvegarde locale. Vue 3, Tailwind, JavaScript.</li>
        <li><strong><a href="https://portfolio.theo-birost.fr" target="_blank" rel="noopener">Portfolio template</a></strong> : un modèle de portfolio en Tailwind et PHP, multilingue français et anglais, facile à reprendre.</li>
      </ul>
      <p>Le One Page Challenge est le plus proche d’une commande réelle : il montre ma façon de construire vite une page claire. Si c’est ce que vous cherchez, voyez l’offre <a href="/landing-page">landing page</a>.</p>
    </div>
    <aside class="aside">
      <div class="facts" style="grid-template-columns:1fr">
        <div class="fact"><span class="fact__k">Projets clients</span><span class="fact__v">2, réalisés pendant des stages</span></div>
        <div class="fact"><span class="fact__k">Projets personnels</span><span class="fact__v">2 études de cas, 4 projets secondaires</span></div>
        <div class="fact"><span class="fact__k">Base</span><span class="fact__v">Bréviandes, près de Troyes, clients partout en France à distance</span></div>
      </div>
      <a href="/#contact" class="btn btn-accent">Demander un devis gratuit</a>
    </aside>
  </div>
</section>

<section class="psec">
  <div class="wrap">
    <div class="prose"><h2>À voir aussi</h2></div>
    <div class="related">
      <a class="rcard" href="/creation-site-vitrine"><span class="rcard__k">Offre</span><span class="rcard__t">Création de site vitrine</span><span class="rcard__d">Présenter votre activité et donner envie de vous contacter.</span></a>
      <a class="rcard" href="/refonte-site-web"><span class="rcard__k">Offre</span><span class="rcard__t">Refonte de site web</span><span class="rcard__d">Repenser un site existant : design, vitesse, mobile, référencement.</span></a>
      <a class="rcard" href="/a-propos"><span class="rcard__k">À propos</span><span class="rcard__t">Qui je suis</span><span class="rcard__d">Mon parcours, mes outils et ma façon de travailler.</span></a>
    </div>
  </div>
</section>
<?php site_page_end($page, 'Un projet à réaliser ?');
