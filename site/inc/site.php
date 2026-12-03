<?php

declare(strict_types=1);

/*
 * Socle commun des pages publiques : registre des pages (titres, descriptions, dates, fil d'Ariane),
 * en-tête, menu, pied de page (coordonnées) et données structurées.
 *
 * Une page indexable = une entrée dans site_pages() + un fichier site/pages/<chemin>.php.
 * Le sitemap (sitemap.php) est généré depuis ce registre : `updated` = date de dernière
 * modification RÉELLE du contenu de la page (à mettre à jour quand on modifie le texte).
 */

require_once __DIR__ . '/offers_render.php';

const SITE_URL  = 'https://birostweb.fr';
const SITE_NAME = 'Birostweb — Théo Birost';
const SITE_BRAND = 'Birostweb';

/* Coordonnées affichées (pied de page, contact) ET reprises dans le JSON-LD : une seule source.
   Doivent rester strictement identiques à la fiche Google Business Profile. */
const NAP_NAME     = 'Birostweb — Théo Birost';
const NAP_LOCALITY = 'Bréviandes';
const NAP_POSTCODE = '10450';
const NAP_REGION   = 'Grand Est';
const NAP_EMAIL    = 'contact@theo-birost.fr';
const NAP_SIRET    = '108 892 993 00016';

if (!function_exists('asset')) {
    /** Cache-busting : ajoute ?v=<empreinte> (mis en cache 1 an par le .htaccess). */
    function asset(string $path): string
    {
        $file = dirname(__DIR__) . '/' . ltrim($path, '/');
        return is_file($file) ? $path . '?v=' . substr(md5_file($file), 0, 8) : $path;
    }
}

/** Échappement HTML. */
function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

/** Marqueur visible d'une information à fournir (à retirer avant mise en ligne). */
function todo(string $what): string
{
    return '<mark class="todo">TODO Théo : ' . h($what) . '</mark>';
}

/**
 * Registre des pages indexables.
 * type : home | service | zone | hub | case | about
 */
