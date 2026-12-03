<?php
require dirname(__DIR__, 2) . '/inc/site.php';
$page = site_page('/realisations/maison-du-bonheur');
site_page_start($page);
?>
<section class="phead">
  <div class="wrap">
    <?= site_breadcrumb_html($page) ?>
    <span class="eyebrow" style="margin-top:22px">Étude de cas · Projet client</span>
    <h1>Maison du Bonheur : site de deux logements touristiques</h1>
    <p class="lead">Un site vitrine pour deux appartements meublés à Troyes. Objectif : présenter les logements, rassurer avec les avis des voyageurs et mener simplement jusqu’à la réservation.</p>
    <div class="phead__cta">
      <a href="https://maisondubonheurstesavine.fr/" class="btn btn-accent btn-lg" target="_blank" rel="noopener">Voir le site en ligne</a>
      <a href="/realisations" class="btn btn-ghost btn-lg">Toutes les réalisations</a>
    </div>
  </div>
</section>

<section class="psec">
  <div class="wrap psec__grid">
    <div class="prose">
      <img class="case-shot" src="<?= asset('/img/maisondubonheur.webp') ?>" alt="Page d’accueil du site Maison du Bonheur, présentation de deux appartements meublés à Troyes" width="1400" height="875" decoding="async">

      <h2 style="margin-top:34px">Contexte</h2>
      <p>La SCI Birost loue deux appartements meublés à des voyageurs, à Troyes. Ce projet a été réalisé pendant mon stage dans cette structure, en 2026. Le site devait devenir la vitrine de ces deux logements, sous le nom Maison du Bonheur.</p>

      <h2 style="margin-top:34px">Le besoin</h2>
      <p>Un voyageur choisit un logement en quelques minutes. Il veut voir les pièces, lire ce que d’autres ont pensé de son séjour, et comprendre comment réserver sans chercher. Sans site à soi, les logements dépendaient entièrement des plateformes où ils sont annoncés, avec peu de place pour raconter l’accueil et le soin apporté par l’hôtesse.</p>

      <h2 style="margin-top:34px">Ce que j’ai fait</h2>
      <p>J’étais seul développeur, de la conception à la mise en ligne. J’ai construit un site qui met en avant les deux logements, les avis des voyageurs et l’accueil de l’hôtesse, avec un parcours clair jusqu’à la réservation.</p>
      <p>Pour la réservation, j’ai réutilisé l’existant : la réservation redirige vers la plateforme de location où les logements étaient déjà publiés. C’était une demande de la cliente, pour garder les garanties de sécurité que la plateforme apporte au logement. Le site fait venir et convainc ; la plateforme gère la transaction.</p>
      <p>Côté technique, j’ai utilisé Vue 3 et Vite. Pour vous : ce sont des outils modernes qui produisent un site qui s’affiche vite, même sur un téléphone en 4G, ce qui compte quand un voyageur compare plusieurs logements. J’ai aussi soigné le référencement de base (titres, descriptions, structure des pages) pour que le site puisse être trouvé sur Google.</p>
      <p>Ce site est codé sur mesure, il ne repose pas sur WordPress. C’est un choix adapté à un site de quelques pages dont le contenu change peu.</p>

      <h2 style="margin-top:34px">Résultats</h2>
      <p>Le site est en ligne : vous pouvez le consulter sur <a href="https://maisondubonheurstesavine.fr/" target="_blank" rel="noopener">maisondubonheurstesavine.fr</a>.</p>

      <h2 style="margin-top:34px">Ce que ça peut vous apporter</h2>
      <p>Si vous avez une activité locale (hébergement, commerce, artisanat, profession libérale), un site vitrine remplit le même rôle : présenter ce que vous faites, rassurer, et faciliter la prise de contact. Le détail de ce que je livre, le délai (2 à 4 semaines) et la façon de travailler sont sur la page <a href="/creation-site-vitrine">création de site vitrine</a>.</p>
      <p>Je suis basé près de Troyes, mais je travaille avec des clients partout en France, à distance. Voir aussi <a href="/developpeur-web-troyes">développeur web à Troyes</a>.</p>
    </div>
    <aside class="aside">
      <div class="facts" style="grid-template-columns:1fr">
        <div class="fact"><span class="fact__k">Type de projet</span><span class="fact__v">Site vitrine, projet client (stage SCI Birost)</span></div>
        <div class="fact"><span class="fact__k">Mon rôle</span><span class="fact__v">Seul développeur, de la conception à la mise en ligne</span></div>
        <div class="fact"><span class="fact__k">Outils</span><span class="fact__v"><span class="tags"><span class="tag">Vue 3</span><span class="tag">Vite</span><span class="tag">JavaScript</span><span class="tag">SEO</span></span></span></div>
        <div class="fact"><span class="fact__k">En ligne</span><span class="fact__v"><a class="inline-link" href="https://maisondubonheurstesavine.fr/" target="_blank" rel="noopener">Voir le site en ligne</a></span></div>
      </div>
      <a href="/#contact" class="btn btn-accent">Demander un devis gratuit</a>
    </aside>
  </div>
</section>

<section class="psec">
  <div class="wrap">
    <div class="prose"><h2>À voir aussi</h2></div>
    <div class="related">
      <a class="rcard" href="/creation-site-vitrine"><span class="rcard__k">Offre</span><span class="rcard__t">Création de site vitrine</span><span class="rcard__d">Ce qui est livré, le délai et la façon de travailler.</span></a>
      <a class="rcard" href="/realisations/hydrogen-business-for-climate"><span class="rcard__k">Réalisation</span><span class="rcard__t">Hydrogen Business for Climate</span><span class="rcard__d">La refonte bilingue d’un site de forum international.</span></a>
      <a class="rcard" href="/realisations"><span class="rcard__k">Réalisations</span><span class="rcard__t">Tous les projets</span><span class="rcard__d">Sites clients, projets personnels et expériences.</span></a>
    </div>
  </div>
</section>
<?php site_page_end($page, 'Un site pour votre activité ?');
