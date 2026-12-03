<?php
require dirname(__DIR__) . '/inc/site.php';
$page = site_page('/creation-site-internet-aube');
site_page_start($page);
?>
<section class="phead">
  <div class="wrap">
    <?= site_breadcrumb_html($page) ?>
    <span class="eyebrow" style="margin-top:22px">Département de l’Aube</span>
    <h1>Création de site internet dans l’Aube</h1>
    <p class="lead">Artisan, commerçant, indépendant, association : où que vous soyez dans l’Aube, vous pouvez avoir un site sérieux sans courir après un prestataire. Je suis basé dans le département et je mène le projet de bout en bout, à distance ou non.</p>
    <div class="phead__cta">
      <a href="/#contact" class="btn btn-accent btn-lg">Demander un devis gratuit</a>
      <a href="/#offres" class="btn btn-ghost btn-lg">Voir les offres</a>
    </div>
  </div>
</section>

<section class="psec">
  <div class="wrap psec__grid">
    <div class="prose">
      <h2>Une petite structure loin de Troyes</h2>
      <p>Quand on est plombier près de Bar-sur-Aube, gérant d’un gîte, producteur, artisan d’art ou président d’une association, on n’a pas le temps de passer des semaines sur un site. On veut qu’il soit en ligne, qu’il se lise bien sur téléphone, et qu’un client qui vous cherche sur Google trouve vos coordonnées et ce que vous faites.</p>
      <p>C’est ce que je construis : peu de pages, claires, avec les informations que vos clients cherchent vraiment (activité, zone d’intervention, horaires, moyen de vous joindre).</p>

      <h2 style="margin-top:34px">Un projet mené à distance, sans perdre de temps</h2>
      <p>Pas besoin de venir à Troyes ni de bloquer une demi-journée. On échange par visio, par téléphone ou par e-mail, aux moments qui vous arrangent. Vous m’envoyez vos textes et vos photos (ou on voit ensemble ce qui manque), je vous montre les maquettes, vous validez. <?= todo('Préciser si vous vous déplacez dans le département pour un rendez-vous ou un shooting photo, et à quelles conditions') ?></p>
      <p>Mon interlocuteur unique, c’est moi : pas de relais entre un commercial, un graphiste et un développeur.</p>

      <h2 style="margin-top:34px">Être trouvé près de chez vous</h2>
      <p>Pour une activité locale, le site seul ne suffit pas toujours. Deux options existent, en plus de la création :</p>
      <ul>
        <li><strong>Le référencement local</strong>, pour que votre site apparaisse quand on cherche votre métier dans votre secteur.</li>
        <li><strong>La création ou l’optimisation de votre fiche Google Business</strong>, la fiche qui s’affiche avec la carte et vos coordonnées.</li>
      </ul>
      <p>Ces options ne sont pas incluses d’office. On en parle au premier échange et elles figurent au devis si vous les retenez.</p>

      <h2 style="margin-top:34px">Quelle offre pour quelle situation ?</h2>
      <ul>
        <li>Vous n’avez pas de site : <a href="/creation-site-vitrine">création de site vitrine</a>, comptez 2 à 4 semaines.</li>
        <li>Votre site date : <a href="/refonte-site-web">refonte de site web</a>, avec reprise de vos contenus.</li>
        <li>Vous voulez vendre vos produits : <a href="/boutique-en-ligne">boutique en ligne</a>.</li>
        <li>Vous annoncez un événement ou une promotion : <a href="/landing-page">landing page</a>.</li>
      </ul>

      <h2 style="margin-top:34px">Après la mise en ligne</h2>
      <p>Vous gérez le site seul, ou vous choisissez un hébergement et une maintenance (suivi mensuel ou pack d’heures). Le code livré est à vous. Les formules sont détaillées dans la section <a href="/#offres">offres</a>.</p>

      <h2 style="margin-top:34px">Qui est derrière le site ?</h2>
      <p>Je suis installé à Bréviandes, près de Troyes. Un de mes sites en ligne, <a href="/realisations/maison-du-bonheur">Maison du Bonheur</a>, concerne deux logements touristiques de l’Aube. Vous êtes dans l’agglomération troyenne ? Voyez plutôt la page <a href="/developpeur-web-troyes">développeur web à Troyes</a>. <?= todo('Autres réalisations ou clients dans l’Aube (hors Troyes), si vous souhaitez en citer') ?></p>
    </div>
    <aside class="aside">
      <div class="facts" style="grid-template-columns:1fr">
        <div class="fact"><span class="fact__k">Zone</span><span class="fact__v">Tout le département de l’Aube, et au-delà</span></div>
        <div class="fact"><span class="fact__k">Mode de travail</span><span class="fact__v">Visio, téléphone, e-mail</span></div>
        <div class="fact"><span class="fact__k">Devis</span><span class="fact__v">Gratuit, sous 48h, sans engagement</span></div>
        <div class="fact"><span class="fact__k">Option locale</span><span class="fact__v">Référencement local et fiche Google Business</span></div>
      </div>
      <a href="/#contact" class="btn btn-accent">Demander un devis gratuit</a>
    </aside>
  </div>
</section>

<section class="psec">
  <div class="wrap">
    <div class="prose"><h2>À voir aussi</h2></div>
    <div class="related">
      <a class="rcard" href="/refonte-site-web"><span class="rcard__k">Offre</span><span class="rcard__t">Refonte de site web</span><span class="rcard__d">Redonner un coup de neuf à un site lent ou daté.</span></a>
      <a class="rcard" href="/developpeur-web-troyes"><span class="rcard__k">Zone</span><span class="rcard__t">Développeur web à Troyes</span><span class="rcard__d">Pour les projets de Troyes et de son agglomération.</span></a>
      <a class="rcard" href="/realisations"><span class="rcard__k">Réalisations</span><span class="rcard__t">Projets en ligne</span><span class="rcard__d">Sites clients et applications, avec le contexte et mon rôle.</span></a>
    </div>
  </div>
</section>
<?php site_page_end($page, 'Un site pour votre activité dans l’Aube ?');