function site_pages(): array
{
    $offres = ['Offres', '/#offres'];
    $real   = ['Réalisations', '/realisations'];
    return [
        '/' => [
            'type' => 'home', 'updated' => '2026-12-03',
            'title' => 'Développeur web freelance | Sites sur mesure — Birostweb',
            'description' => 'Création et refonte de sites web pour indépendants et petites entreprises, partout en France. Développeur freelance, devis gratuit sous 48h.',
        ],
        '/creation-site-vitrine' => [
            'type' => 'service', 'offer' => 'crea-vitrine', 'updated' => '2026-12-03',
            'title' => 'Création de site vitrine sur mesure — Birostweb',
            'description' => 'Site vitrine sur mesure pour indépendants et petites entreprises : design, responsive, référencement de base, mise en ligne en 2 à 4 semaines.',
            'crumbs' => [$offres, ['Site vitrine', null]],
        ],
        '/boutique-en-ligne' => [
            'type' => 'service', 'offer' => 'crea-boutique', 'updated' => '2026-12-03',
            'title' => 'Création de boutique en ligne sur mesure — Birostweb',
            'description' => 'Boutique en ligne claire et rapide : catalogue, paiement sécurisé, back-office simple. Base e-commerce solide ou sur mesure, devis gratuit sous 48h.',
            'crumbs' => [$offres, ['Boutique en ligne', null]],
        ],
        '/refonte-site-web' => [
            'type' => 'service', 'offer' => 'crea-refonte', 'updated' => '2026-12-03',
            'title' => 'Refonte de site web : moderne, rapide, mobile — Birostweb',
            'description' => 'Site lent, daté ou mal adapté au mobile ? Refonte complète : nouveau design, performances et SEO revus, reprise de vos contenus. Devis gratuit.',
            'crumbs' => [$offres, ['Refonte de site', null]],
        ],
        '/landing-page' => [
            'type' => 'service', 'offer' => 'crea-landing', 'updated' => '2026-12-03',
            'title' => 'Création de landing page sur mesure — Birostweb',
            'description' => 'Une page unique et efficace pour une offre, un événement ou une campagne : sur mesure, responsive, avec formulaire de contact. Devis gratuit.',
            'crumbs' => [$offres, ['Landing page', null]],
        ],
        '/developpeur-web-troyes' => [
            'type' => 'zone', 'area' => 'Troyes', 'updated' => '2026-12-03',
            'title' => 'Développeur web à Troyes, création de sites — Birostweb',
            'description' => 'Développeur web freelance basé à Bréviandes, près de Troyes : création et refonte de sites pour les indépendants et entreprises troyennes.',
            'crumbs' => [['Développeur web à Troyes', null]],
        ],
        '/creation-site-internet-aube' => [
            'type' => 'zone', 'area' => 'Aube', 'updated' => '2026-12-03',
            'title' => 'Création de site internet dans l’Aube (10) — Birostweb',
            'description' => 'Création de site internet dans l’Aube : un développeur web local pour les commerces, artisans et indépendants du département. Devis gratuit.',
            'crumbs' => [['Création de site dans l’Aube', null]],
        ],
        '/realisations' => [
            'type' => 'hub', 'updated' => '2026-12-03',
            'title' => 'Réalisations : sites et applications web — Birostweb',
            'description' => 'Sites clients en ligne et projets web : Maison du Bonheur, Forum Hydrogen Business for Climate, Générique, jeux web. Contexte, choix techniques, rôle.',
            'crumbs' => [$real],
        ],
        '/realisations/maison-du-bonheur' => [
            'type' => 'case', 'updated' => '2026-12-03', 'case_url' => 'https://maisondubonheurstesavine.fr/',
            'image' => '/img/maisondubonheur.webp',
            'title' => 'Maison du Bonheur : site de réservation — Birostweb',
            'description' => 'Étude de cas : site vitrine et réservation pour deux logements touristiques à Troyes et Sainte-Savine, en Vue 3 et Vite, conçu de A à Z.',
            'crumbs' => [$real, ['Maison du Bonheur', null]],
        ],
        '/realisations/hydrogen-business-for-climate' => [
            'type' => 'case', 'updated' => '2026-12-03', 'case_url' => 'https://www.hydrogenbusinessforclimate.com',
            'image' => '/img/hydrogen_website.webp',
            'title' => 'Forum Hydrogen Business for Climate : refonte — Birostweb',
            'description' => 'Étude de cas : refonte WordPress bilingue FR/EN du site d’un forum international de la filière hydrogène, avec blocs sur mesure.',
            'crumbs' => [$real, ['Hydrogen Business for Climate', null]],
        ],
        '/realisations/generique' => [
            'type' => 'case', 'updated' => '2026-12-03', 'case_url' => 'https://generique.theo-birost.fr',
            'image' => '/img/generique.webp',
            'title' => 'Générique : application web d’index de cinéma — Birostweb',
            'description' => 'Projet : une application Vue 3 pour explorer films, interprètes et réalisateurs, avec recherche instantanée et fiches détaillées.',
            'crumbs' => [$real, ['Générique', null]],
        ],
        '/realisations/jeu-du-clicker' => [
            'type' => 'case', 'updated' => '2026-12-03', 'case_url' => 'https://portfolio.theo-birost.fr/clicker/',
            'image' => '/img/clicker_img.webp',
            'title' => 'Jeu du clicker : jeu web PHP et Docker — Birostweb',
            'description' => 'Projet personnel : un jeu de clic avec améliorations et classement, développé en HTML, Tailwind et PHP, déployé avec Docker.',
            'crumbs' => [$real, ['Jeu du clicker', null]],
        ],
        '/a-propos' => [
            'type' => 'about', 'updated' => '2026-12-03',
            'title' => 'À propos : Théo Birost, développeur web — Birostweb',
            'description' => 'Qui je suis, mon parcours (BUT MMI, stages à l’AER BFC et à la SCI Birost), ma méthode de travail et comment vérifier mon activité.',
            'crumbs' => [['À propos', null]],
        ],
    ];
}

function site_page(string $path): array
{
    $pages = site_pages();
    if (!isset($pages[$path])) {
        throw new InvalidArgumentException('Page inconnue : ' . $path);
    }
    return ['path' => $path] + $pages[$path];
}

function site_url(string $path): string
{
    return SITE_URL . $path;
}

/** Contenu du site (offres, bandeau), lu une fois ; seed en mémoire si le stockage échoue. */
function site_content(): array
{
    static $c = null;
    if ($c === null) {
        try {
            $c = cs_make_store()->get();
        } catch (\Throwable $e) {
            $c = cs_default_content();
        }
    }
    return $c;
}

/** Offre du store par id (null si absente ou inactive). */
function site_offer(string $id): ?array
{
    foreach (cs_offers(site_content()) as $o) {
        if (($o['id'] ?? '') === $id && !empty($o['active'])) {
            return $o;
        }
    }
    return null;
}

/* ---------------- Données structurées ---------------- */

