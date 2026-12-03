<?php
require dirname(__DIR__) . '/inc/site.php';
$page = site_page('/boutique-en-ligne');
site_page_start($page);
?>
<section class="phead">
  <div class="wrap">
    <?= site_breadcrumb_html($page) ?>
    <span class="eyebrow" style="margin-top:22px">Offre · Boutique en ligne</span>
    <h1>Création de boutique en ligne sur mesure</h1>
    <p class="lead">Une boutique claire et rapide, où vos clients trouvent un produit et commandent sans se compliquer la vie. Vous gérez votre catalogue au quotidien depuis un back-office simple. Je m’occupe du reste, de la conception à la mise en ligne.</p>
    <div class="phead__cta">
      <a href="/#contact" class="btn btn-accent btn-lg">Demander un devis gratuit</a>
      <a href="https://cal.com/birostweb" class="btn btn-ghost btn-lg">Réserver un appel de 15 min</a>
    </div>
  </div>
</section>

<section class="psec">
  <div class="wrap psec__grid">
    <div class="prose">
      <h2>Pour qui ?</h2>
      <p>Cette offre s’adresse aux artisans, créateurs, commerçants et petites entreprises qui veulent vendre en ligne, que ce soit en complément d’un magasin ou comme activité principale. Vous avez des produits, des photos, des prix. Il vous faut un endroit où un client peut choisir, payer et recevoir sa commande.</p>
      <p>Si votre objectif est surtout de vous présenter et d’être contacté, un <a href="/creation-site-vitrine">site vitrine</a> suffit et coûte moins cher. Si vous avez déjà une boutique qui vous déçoit, on peut aussi passer par une <a href="/refonte-site-web">refonte</a>.</p>

      <h2 style="margin-top:34px">Ce qui est livré</h2>
      <ul>
        <li><strong>Le catalogue</strong> : vos produits présentés clairement, faciles à parcourir.</li>
        <li><strong>Le paiement sécurisé</strong> et un parcours d’achat simple, de la fiche produit à la confirmation.</li>
        <li><strong>Un back-office simple</strong> pour ajouter ou modifier vos produits sans avoir besoin de moi.</li>
        <li><strong>L’adaptation mobile</strong> : beaucoup d’achats se font sur téléphone, la boutique est pensée pour ça.</li>
      </ul>
      <p>Le détail exact (nombre de produits, modes de paiement, options de livraison) est calé dans le devis, noir sur blanc. Rien n’est supposé.</p>

      <h2 style="margin-top:34px">Base e-commerce ou sur mesure ?</h2>
      <p>Il y a deux façons de construire une boutique. La première part d’une <strong>base e-commerce solide</strong> déjà éprouvée : c’est plus rapide à mettre en place et le budget est plus contenu. La seconde est <strong>entièrement sur mesure</strong> : le code est écrit pour votre façon de vendre, ce qui est utile quand votre activité ne rentre pas dans les cases habituelles.</p>
      <p>Je vous dis franchement laquelle me semble adaptée, y compris quand c’est la moins chère. Le choix se fait pendant le premier échange. La version 100 % sur mesure est chiffrée sur devis.</p>

      <h2 style="margin-top:34px">Délais</h2>
      <p>Le délai d’une boutique dépend du nombre de produits, des moyens de paiement et de la préparation de vos contenus. Il est donc <strong>fixé dans le devis</strong>, après que nous avons discuté de votre projet.</p>

      <h2 style="margin-top:34px">Comment ça se passe</h2>
      <ol class="psteps">
        <li><b>On échange</b>Vos produits, votre clientèle, votre budget. Vous recevez un devis clair sous 48h, sans engagement.</li>
        <li><b>Design et développement</b>Je vous présente les maquettes, vous les validez, puis je développe. Rien n’avance sans votre feu vert.</li>
        <li><b>Mise en ligne et suivi</b>Tests du parcours d’achat, mise en ligne, tour du propriétaire. Ensuite, vous gérez seul ou vous choisissez une formule d’hébergement et de maintenance.</li>
      </ol>

      <h2 style="margin-top:34px">Un exemple concret</h2>
      <p>Je n’ai pas encore de boutique en ligne à vous montrer dans mes <a href="/realisations">réalisations</a>, et je préfère le dire. Ce que je peux vous montrer, ce sont des projets qui reposent sur le même savoir-faire : un site rapide, un parcours clair jusqu’à l’action, comme pour <a href="/realisations/maison-du-bonheur">Maison du Bonheur</a>. <?= todo('Indiquer une boutique réalisée (nom, lien, rôle) si elle existe, sinon retirer cette mention') ?></p>
      <p>Le projet se fait à distance, où que vous soyez en France. Si vous êtes dans l’Aube, voyez <a href="/developpeur-web-troyes">développeur web à Troyes</a>.</p>
    </div>
    <aside class="aside">
      <?= site_offer_price_html('crea-boutique') ?>
      <div class="facts" style="grid-template-columns:1fr">
        <div class="fact"><span class="fact__k">Délai</span><span class="fact__v">Cadré dans le devis</span></div>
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
      <a class="rcard" href="/creation-site-vitrine"><span class="rcard__k">Offre</span><span class="rcard__t">Site vitrine</span><span class="rcard__d">Pour présenter votre activité sans vendre en ligne.</span></a>
      <a class="rcard" href="/landing-page"><span class="rcard__k">Offre</span><span class="rcard__t">Landing page</span><span class="rcard__d">Une page unique pour lancer un produit ou une campagne.</span></a>
      <a class="rcard" href="/realisations"><span class="rcard__k">Réalisations</span><span class="rcard__t">Projets en ligne</span><span class="rcard__d">Sites clients et applications, avec le contexte et mon rôle.</span></a>
    </div>
  </div>
</section>
<?php site_page_end($page, 'Une boutique en ligne pour vos produits ?');
