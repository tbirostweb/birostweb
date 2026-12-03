<?php
require dirname(__DIR__, 2) . '/inc/site.php';
$page = site_page('/realisations/hydrogen-business-for-climate');
site_page_start($page);
?>
<section class="phead">
  <div class="wrap">
    <?= site_breadcrumb_html($page) ?>
    <span class="eyebrow" style="margin-top:22px">Étude de cas · Projet client</span>
    <h1>Hydrogen Business for Climate : refonte d’un site de forum international</h1>
    <p class="lead">La refonte complète du site d’un forum B2B de la filière hydrogène, réalisée pour l’agence économique régionale de Bourgogne-Franche-Comté : site bilingue, blocs sur mesure et pages qui se chargent vite malgré un contenu dense.</p>
    <div class="phead__cta">
      <a href="https://www.hydrogenbusinessforclimate.com" class="btn btn-accent btn-lg" target="_blank" rel="noopener">Voir le site en ligne</a>
      <a href="/realisations" class="btn btn-ghost btn-lg">Toutes les réalisations</a>
    </div>
  </div>
</section>

<section class="psec">
  <div class="wrap psec__grid">
    <div class="prose">
      <img class="case-shot" src="<?= asset('/img/hydrogen_website.webp') ?>" alt="Site du forum Hydrogen Business for Climate après refonte, version bilingue français et anglais" width="1400" height="804" decoding="async">

      <h2 style="margin-top:34px">Contexte</h2>
      <p>Hydrogen Business for Climate est un forum B2B international consacré à la filière hydrogène. Il est porté par l’AER BFC, l’Agence économique régionale de Bourgogne-Franche-Comté, à Dijon. J’ai travaillé sur ce site pendant mon stage dans cette agence, du 20 avril au 19 juin 2026.</p>

      <h2 style="margin-top:34px">Le besoin</h2>
      <p>Un forum de ce type s’adresse à des visiteurs de plusieurs pays. Le site doit présenter les intervenants, les exposants et la presse, le tout dans un contenu dense. Il fallait donc un site disponible en français et en anglais, facile à mettre à jour par l’équipe, et qui reste rapide à l’ouverture.</p>

      <h2 style="margin-top:34px">Ce que j’ai fait</h2>
      <p>J’étais seul développeur sur le projet, de l’intégration au déploiement. La refonte a été intégrale.</p>
      <ul>
        <li><strong>Un site bilingue FR/EN.</strong> J’ai mis en place la bascule entre les deux langues avec TranslatePress, un outil WordPress qui permet de traduire chaque page.</li>
        <li><strong>Des blocs sur mesure</strong> pour les intervenants, les exposants et la presse. Avec ACF et CPT UI, l’équipe ajoute une fiche en remplissant un formulaire, sans toucher au code.</li>
        <li><strong>Des pages optimisées</strong> pour charger vite malgré le volume de contenu, ce qui compte pour des visiteurs qui consultent depuis un téléphone ou une connexion lente.</li>
        <li><strong>Le référencement de base</strong> revu, en PHP et dans la structure des pages.</li>
      </ul>
      <p>Ici, WordPress était le bon choix : l’équipe de l’agence modifie elle-même ses contenus. Pour un site plus simple et plus figé, je propose aussi du code entièrement sur mesure.</p>

      <h2 style="margin-top:34px">Résultats</h2>
      <p>Le résultat, c’est le site actuel du forum, en ligne et consultable par tous : <a href="https://www.hydrogenbusinessforclimate.com" target="_blank" rel="noopener">hydrogenbusinessforclimate.com</a>. Vous pouvez y vérifier la version bilingue, les pages intervenants, exposants et presse, et la vitesse de chargement.</p>

      <h2 style="margin-top:34px">Ce que ça peut vous apporter</h2>
      <p>Votre site existe déjà, mais il est lent, difficile à mettre à jour ou mal adapté au mobile ? C’est exactement le travail d’une refonte : on garde vos contenus utiles, on repart sur une base saine. Les détails sont sur la page <a href="/refonte-site-web">refonte de site web</a>. Pour un premier échange sans engagement, passez par le <a href="/#contact">formulaire de contact</a>.</p>
    </div>
    <aside class="aside">
      <div class="facts" style="grid-template-columns:1fr">
        <div class="fact"><span class="fact__k">Type de projet</span><span class="fact__v">Refonte de site, projet client (stage AER BFC)</span></div>
        <div class="fact"><span class="fact__k">Mon rôle</span><span class="fact__v">Seul développeur, de l’intégration au déploiement</span></div>
        <div class="fact"><span class="fact__k">Outils</span><span class="fact__v"><span class="tags"><span class="tag">WordPress</span><span class="tag">ACF</span><span class="tag">CPT UI</span><span class="tag">TranslatePress</span><span class="tag">PHP</span><span class="tag">SEO</span></span></span></div>
        <div class="fact"><span class="fact__k">En ligne</span><span class="fact__v"><a class="inline-link" href="https://www.hydrogenbusinessforclimate.com" target="_blank" rel="noopener">Voir le site en ligne</a></span></div>
      </div>
      <a href="/#contact" class="btn btn-accent">Demander un devis gratuit</a>
    </aside>
  </div>
</section>

<section class="psec">
  <div class="wrap">
    <div class="prose"><h2>À voir aussi</h2></div>
    <div class="related">
      <a class="rcard" href="/refonte-site-web"><span class="rcard__k">Offre</span><span class="rcard__t">Refonte de site web</span><span class="rcard__d">Repenser un site existant sans repartir de zéro côté contenus.</span></a>
      <a class="rcard" href="/realisations/maison-du-bonheur"><span class="rcard__k">Réalisation</span><span class="rcard__t">Maison du Bonheur</span><span class="rcard__d">Un site vitrine pour deux logements touristiques.</span></a>
      <a class="rcard" href="/a-propos"><span class="rcard__k">À propos</span><span class="rcard__t">Qui je suis</span><span class="rcard__d">Mon parcours et ma façon de travailler.</span></a>
    </div>
  </div>
</section>
<?php site_page_end($page, 'Un site à repenser ?');
