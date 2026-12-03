<?php
require dirname(__DIR__) . '/inc/site.php';
$page = site_page('/a-propos');
site_page_start($page);
?>
<section class="phead">
  <div class="wrap">
    <?= site_breadcrumb_html($page) ?>
    <span class="eyebrow" style="margin-top:22px">À propos</span>
    <h1>Théo Birost, développeur web freelance</h1>
    <p class="lead">Je conçois et développe des sites et des applications web, seul, de la première discussion à la mise en ligne. Voici qui je suis, comment je travaille, et de quoi vous pouvez vous assurer avant de me confier un projet.</p>
    <div class="phead__cta">
      <a href="/#contact" class="btn btn-accent btn-lg">Demander un devis gratuit</a>
      <a href="https://cal.com/birostweb" class="btn btn-ghost btn-lg">Appel de 15 min</a>
    </div>
  </div>
</section>

<section class="psec">
  <div class="wrap psec__grid">
    <div class="prose">
      <h2>Qui je suis</h2>
      <p>Je suis développeur web full-stack, installé à Bréviandes (10450), dans l’agglomération de Troyes. J’exerce en micro-entreprise sous le nom <strong>Birostweb</strong> et je travaille avec des clients partout en France, à distance. Voir aussi <a href="/developpeur-web-troyes">développeur web à Troyes</a>.</p>
      <p>Mon envie de faire du web vient du lycée : un premier projet en HTML et CSS, et le plaisir de voir une page prendre forme à partir de quelques lignes de code. J’en ai fait mes études, puis mon métier.</p>

      <h2 style="margin-top:34px">Mon parcours</h2>
      <ul>
        <li><strong>BUT MMI</strong> (Métiers du Multimédia et de l’Internet), à l’IUT de Troyes, de 2023 à 2026.</li>
        <li><strong>Stage à l’AER BFC, Dijon</strong>, du 20 avril au 19 juin 2026 (9 semaines) : contribution à la refonte d’un site internet, avec un travail sur le <a href="/realisations/hydrogen-business-for-climate">Forum Hydrogen Business for Climate</a>.</li>
        <li><strong>Stage à la SCI Birost</strong>, du 22 juin au 15 août 2026 (8 semaines) : développement web et communication digitale. J’y ai créé le site de réservation de deux logements touristiques, <a href="/realisations/maison-du-bonheur">Maison du Bonheur</a>, géré leur communication digitale et participé à leur promotion publicitaire.</li>
      </ul>

      <h2 style="margin-top:34px">Ma méthode</h2>
      <ol class="psteps">
        <li><b>On échange</b>Je cherche d’abord à comprendre votre activité, vos objectifs et votre budget. Vous recevez un devis clair sous 48h, sans engagement.</li>
        <li><b>Design et développement</b>Je vous montre des maquettes, vous les validez, puis je développe. Rien n’avance sans votre feu vert.</li>
        <li><b>Mise en ligne et suivi</b>Tests, tour du propriétaire, puis évolution du site selon vos besoins.</li>
      </ol>

      <h2 style="margin-top:34px">Mes outils</h2>
      <div class="tags">
        <span class="tag">Vue 3</span><span class="tag">Vite</span><span class="tag">JavaScript</span><span class="tag">Tailwind</span><span class="tag">Node.js</span><span class="tag">MySQL</span><span class="tag">PHP</span><span class="tag">WordPress</span><span class="tag">Docker</span><span class="tag">Figma</span>
      </div>
      <p style="margin-top:14px">Je choisis l’outil selon votre besoin : du code sur mesure quand il faut de la précision, WordPress quand vous voulez modifier vos contenus vous-même.</p>

      <h2 style="margin-top:34px">Vérifiez par vous-même</h2>
      <ul>
        <li>SIRET <strong>108 892 993 00016</strong>, détaillé dans les <a href="/mentions-legales.html">mentions légales</a>.</li>
        <li>Mon code sur <a href="https://github.com/tbirostweb" rel="noopener">GitHub</a>.</li>
        <li>Mon profil <a href="https://www.linkedin.com/company/birostweb/" rel="noopener">LinkedIn</a> et mon compte <a href="https://www.instagram.com/birost.web/" rel="noopener">Instagram</a>.</li>
        <li>Des sites en ligne que vous pouvez ouvrir : <a href="/realisations">mes réalisations</a>.</li>
      </ul>
      <p>Je n’affiche pas d’avis clients pour l’instant, faute d’en avoir à vous montrer. Les sites présentés dans mes <a href="/realisations">réalisations</a> sont en ligne : vous pouvez les consulter vous-même.</p>

      <h2 style="margin-top:34px">Pourquoi travailler avec un indépendant ?</h2>
      <p>Vous parlez à la personne qui écrit le code. Les décisions vont vite, il n’y a pas de relais entre un commercial et un développeur, et vous savez toujours qui répond. En contrepartie, je suis seul : je cadre donc chaque projet dans un devis précis, avec un périmètre et un délai écrits. Le code livré vous appartient ensuite (voir les <a href="/cgv.html">CGV</a>).</p>
      <p>Pour savoir ce que je propose : <a href="/creation-site-vitrine">site vitrine</a>, <a href="/refonte-site-web">refonte</a>, <a href="/boutique-en-ligne">boutique en ligne</a>, <a href="/landing-page">landing page</a>.</p>
    </div>
    <aside class="aside">
      <img class="portrait-sm" src="<?= asset('/img/theo-birost-800.webp') ?>" alt="Portrait de Théo Birost, développeur web freelance" width="800" height="1000" decoding="async">
      <div class="facts" style="grid-template-columns:1fr">
        <div class="fact"><span class="fact__k">Statut</span><span class="fact__v">Micro-entreprise Birostweb</span></div>
        <div class="fact"><span class="fact__k">Basé à</span><span class="fact__v">Bréviandes (10450)</span></div>
        <div class="fact"><span class="fact__k">Contact</span><span class="fact__v">contact@theo-birost.fr</span></div>
      </div>
      <a href="/#contact" class="btn btn-accent">Demander un devis gratuit</a>
    </aside>
  </div>
</section>

<section class="psec">
  <div class="wrap">
    <div class="prose"><h2>À voir aussi</h2></div>
    <div class="related">
      <a class="rcard" href="/realisations"><span class="rcard__k">Réalisations</span><span class="rcard__t">Projets en ligne</span><span class="rcard__d">Sites clients et applications, avec le contexte et mon rôle.</span></a>
      <a class="rcard" href="/creation-site-vitrine"><span class="rcard__k">Offre</span><span class="rcard__t">Création de site vitrine</span><span class="rcard__d">Un site clair pour présenter votre activité.</span></a>
      <a class="rcard" href="/creation-site-internet-aube"><span class="rcard__k">Zone</span><span class="rcard__t">Création de site dans l’Aube</span><span class="rcard__d">Pour les petites structures du département.</span></a>
    </div>
  </div>
</section>
<?php site_page_end($page, 'Un projet à me confier ?');
