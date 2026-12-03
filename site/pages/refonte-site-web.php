<?php
require dirname(__DIR__) . '/inc/site.php';
$page = site_page('/refonte-site-web');
site_page_start($page);
?>
<section class="phead">
  <div class="wrap">
    <?= site_breadcrumb_html($page) ?>
    <span class="eyebrow" style="margin-top:22px">Offre · Refonte de site</span>
    <h1>Refonte de site web : moderne, rapide, adapté au mobile</h1>
    <p class="lead">Votre site existe, mais il ne vous aide plus. Je le repense entièrement : nouveau design, performances et référencement revus, et reprise de vos contenus existants pour que vous ne repartiez pas de zéro.</p>
    <div class="phead__cta">
      <a href="/#contact" class="btn btn-accent btn-lg">Demander un devis gratuit</a>
      <a href="/realisations/hydrogen-business-for-climate" class="btn btn-ghost btn-lg">Voir une refonte réalisée</a>
    </div>
  </div>
</section>

<section class="psec">
  <div class="wrap psec__grid">
    <div class="prose">
      <h2>Les signes qu’un site a besoin d’une refonte</h2>
      <ul>
        <li><strong>Il est lent.</strong> Les pages mettent du temps à s’afficher et les visiteurs partent avant de les voir.</li>
        <li><strong>Il s’affiche mal sur téléphone.</strong> Texte minuscule, boutons impossibles à toucher, menus qui se chevauchent.</li>
        <li><strong>Il ne vous ressemble plus.</strong> Votre activité a évolué, pas le site.</li>
        <li><strong>Vous n’osez plus y toucher.</strong> Chaque modification est une galère, ou dépend de quelqu’un qui ne répond plus.</li>
        <li><strong>Personne ne le trouve.</strong> Titres absents, structure confuse, pages mal décrites pour les moteurs de recherche.</li>
      </ul>
      <p>Un seul de ces points ne justifie pas forcément de tout refaire. Parfois un correctif suffit, et je vous le dirai. Quand plusieurs s’accumulent, repartir sur une base saine coûte moins cher que rafistoler.</p>

      <h2 style="margin-top:34px">Ce qui est repris, ce qui change</h2>
      <p><strong>Ce qui est repris</strong> : vos textes, vos photos, vos pages utiles et votre arborescence quand elle fonctionne. Ces contenus sont à vous, on les garde et on les remet en forme.</p>
      <p><strong>Ce qui change</strong> :</p>
      <ul>
        <li>le design, repensé pour être lisible et cohérent avec votre activité d’aujourd’hui ;</li>
        <li>l’affichage responsive, sur téléphone comme sur ordinateur ;</li>
        <li>les performances : poids des pages, images, chargement ;</li>
        <li>le référencement de base : titres, descriptions, structure des pages.</li>
      </ul>
      <p>Le périmètre précis est écrit dans le devis, avec la liste des pages concernées. Le tarif dépend de l’ampleur de la refonte.</p>

      <h2 style="margin-top:34px">Comment ça se passe</h2>
      <ol class="psteps">
        <li><b>On échange</b>On regarde ensemble votre site actuel : ce qui marche, ce qui bloque, ce que vous voulez garder. Devis clair sous 48h, sans engagement.</li>
        <li><b>Design et développement</b>Maquettes validées avec vous, puis développement. Rien n’avance sans votre feu vert.</li>
        <li><b>Mise en ligne et suivi</b>Tests, bascule vers le nouveau site, tour du propriétaire. Ensuite, vous gérez seul ou vous choisissez une formule de maintenance.</li>
      </ol>

      <h2 style="margin-top:34px">Un exemple concret</h2>
      <p>Pendant mon stage à l’AER Bourgogne-Franche-Comté, j’ai travaillé sur la refonte intégrale du <a href="/realisations/hydrogen-business-for-climate">Forum Hydrogen Business for Climate</a>, un forum B2B international de la filière hydrogène. J’étais le seul développeur sur le projet, de l’intégration au déploiement.</p>
      <p>Le site est passé en version bilingue français et anglais, avec des blocs sur mesure pour les intervenants, les exposants et la presse. Le contenu est dense, donc les pages ont été optimisées pour charger vite. <?= todo('Résultats vérifiables de cette refonte (chiffres ou retours), sinon laisser sans') ?></p>
      <p>Pour un site plus modeste, voyez aussi la <a href="/creation-site-vitrine">création de site vitrine</a>. Basé près de Troyes, je travaille avec des clients partout en France : voir <a href="/creation-site-internet-aube">création de site dans l’Aube</a>.</p>
    </div>
    <aside class="aside">
      <?= site_offer_price_html('crea-refonte') ?>
      <div class="facts" style="grid-template-columns:1fr">
        <div class="fact"><span class="fact__k">Contenus</span><span class="fact__v">Repris de votre site existant</span></div>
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
      <a class="rcard" href="/realisations/hydrogen-business-for-climate"><span class="rcard__k">Réalisation</span><span class="rcard__t">Hydrogen Business for Climate</span><span class="rcard__d">Refonte bilingue d’un forum B2B international.</span></a>
      <a class="rcard" href="/creation-site-vitrine"><span class="rcard__k">Offre</span><span class="rcard__t">Site vitrine</span><span class="rcard__d">Repartir de zéro avec un site clair et rapide.</span></a>
      <a class="rcard" href="/a-propos"><span class="rcard__k">À propos</span><span class="rcard__t">Qui je suis</span><span class="rcard__d">Mon parcours et ma façon de travailler.</span></a>
    </div>
  </div>
</section>
<?php site_page_end($page, 'Un site à repenser ?');
