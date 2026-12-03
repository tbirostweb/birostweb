<?php
require dirname(__DIR__) . '/inc/site.php';
$page = site_page('/developpeur-web-troyes');
site_page_start($page);
?>
<section class="phead">
  <div class="wrap">
    <?= site_breadcrumb_html($page) ?>
    <span class="eyebrow" style="margin-top:22px">Troyes et agglomération</span>
    <h1>Développeur web à Troyes</h1>
    <p class="lead">Je suis développeur web freelance et j’habite à Bréviandes, aux portes de Troyes. Si vous êtes indépendant, commerçant ou dirigeant d’une petite entreprise troyenne, vous avez un seul interlocuteur pour votre site, du premier échange à la mise en ligne.</p>
    <div class="phead__cta">
      <a href="/#contact" class="btn btn-accent btn-lg">Demander un devis gratuit</a>
      <a href="https://cal.com/birostweb" class="btn btn-ghost btn-lg">Réserver un appel de 15 min</a>
    </div>
  </div>
</section>

<section class="psec">
  <div class="wrap psec__grid">
    <div class="prose">
      <h2>Un développeur de votre agglomération</h2>
      <p>Je m’appelle Théo Birost et je travaille sous le nom <strong>Birostweb</strong>, en micro-entreprise. Mon bureau est à Bréviandes (10450), une commune de l’agglomération de Troyes. Pour un projet troyen, cela veut dire que vous parlez à quelqu’un qui travaille à quelques kilomètres de chez vous, pas à une plateforme ou à une équipe de commerciaux.</p>
      <p>Les échanges se font par visio, par téléphone ou par e-mail, comme pour mes clients ailleurs en France. <?= todo('Préciser si vous vous déplacez chez le client et/ou recevez en personne à Bréviandes (et dans quel cadre), sinon laisser le projet 100 % à distance') ?></p>

      <h2 style="margin-top:34px">Pour qui, à Troyes ?</h2>
      <p>Mes clients types sont des indépendants, des artisans, des commerçants du centre-ville ou des zones d’activité, des professions libérales et des petites entreprises de l’agglomération. Le point commun : une activité réelle, des clients qui vous recommandent, et un site qui ne reflète pas encore tout cela. Ou pas de site du tout.</p>

      <h2 style="margin-top:34px">Ce que je peux faire pour vous</h2>
      <ul>
        <li><a href="/creation-site-vitrine">Un site vitrine</a> pour présenter votre activité et recevoir des demandes de contact.</li>
        <li><a href="/refonte-site-web">Une refonte</a> si votre site existe mais vieillit, charge lentement ou s’affiche mal sur mobile.</li>
        <li><a href="/boutique-en-ligne">Une boutique en ligne</a> pour vendre vos produits avec un paiement sécurisé.</li>
        <li><a href="/landing-page">Une landing page</a> pour une offre, un événement ou une campagne.</li>
      </ul>
      <p>Les tarifs sont affichés dans la section <a href="/#offres">offres</a> de l’accueil, et le périmètre exact est écrit dans un devis gratuit, envoyé sous 48h, sans engagement.</p>

      <h2 style="margin-top:34px">Un projet déjà réalisé à Troyes</h2>
      <p>J’ai créé le site de <a href="/realisations/maison-du-bonheur">Maison du Bonheur</a>, deux appartements meublés à Troyes et Sainte-Savine. J’étais seul développeur, de la conception à la mise en ligne. Le site présente les logements, les avis des voyageurs et l’accueil de l’hôtesse, puis mène jusqu’à la réservation. Voyez-le en ligne sur <a href="https://maisondubonheurstesavine.fr/" rel="noopener">maisondubonheurstesavine.fr</a>.</p>
      <p><?= todo('Résultats vérifiables de Maison du Bonheur (réservations, fréquentation, positionnement…) ou autre réalisation troyenne, si vous en avez') ?></p>

      <h2 style="margin-top:34px">Comment on travaille</h2>
      <ol class="psteps">
        <li><b>On échange</b>Vous me présentez votre activité, vos objectifs et votre budget. Vous recevez un devis clair sous 48h.</li>
        <li><b>Design et développement</b>Les maquettes sont validées ensemble. Rien n’avance sans votre feu vert.</li>
        <li><b>Mise en ligne et suivi</b>Tests, tour du propriétaire, puis évolution du site si vous le souhaitez.</li>
      </ol>
      <p>Une fois le site livré, le code vous appartient : vous pouvez le faire évoluer ou maintenir par qui vous voulez (conditions dans les <a href="/cgv.html">CGV</a>). Si vous êtes situé ailleurs dans le département, regardez plutôt la page <a href="/creation-site-internet-aube">création de site dans l’Aube</a>. Pour en savoir plus sur mon parcours : <a href="/a-propos">à propos de moi</a>.</p>
    </div>
    <aside class="aside">
      <div class="facts" style="grid-template-columns:1fr">
        <div class="fact"><span class="fact__k">Basé à</span><span class="fact__v">Bréviandes (10450), agglomération de Troyes</span></div>
        <div class="fact"><span class="fact__k">Contact</span><span class="fact__v">Visio, téléphone, e-mail : contact@theo-birost.fr</span></div>
        <div class="fact"><span class="fact__k">Devis</span><span class="fact__v">Gratuit, sous 48h, sans engagement</span></div>
        <div class="fact"><span class="fact__k">Tarifs</span><span class="fact__v"><a class="inline-link" href="/#offres">Voir les offres</a></span></div>
      </div>
      <a href="/#contact" class="btn btn-accent">Demander un devis gratuit</a>
    </aside>
  </div>
</section>

<section class="psec">
  <div class="wrap">
    <div class="prose"><h2>À voir aussi</h2></div>
    <div class="related">
      <a class="rcard" href="/creation-site-vitrine"><span class="rcard__k">Offre</span><span class="rcard__t">Création de site vitrine</span><span class="rcard__d">Présenter votre activité et rassurer vos futurs clients.</span></a>
      <a class="rcard" href="/realisations/maison-du-bonheur"><span class="rcard__k">Réalisation</span><span class="rcard__t">Maison du Bonheur</span><span class="rcard__d">Un site pour deux logements touristiques à Troyes et Sainte-Savine.</span></a>
      <a class="rcard" href="/a-propos"><span class="rcard__k">Birostweb</span><span class="rcard__t">À propos</span><span class="rcard__d">Mon parcours, ma méthode et comment vérifier mon activité.</span></a>
    </div>
  </div>
</section>
<?php site_page_end($page, 'Un projet de site à Troyes ?');
