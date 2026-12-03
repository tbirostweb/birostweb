<?php
require dirname(__DIR__, 2) . '/inc/site.php';
$page = site_page('/realisations/generique');
site_page_start($page);
?>
<section class="phead">
  <div class="wrap">
    <?= site_breadcrumb_html($page) ?>
    <span class="eyebrow" style="margin-top:22px">Étude de cas · Projet personnel</span>
    <h1>Générique : application web d’index de films</h1>
    <p class="lead">Une application web qui recense films, interprètes et réalisateurs, avec une recherche instantanée et des fiches détaillées. C’est un projet personnel, sans client : je l’ai construit pour pratiquer le développement complet, du visuel à la logique serveur.</p>
    <div class="phead__cta">
      <a href="https://generique.theo-birost.fr" class="btn btn-accent btn-lg" target="_blank" rel="noopener">Voir le site en ligne</a>
      <a href="/realisations" class="btn btn-ghost btn-lg">Toutes les réalisations</a>
    </div>
  </div>
</section>

<section class="psec">
  <div class="wrap psec__grid">
    <div class="prose">
      <img class="case-shot" src="<?= asset('/img/generique.webp') ?>" alt="Application web Générique : recherche et fiches de films, d’interprètes et de réalisateurs" width="1400" height="875" decoding="async">

      <h2 style="margin-top:34px">Contexte</h2>
      <p>Générique est un projet que j’ai lancé de ma propre initiative. Personne ne me l’a commandé. Je voulais un terrain d’entraînement réaliste : une application avec beaucoup de données, qu’il faut présenter clairement et retrouver vite.</p>

      <h2 style="margin-top:34px">Le besoin</h2>
      <p>Quand on cherche un film, on veut aussi savoir qui l’a réalisé, qui joue dedans, et dans quoi ces personnes ont tourné d’autre. Les informations existent, mais elles sont souvent éparpillées. L’idée était de les réunir dans un index simple, où l’on trouve ce qu’on cherche en tapant quelques lettres.</p>

      <h2 style="margin-top:34px">Ce que j’ai fait</h2>
      <p>J’ai tout conçu et développé seul, du visuel à l’API qui fournit les données.</p>
      <ul>
        <li><strong>Une recherche instantanée.</strong> Les résultats apparaissent pendant la frappe, sans recharger la page.</li>
        <li><strong>Des fiches détaillées</strong> pour les films, les interprètes et les réalisateurs, reliées entre elles.</li>
        <li><strong>Des données à jour</strong>, récupérées côté serveur par une API.</li>
      </ul>
      <p>Techniquement, j’ai utilisé Vue 3 et Vite. Pour un non-technicien : Vue 3 permet de faire réagir la page tout de suite quand on interagit avec elle, comme dans une application sur téléphone, et Vite rend le développement et le chargement rapides. L’API est la partie invisible qui répond aux demandes de l’écran. Ce n’est pas du WordPress : tout est écrit pour ce besoin précis.</p>

      <h2 style="margin-top:34px">Résultats</h2>
      <p>Le projet est en ligne : vous pouvez l’essayer vous-même sur <a href="https://generique.theo-birost.fr" target="_blank" rel="noopener">generique.theo-birost.fr</a> et juger de la recherche et des fiches.</p>

      <h2 style="margin-top:34px">Ce que ça peut vous apporter</h2>
      <p>Ce projet n’est pas une commande, mais il montre ma façon d’aborder une application web : partir d’un usage précis, organiser les données, rendre la recherche rapide. Si votre activité repose sur un outil que vous n’arrivez pas à faire entrer dans un site classique (catalogue, suivi, base de fiches), c’est le principe de l’<a href="/#offres">application web sur mesure</a> : un outil construit autour de votre façon de travailler, avec un délai cadré dans le devis.</p>
      <p>Pour discuter d’un besoin de ce type, écrivez-moi via le <a href="/#contact">formulaire</a> : le devis est gratuit, sous 48h et sans engagement.</p>
    </div>
    <aside class="aside">
      <div class="facts" style="grid-template-columns:1fr">
        <div class="fact"><span class="fact__k">Type de projet</span><span class="fact__v">Application web, projet personnel (sans client)</span></div>
        <div class="fact"><span class="fact__k">Mon rôle</span><span class="fact__v">Conception et développement complet, du front à l’API</span></div>
        <div class="fact"><span class="fact__k">Outils</span><span class="fact__v"><span class="tags"><span class="tag">Vue 3</span><span class="tag">Vite</span><span class="tag">JavaScript</span><span class="tag">API</span></span></span></div>
        <div class="fact"><span class="fact__k">En ligne</span><span class="fact__v"><a class="inline-link" href="https://generique.theo-birost.fr" target="_blank" rel="noopener">Voir le site en ligne</a></span></div>
      </div>
      <a href="/#contact" class="btn btn-accent">Demander un devis gratuit</a>
    </aside>
  </div>
</section>

<section class="psec">
  <div class="wrap">
    <div class="prose"><h2>À voir aussi</h2></div>
    <div class="related">
      <a class="rcard" href="/realisations/jeu-du-clicker"><span class="rcard__k">Réalisation</span><span class="rcard__t">Jeu du clicker</span><span class="rcard__d">Un jeu complet avec serveur et déploiement Docker.</span></a>
      <a class="rcard" href="/realisations"><span class="rcard__k">Réalisations</span><span class="rcard__t">Tous les projets</span><span class="rcard__d">Sites clients, projets personnels et expériences.</span></a>
      <a class="rcard" href="/a-propos"><span class="rcard__k">À propos</span><span class="rcard__t">Qui je suis</span><span class="rcard__d">Mon parcours, mes outils, ma façon de travailler.</span></a>
    </div>
  </div>
</section>
<?php site_page_end($page, 'Un outil web à construire ?');
