<?php
require dirname(__DIR__, 2) . '/inc/site.php';
$page = site_page('/realisations/jeu-du-clicker');
site_page_start($page);
?>
<section class="phead">
  <div class="wrap">
    <?= site_breadcrumb_html($page) ?>
    <span class="eyebrow" style="margin-top:22px">Étude de cas · Projet personnel</span>
    <h1>Jeu du clicker : un jeu web fait de A à Z</h1>
    <p class="lead">Un jeu de clic old-school : on accumule des points, on débloque des améliorations et on se compare à un classement. C’est un projet personnel, sans client, où j’ai tout fait moi-même : l’écran, le serveur et la mise en ligne.</p>
    <div class="phead__cta">
      <a href="https://portfolio.theo-birost.fr/clicker/" class="btn btn-accent btn-lg" target="_blank" rel="noopener">Voir le site en ligne</a>
      <a href="/realisations" class="btn btn-ghost btn-lg">Toutes les réalisations</a>
    </div>
  </div>
</section>

<section class="psec">
  <div class="wrap psec__grid">
    <div class="prose">
      <img class="case-shot" src="<?= asset('/img/clicker_img.webp') ?>" alt="Jeu du clicker : jeu de clic old-school avec améliorations à débloquer et classement" width="1400" height="741" decoding="async">

      <h2 style="margin-top:34px">Contexte</h2>
      <p>Le jeu du clicker est un projet solo, lancé pour le plaisir et pour apprendre. Aucun client derrière. Un jeu de clic est simple à comprendre, mais il oblige à gérer de vraies questions de développement : enregistrer des scores, empêcher les abus, faire tourner un serveur.</p>

      <h2 style="margin-top:34px">Le besoin</h2>
      <p>Je voulais un projet complet de bout en bout, que je puisse mettre en ligne et montrer, sans dépendre d’un outil tout fait. Il fallait donc un écran qui répond immédiatement, un serveur qui retient les scores, et une mise en ligne reproductible.</p>

      <h2 style="margin-top:34px">Ce que j’ai fait</h2>
      <p>J’ai réalisé seul les trois couches du projet.</p>
      <ul>
        <li><strong>Le front</strong> : l’interface du jeu, en HTML et Tailwind, avec un style volontairement rétro.</li>
        <li><strong>Le back</strong> : un serveur en PHP qui gère les points, les améliorations à débloquer et le classement.</li>
        <li><strong>Le déploiement</strong> : le tout est emballé avec Docker.</li>
      </ul>
      <p>Pour un non-technicien : Docker met le jeu et tout ce dont il a besoin dans une « boîte » identique partout. Résultat, ce qui marche sur mon ordinateur marche aussi sur le serveur, et une mise à jour ne casse pas le reste. C’est le même principe que j’applique pour héberger un site sur un serveur dédié.</p>

      <h2 style="margin-top:34px">Résultats</h2>
      <p>Le jeu est en ligne : vous pouvez y jouer sur <a href="https://portfolio.theo-birost.fr/clicker/" target="_blank" rel="noopener">portfolio.theo-birost.fr/clicker</a>.</p>

      <h2 style="margin-top:34px">Ce que ça peut vous apporter</h2>
      <p>Ce projet n’est pas une commande client, et je ne le présente pas comme tel. Il prouve une chose : je sais prendre un projet web de bout en bout, sans intermédiaire, de l’interface jusqu’au serveur en ligne. Pour vous, cela veut dire un seul interlocuteur qui comprend tout ce qui se passe derrière votre site. Pour en savoir plus sur mon parcours et ma méthode, voir <a href="/a-propos">à propos</a>.</p>
      <p>Si vous avez un projet, vous pouvez aussi regarder les offres <a href="/creation-site-vitrine">site vitrine</a> ou <a href="/#offres">application web</a>, puis me contacter via le <a href="/#contact">formulaire</a>.</p>
    </div>
    <aside class="aside">
      <div class="facts" style="grid-template-columns:1fr">
        <div class="fact"><span class="fact__k">Type de projet</span><span class="fact__v">Jeu web, projet personnel solo (sans client)</span></div>
        <div class="fact"><span class="fact__k">Mon rôle</span><span class="fact__v">Front, back et déploiement Docker, faits maison</span></div>
        <div class="fact"><span class="fact__k">Outils</span><span class="fact__v"><span class="tags"><span class="tag">HTML</span><span class="tag">Tailwind</span><span class="tag">PHP</span><span class="tag">Docker</span></span></span></div>
        <div class="fact"><span class="fact__k">En ligne</span><span class="fact__v"><a class="inline-link" href="https://portfolio.theo-birost.fr/clicker/" target="_blank" rel="noopener">Voir le site en ligne</a></span></div>
      </div>
      <a href="/#contact" class="btn btn-accent">Demander un devis gratuit</a>
    </aside>
  </div>
</section>

<section class="psec">
  <div class="wrap">
    <div class="prose"><h2>À voir aussi</h2></div>
    <div class="related">
      <a class="rcard" href="/realisations/generique"><span class="rcard__k">Réalisation</span><span class="rcard__t">Générique</span><span class="rcard__d">Une application web avec recherche instantanée.</span></a>
      <a class="rcard" href="/a-propos"><span class="rcard__k">À propos</span><span class="rcard__t">Qui je suis</span><span class="rcard__d">Mon parcours, mes outils, ma façon de travailler.</span></a>
      <a class="rcard" href="/realisations"><span class="rcard__k">Réalisations</span><span class="rcard__t">Tous les projets</span><span class="rcard__d">Sites clients, projets personnels et expériences.</span></a>
    </div>
  </div>
</section>
<?php site_page_end($page, 'Un projet web à lancer ?');
