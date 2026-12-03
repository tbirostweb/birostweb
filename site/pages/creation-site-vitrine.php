<?php
require dirname(__DIR__) . '/inc/site.php';
$page = site_page('/creation-site-vitrine');
site_page_start($page);
?>
<section class="phead">
  <div class="wrap">
    <?= site_breadcrumb_html($page) ?>
    <span class="eyebrow" style="margin-top:22px">Offre · Site vitrine</span>
    <h1>Création de site vitrine sur mesure</h1>
    <p class="lead">Un site clair et rapide qui présente votre activité, rassure vos visiteurs et leur donne une raison simple de vous contacter. Conçu et développé par un seul interlocuteur, du premier appel à la mise en ligne.</p>
    <div class="phead__cta">
      <a href="/#contact" class="btn btn-accent btn-lg">Demander un devis gratuit</a>
      <a href="/realisations" class="btn btn-ghost btn-lg">Voir des réalisations</a>
    </div>
  </div>
</section>

<section class="psec">
  <div class="wrap psec__grid">
    <div class="prose">
      <h2>Pour qui ?</h2>
      <p>Le site vitrine s’adresse aux indépendants, artisans, commerçants, professions libérales et petites entreprises qui veulent une présence en ligne sérieuse sans se lancer dans la vente en ligne. Typiquement : vous êtes recommandé par le bouche-à-oreille, mais quand un prospect vous cherche sur Google, il ne trouve rien, ou un site qui ne vous ressemble plus.</p>
      <p>Si vous voulez vendre des produits en ligne, regardez plutôt l’offre <a href="/boutique-en-ligne">boutique en ligne</a>. Si vous avez déjà un site qui a besoin d’être repensé, c’est une <a href="/refonte-site-web">refonte de site</a>. Et pour une seule offre ou une campagne, une <a href="/landing-page">landing page</a> suffit souvent.</p>

      <h2 style="margin-top:34px">Ce qui est livré</h2>
      <ul>
        <li><strong>Le design</strong> de vos pages, validé avec vous avant le développement.</li>
        <li><strong>L’intégration responsive</strong> : le site s’affiche correctement sur téléphone, tablette et ordinateur.</li>
        <li><strong>Le référencement de base</strong> : titres et descriptions de chaque page, structure des titres, vitesse de chargement.</li>
        <li><strong>La mise en ligne</strong> sur votre nom de domaine, et une prise en main pour que vous soyez à l’aise.</li>
      </ul>
      <p>Le site peut être codé entièrement sur mesure, ou construit sur un outil comme WordPress si vous voulez modifier vos textes et vos photos vous-même. On choisit ensemble pendant le premier échange, en fonction de la façon dont vous comptez le faire vivre. Le périmètre exact (nombre de pages, fonctionnalités, contenus à intégrer) est écrit noir sur blanc dans le devis.</p>

      <h2 style="margin-top:34px">Délais</h2>
      <p>Comptez <strong>2 à 4 semaines</strong> entre la validation du devis et la mise en ligne. Le délai dépend surtout du nombre de pages et du moment où les contenus (textes, photos, logo) sont prêts. Si vous n’avez pas encore vos textes, on en parle dès le départ pour ne pas bloquer le projet.</p>

      <h2 style="margin-top:34px">Comment ça se passe</h2>
      <ol class="psteps">
        <li><b>On échange</b>Un appel ou une visio pour comprendre votre activité, vos clients et ce que le site doit leur faire faire. Vous recevez un devis clair sous 48h, sans engagement.</li>
        <li><b>Design et développement</b>Je vous montre la maquette, vous la validez, puis je développe. Rien n’avance sans votre feu vert.</li>
        <li><b>Mise en ligne et suivi</b>Tests sur mobile et ordinateur, mise en ligne, puis un tour du propriétaire. Ensuite, vous gérez le site vous-même ou vous choisissez une formule de maintenance.</li>
      </ol>

      <h2 style="margin-top:34px">Un exemple concret</h2>
      <p>Pour <a href="/realisations/maison-du-bonheur">Maison du Bonheur</a>, deux logements touristiques à Troyes et Sainte-Savine, j’ai conçu un site qui met en avant les logements, les avis des voyageurs et l’accueil de l’hôtesse, avec un parcours qui mène jusqu’à la réservation. C’est exactement le rôle d’un site vitrine : présenter, rassurer, faire passer à l’action.</p>
      <p>Vous êtes à Troyes ou dans le département ? Voir aussi <a href="/developpeur-web-troyes">développeur web à Troyes</a> et <a href="/creation-site-internet-aube">création de site dans l’Aube</a>. Pour tous les autres, le projet se fait entièrement à distance.</p>
    </div>
    <aside class="aside">
      <?= site_offer_price_html('crea-vitrine') ?>
      <div class="facts" style="grid-template-columns:1fr">
        <div class="fact"><span class="fact__k">Délai</span><span class="fact__v">2 à 4 semaines</span></div>
        <div class="fact"><span class="fact__k">Interlocuteur</span><span class="fact__v">Un seul, du début à la fin</span></div>
        <div class="fact"><span class="fact__k">Après la mise en ligne</span><span class="fact__v">Hébergement et maintenance au choix, <a class="inline-link" href="/#offres">voir les formules</a></span></div>
      </div>
      <a href="/#contact" class="btn btn-accent">Demander un devis gratuit</a>
    </aside>
  </div>
</section>

<section class="psec">
  <div class="wrap">
    <div class="prose"><h2>À voir aussi</h2></div>
    <div class="related">
      <a class="rcard" href="/refonte-site-web"><span class="rcard__k">Offre</span><span class="rcard__t">Refonte de site web</span><span class="rcard__d">Vous avez déjà un site, mais il est lent, daté ou mal adapté au mobile.</span></a>
      <a class="rcard" href="/boutique-en-ligne"><span class="rcard__k">Offre</span><span class="rcard__t">Boutique en ligne</span><span class="rcard__d">Pour vendre vos produits en ligne avec un paiement sécurisé.</span></a>
      <a class="rcard" href="/realisations"><span class="rcard__k">Réalisations</span><span class="rcard__t">Projets en ligne</span><span class="rcard__d">Sites clients et applications, avec le contexte et mon rôle.</span></a>
    </div>
  </div>
</section>
<?php site_page_end($page, 'Un site vitrine pour votre activité ?');