function ld_business(): array
{
    return [
        '@type' => 'ProfessionalService',
        '@id' => SITE_URL . '/#business',
        'name' => NAP_NAME,
        'description' => 'Développeur web full-stack indépendant : sites vitrines, boutiques et applications sur-mesure, du design au déploiement.',
        'url' => SITE_URL . '/',
        'email' => NAP_EMAIL,
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => NAP_LOCALITY,
            'postalCode' => NAP_POSTCODE,
            'addressRegion' => NAP_REGION,
            'addressCountry' => 'FR',
        ],
        'areaServed' => ['France', 'Troyes', 'Aube'],
        'logo' => SITE_URL . '/favicon.png',
        'image' => SITE_URL . '/og-image.png',
        'founder' => ['@id' => SITE_URL . '/a-propos#theo-birost'],
        'sameAs' => [
            'https://www.instagram.com/birost.web/',
            'https://github.com/tbirostweb',
            'https://www.linkedin.com/company/birostweb/',
        ],
        'priceRange' => '€€',
    ];
}

function ld_person(): array
{
    return [
        '@type' => 'Person',
        '@id' => SITE_URL . '/a-propos#theo-birost',
        'name' => 'Théo Birost',
        'jobTitle' => 'Développeur web full-stack',
        'url' => SITE_URL . '/a-propos',
        'image' => SITE_URL . '/img/theo-birost-800.webp',
        'worksFor' => ['@id' => SITE_URL . '/#business'],
        'sameAs' => ['https://github.com/tbirostweb'],
    ];
}

function ld_website(): array
{
    return [
        '@type' => 'WebSite',
        '@id' => SITE_URL . '/#website',
        'url' => SITE_URL . '/',
        'name' => SITE_NAME,
        'inLanguage' => 'fr-FR',
        'publisher' => ['@id' => SITE_URL . '/#business'],
    ];
}

function ld_breadcrumb(array $page): ?array
{
    if (empty($page['crumbs'])) {
        return null;
    }
    $items = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Accueil', 'item' => SITE_URL . '/']];
    foreach ($page['crumbs'] as $i => [$name, $href]) {
        $items[] = ['@type' => 'ListItem', 'position' => $i + 2, 'name' => $name,
            'item' => SITE_URL . ($href ?? $page['path'])];
    }
    return ['@type' => 'BreadcrumbList', '@id' => site_url($page['path']) . '#breadcrumb', 'itemListElement' => $items];
}

/** Graphe JSON-LD complet d'une page (hors accueil, qui garde son bloc makesOffer). */
function ld_page_graph(array $page): array
{
    $url = site_url($page['path']);
    $types = ['about' => 'AboutPage', 'hub' => 'CollectionPage'];
    $webpage = [
        '@type' => $types[$page['type']] ?? 'WebPage',
        '@id' => $url . '#webpage',
        'url' => $url,
        'name' => $page['title'],
        'description' => $page['description'],
        'inLanguage' => 'fr-FR',
        'isPartOf' => ['@id' => SITE_URL . '/#website'],
        'about' => ['@id' => SITE_URL . '/#business'],
        'dateModified' => $page['updated'],
    ];
    $graph = [ld_business(), ld_website()];
    if ($bc = ld_breadcrumb($page)) {
        $webpage['breadcrumb'] = ['@id' => $bc['@id']];
        $graph[] = $bc;
    }
    if ($page['type'] === 'about') {
        $webpage['mainEntity'] = ['@id' => SITE_URL . '/a-propos#theo-birost'];
        $graph[] = ld_person();
    }
    if ($page['type'] === 'service' && ($o = site_offer($page['offer']))) {
        $service = [
            '@type' => 'Service',
            '@id' => $url . '#service',
            'name' => (string) $o['title'],
            'serviceType' => (string) $o['title'],
            'description' => (string) ($o['description'] ?? ''),
            'url' => $url,
            'provider' => ['@id' => SITE_URL . '/#business'],
            'areaServed' => [['@type' => 'Country', 'name' => 'France']],
        ];
        if ($offer = offers_offer_ld($o)) {
            unset($offer['itemOffered']);
            $service['offers'] = $offer;
        }
        $webpage['mainEntity'] = ['@id' => $service['@id']];
        $graph[] = $service;
    }
    if ($page['type'] === 'zone') {
        $webpage['about'] = ['@id' => SITE_URL . '/#business'];
        $webpage['spatialCoverage'] = ['@type' => 'Place', 'name' => $page['area']];
    }
    if ($page['type'] === 'case') {
        $graph[] = [
            '@type' => 'CreativeWork',
            '@id' => $url . '#projet',
            'name' => $page['crumbs'][count($page['crumbs']) - 1][0],
            'url' => $page['case_url'],
            'image' => SITE_URL . $page['image'],
            'creator' => ['@id' => SITE_URL . '/a-propos#theo-birost'],
        ];
        $webpage['mainEntity'] = ['@id' => $url . '#projet'];
    }
    array_splice($graph, 2, 0, [$webpage]);
    return ['@context' => 'https://schema.org', '@graph' => $graph];
}

