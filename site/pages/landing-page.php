<?php
require dirname(__DIR__) . '/inc/site.php';
$page = site_page('/landing-page');
site_page_start($page);
?>
<section class="phead">
  <div class="wrap">
    <?= site_breadcrumb_html($page) ?>
    <span class="eyebrow" style="margin-top:22px">Offre · Landing page</span>
    <h1>Création de landing page sur mesure</h1>
    <p class="lead">Une seule page, efficace, pour une offre, un événement ou une campagne. Elle va droit au but et pousse vos visiteurs vers une action claire. Rapide à mettre en ligne, idéale pour tester ou lancer vite.</p>
    <div class="phead__cta">
      <a href="/#contact" class="btn btn-accent btn-lg">Demander un devis gratuit</a>
      <a href="https://onepage.birostweb.fr" class="btn btn-ghost btn-lg">Voir le One Page Challenge</a>
    </div>
  </div>
</section>

<section class="psec">
  <div class="wrap psec__grid">
    <div class="prose">
      <h2>C’est quoi, une landing page ?</h2>
      <p>Une landing page est une page unique, sans menu à rallonge, construite autour d’un seul objectif : que le visiteur fasse une chose. Demander un devis, s’inscrire à un événement, découvrir une offre, vous écrire. Tout ce qui ne sert pas cet objectif est retiré.</p>

      <h2 style="margin-top:34px">Pour qui, et pour quoi ?</h2>
      <ul>
        <li>Vous <strong>lancez une offre ou un service</strong> et voulez une page qui lui est dédiée.</li>
        <li>Vous organisez <strong>un événement</strong> et il faut expliquer le programme et recueillir des contacts.</li>
        <li>Vous préparez <strong>une campagne</strong> (publicité, newsletter) et les visiteurs doivent atterrir quelque part de cohérent.</li>
        <li>Vous voulez <strong>tester une idée</strong> avant d’investir dans un site complet.</li>
      </ul>
      <p>Si vous avez besoin de plusieurs pages pour présenter toute votre activité, regardez plutôt le <a href="/creation-site-vitrine">site vitrine</a>.</p>

      <h2 style="margin-top:34px">Ce qui est livré</h2>
      <ul>
        <li><strong>Une page sur mesure</strong>, conçue autour de votre message et de votre public.</li>
        <li><strong>Le responsive</strong> : elle se lit aussi bien sur téléphone que sur ordinateur.</li>
        <li><strong>Un formulaire de contact</strong> pour que l’action demandée soit à portée de main.</li>
      </ul>
      <p>La mise en ligne est rapide : c’est tout l’intérêt de ce format. Je ne vous promets pas de chiffre avant d’avoir vu votre projet, mais une page unique se cadre vite.</p>

      <h2 style="margin-top:34px">Comment ça se passe</h2>
      <ol class="psteps">
        <li><b>On échange</b>Votre offre, votre cible, l’action attendue. Devis clair sous 48h, sans engagement.</li>
        <li><b>Design et développement</b>Je vous montre la maquette, vous validez, je développe. Rien n’avance sans votre feu vert.</li>
        <li><b>Mise en ligne et suivi</b>Tests, publication, puis ajustements si la page doit évoluer avec votre campagne.</li>
      </ol>

      <h2 style="margin-top:34px">Un exemple concret : le One Page Challenge</h2>
      <p>Soyons clairs : le <a href="https://onepage.birostweb.fr">One Page Challenge</a> est un projet personnel, pas une commande client. C’est un défi que je me suis fixé : concevoir et coder une landing page complète en une heure, from scratch. Quatre pages existent à ce jour : e-commerce, voyage, tech et SaaS, avec Vue 3, Vite, Tailwind et HTML.</p>
      <p>Ce n’est pas la façon dont je travaille pour un client, où le temps passe d’abord à comprendre son message. Mais cela montre que je sais produire une page propre, rapide et lisible sans me perdre dans la complexité. Pour un projet client, voyez mes <a href="/realisations">réalisations</a>.</p>
      <p>Je suis basé près de Troyes et je travaille à distance avec toute la France. Retrouvez-moi sur <a href="/developpeur-web-troyes">développeur web à Troyes</a>.</p>
    </div>
    <aside class="aside">
      <?= site_offer_price_html('crea-landing') ?>
      <div class="facts" style="grid-template-columns:1fr">
        <div class="fact"><span class="fact__k">Délai</span><span class="fact__v">Mise en ligne rapide</span></div>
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
      <a class="rcard" href="/creation-site-vitrine"><span class="rcard__k">Offre</span><span class="rcard__t">Site vitrine</span><span class="rcard__d">Plusieurs pages pour présenter toute votre activité.</span></a>
      <a class="rcard" href="/boutique-en-ligne"><span class="rcard__k">Offre</span><span class="rcard__t">Boutique en ligne</span><span class="rcard__d">Pour vendre vos produits avec un paiement sécurisé.</span></a>
      <a class="rcard" href="/realisations"><span class="rcard__k">Réalisations</span><span class="rcard__t">Projets en ligne</span><span class="rcard__d">Sites clients et applications, avec le contexte et mon rôle.</span></a>
    </div>
  </div>
</section>
<?php site_page_end($page, 'Une landing page pour votre offre ?');