function ld_script(array $data): string
{
    return '<script type="application/ld+json">'
        . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP)
        . '</script>';
}

/* ---------------- Gabarit HTML ---------------- */

/** Menu principal (identique sur toutes les pages, accueil compris). */
function site_nav_html(): string
{
    $links = [
        ['/realisations', 'Réalisations'],
        ['/#offres', 'Offres'],
        ['/a-propos', 'À propos'],
        ['/#faq', 'FAQ'],
    ];
    $h = '<header class="nav">' . "\n" . '  <div class="wrap nav__in">' . "\n"
        . '    <a href="/" class="brand" aria-label="Birostweb, accueil"><b></b>Birostweb</a>' . "\n"
        . '    <nav class="nav__links" id="menu" aria-label="Menu principal">' . "\n";
    foreach ($links as [$href, $label]) {
        $h .= '      <a href="' . $href . '">' . $label . '</a>' . "\n";
    }
    $h .= '      <a href="/#contact" class="btn btn-accent">Devis gratuit</a>' . "\n"
        . '    </nav>' . "\n"
        . '    <button class="nav__toggle" id="toggle" aria-label="Menu" aria-expanded="false" aria-controls="menu"><span></span><span></span><span></span></button>' . "\n"
        . '  </div>' . "\n"
        . cs_banner_html(cs_banner(site_content())) . "\n"
        . '</header>' . "\n";
    return $h;
}

/** Coordonnées visibles (NAP), identiques au JSON-LD. */
function site_nap_html(): string
{
    return '<address class="nap">'
        . '<b>' . h(NAP_NAME) . '</b>'
        . '<span>' . h(NAP_LOCALITY) . ' (' . h(NAP_POSTCODE) . '), près de Troyes · Aube</span>'
        . '<span><a href="mailto:' . h(NAP_EMAIL) . '">' . h(NAP_EMAIL) . '</a></span>'
        . '<span>SIRET ' . h(NAP_SIRET) . '</span>'
        . '</address>';
}

/** Pied de page commun : coordonnées + liens vers toutes les pages. */
function site_footer_html(): string
{
    $cols = [
        'Services' => [
            ['/creation-site-vitrine', 'Création de site vitrine'],
            ['/boutique-en-ligne', 'Boutique en ligne'],
            ['/refonte-site-web', 'Refonte de site web'],
            ['/landing-page', 'Landing page'],
            ['/#offres', 'Tous les tarifs'],
        ],
        'Zones' => [
            ['/developpeur-web-troyes', 'Développeur web à Troyes'],
            ['/creation-site-internet-aube', 'Création de site dans l’Aube'],
        ],
        'Réalisations' => [
            ['/realisations/maison-du-bonheur', 'Maison du Bonheur'],
            ['/realisations/hydrogen-business-for-climate', 'Hydrogen Business for Climate'],
            ['/realisations/generique', 'Générique'],
            ['/realisations', 'Toutes les réalisations'],
        ],
        'Birostweb' => [
            ['/a-propos', 'À propos'],
            ['/#contact', 'Contact et devis'],
            ['/#faq', 'Questions fréquentes'],
            ['/mentions-legales.html', 'Mentions légales'],
            ['/cgv.html', 'CGV'],
        ],
    ];
    $h = '<footer class="footer">' . "\n" . '  <div class="wrap">' . "\n" . '    <div class="footer__grid">' . "\n"
        . '      <div class="footer__id">' . site_nap_html() . '</div>' . "\n";
    foreach ($cols as $title => $links) {
        $h .= '      <nav class="footer__col" aria-label="' . h($title) . '"><span class="footer__t">' . h($title) . '</span>';
        foreach ($links as [$href, $label]) {
            $h .= '<a href="' . $href . '">' . h($label) . '</a>';
        }
        if ($title === 'Birostweb') {
            $h .= '<a href="#" data-consent-open hidden>Cookies</a>';
        }
        $h .= '</nav>' . "\n";
    }
    $h .= '    </div>' . "\n"
        . '    <div class="footer__meta"><span>© ' . date('Y') . ' ' . h(NAP_NAME) . ' · Micro-entreprise</span><span>Troyes &amp; Aube · France entière à distance</span></div>' . "\n"
        . '  </div>' . "\n" . '</footer>' . "\n";
    return $h;
}

/** Fil d'Ariane visible. */
function site_breadcrumb_html(array $page): string
{
    if (empty($page['crumbs'])) {
        return '';
    }
    $h = '<nav class="crumbs" aria-label="Fil d’Ariane"><ol><li><a href="/">Accueil</a></li>';
    foreach ($page['crumbs'] as $i => [$name, $href]) {
        $last = $i === count($page['crumbs']) - 1;
        $h .= $last ? '<li aria-current="page">' . h($name) . '</li>' : '<li><a href="' . h((string) $href) . '">' . h($name) . '</a></li>';
    }
    return $h . '</ol></nav>';
}

/** Bloc prix d'une offre (repris de l'admin, promo comprise). */
function site_offer_price_html(string $offerId): string
{
    $o = site_offer($offerId);
    if ($o === null) {
        return '';
    }
    return '<div class="pricebox"><span class="pricebox__l">' . h((string) ($o['price_label'] ?? 'Tarif')) . '</span>'
        . '<span class="pricebox__a">' . offers_price_html($o, '') . '</span>'
        . (($n = trim((string) ($o['price_note'] ?? ''))) !== '' ? '<span class="pricebox__n">' . h($n) . '</span>' : '')
        . '<span class="pricebox__n">Prix indicatif · le montant exact figure dans le devis gratuit</span></div>';
}

/** Début de page : <head> complet, menu, ouverture de <main>. */
function site_page_start(array $page): void
{
    $url = site_url($page['path']);
    $img = isset($page['image']) ? SITE_URL . $page['image'] : SITE_URL . '/og-image.png';
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($page['title']) ?></title>
<meta name="description" content="<?= h($page['description']) ?>">
<link rel="canonical" href="<?= h($url) ?>">
<meta name="robots" content="index, follow">
<meta name="author" content="Théo Birost">
<meta name="theme-color" content="#231F20">
<meta name="color-scheme" content="light">
<meta property="og:title" content="<?= h($page['title']) ?>">
<meta property="og:description" content="<?= h($page['description']) ?>">
<meta property="og:type" content="<?= $page['type'] === 'case' ? 'article' : 'website' ?>">
<meta property="og:locale" content="fr_FR">
<meta property="og:url" content="<?= h($url) ?>">
<meta property="og:site_name" content="<?= SITE_BRAND ?>">
<meta property="og:image" content="<?= h($img) ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" type="image/png" sizes="640x640" href="<?= asset('/favicon.png') ?>">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="preload" href="/fonts/ibmplexsans-400-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/ibmplexsanscondensed-700-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= asset('/fonts/fonts.css') ?>">
<link rel="manifest" href="<?= asset('/site.webmanifest') ?>">
<?= ld_script(ld_page_graph($page)) ?>

<link rel="stylesheet" href="<?= asset('/css/page.css') ?>">
<link rel="stylesheet" href="<?= asset('/css/studio.css') ?>">
<link rel="stylesheet" href="<?= asset('/css/shell.css') ?>">
<link rel="stylesheet" href="<?= asset('/css/banner.css') ?>">
<script src="<?= asset('/js/no-track.js') ?>"></script>
<script defer src="<?= asset('/js/nav.js') ?>"></script>
<script defer src="<?= asset('/js/consent.js') ?>"></script>
<script defer src="https://umami.birostweb.fr/script.js" data-do-not-track="true" data-website-id="0ee73c30-9df2-4d1a-99fc-1ae604e9562c"></script>
</head>
<body>
<?= site_nav_html() ?>
<main id="top" class="page page--<?= h($page['type']) ?>">
<?php
}

/** Bandeau d'appel à l'action final + fin de page. */
function site_page_end(array $page, string $ctaTitle = 'Parlons de votre projet.', string $ctaText = ''): void
{
    if ($ctaText === '') {
        $ctaText = 'Décrivez votre activité et ce que vous attendez de votre site. Je vous réponds sous 48h avec une première estimation, sans engagement.';
    }
    ?>
<section class="cta-band">
  <div class="wrap cta-band__in">
    <div>
      <h2 class="cta-band__t"><?= h($ctaTitle) ?></h2>
      <p class="cta-band__p"><?= h($ctaText) ?></p>
    </div>
    <div class="cta-band__a">
      <a href="/#contact" class="btn btn-accent btn-lg">Demander un devis gratuit</a>
      <a href="https://cal.com/birostweb" target="_blank" rel="noopener" class="btn btn-ghost btn-lg">Réserver un appel de 15 min</a>
    </div>
  </div>
</section>
</main>
<div class="sticky-cta"><a href="/#contact" class="btn btn-accent">Demander un devis gratuit</a></div>
<?= site_footer_html() ?>
</body>
</html>
<?php
}
