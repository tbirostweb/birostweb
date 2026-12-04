<?php
// Jeton anti-spam du formulaire : HMAC signé sur l'horodatage du rendu.
// send_mail.php vérifie la signature + un délai minimum avant d'accepter l'envoi.
require __DIR__ . '/vendor/autoload.php';
try {
    Dotenv\Dotenv::createImmutable(__DIR__)->load();
} catch (Dotenv\Exception\InvalidPathException $e) {
    // Pas de .env : normal en prod, les variables viennent de l'environnement Dokploy.
}
$contactFormTs    = time();
$contactSecret    = $_ENV['CONTACT_FORM_SECRET'] ?? $_SERVER['CONTACT_FORM_SECRET'] ?? getenv('CONTACT_FORM_SECRET') ?: '';
$contactFormToken = hash_hmac('sha256', (string) $contactFormTs, $contactSecret);

// Contenu dynamique des offres (ContentStore). Lecture résiliente : en cas de
// souci de stockage, on retombe sur le seed en mémoire (le site ne casse pas).
require __DIR__ . '/inc/offers_render.php';
try {
    $siteContent = cs_make_store()->get();
} catch (\Throwable $e) {
    $siteContent = cs_default_content();
}
$offersByTab = cs_offers_by_tab($siteContent);
// Tarif mensuel en vigueur du suivi (promo comprise), repris dans la FAQ.
$maintFrom = 'sur devis';
foreach ($offersByTab['maint'] as $o) {
    if ((int) ($o['cta_data']['data-mo'] ?? 0) > 0) {
        $maintFrom = 'dès ' . (cs_promo_active($o) && offers_start_price($o) > 0 ? offers_start_price($o) : (int) $o['cta_data']['data-mo']) . ' €/mois';
        break;
    }
}

// Cache-busting : ajoute ?v=<empreinte du contenu> aux fichiers statiques.
// Le .htaccess met ces URL versionnées en cache 1 an : dès qu'un fichier
// change, son empreinte (donc son URL) change et le navigateur le recharge.
function asset(string $path): string {
    $file = __DIR__ . '/' . ltrim($path, '/');
    return is_file($file) ? $path . '?v=' . substr(md5_file($file), 0, 8) : $path;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Développeur web freelance | Sites sur mesure — Birostweb</title>
<meta name="description" content="Création et refonte de sites web pour indépendants et petites entreprises, partout en France. Développeur freelance, devis gratuit, réponse sous 48 h.">
<link rel="canonical" href="https://birostweb.fr/">
<meta name="robots" content="index, follow">
<meta name="author" content="Théo Birost">
<meta name="theme-color" content="#231F20">
<meta name="color-scheme" content="light">
<!-- Open Graph -->
<meta property="og:title" content="Développeur web freelance | Sites sur mesure — Birostweb">
<meta property="og:description" content="Création et refonte de sites web pour indépendants et petites entreprises, partout en France. Développeur freelance, devis gratuit, réponse sous 48 h.">
<meta property="og:type" content="website">
<meta property="og:locale" content="fr_FR">
<meta property="og:url" content="https://birostweb.fr/">
<meta property="og:site_name" content="Théo Birost">
<meta property="og:image" content="https://birostweb.fr/og-image.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Théo Birost, développeur web freelance">
<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Développeur web freelance | Sites sur mesure — Birostweb">
<meta name="twitter:description" content="Création et refonte de sites web pour indépendants et petites entreprises, partout en France. Développeur freelance, devis gratuit, réponse sous 48 h.">
<meta name="twitter:image" content="https://birostweb.fr/og-image.png">
<!-- Favicon Birostweb (logo BW) -->
<link rel="icon" type="image/png" sizes="640x640" href="<?= asset('/favicon.png') ?>">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<!-- Polices auto-hébergées (RGPD : aucune requête vers Google) -->
<link rel="preload" href="/fonts/ibmplexsans-400-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/ibmplexsanscondensed-700-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= asset('/fonts/fonts.css') ?>">
<link rel="manifest" href="<?= asset('/site.webmanifest') ?>">
<!-- Widget anti-robot du formulaire (sans lui, send_mail.php refuse chaque envoi) -->
<script async type="module" src="<?= asset('/js/altcha.js') ?>"></script>
<script type="application/ld+json"><?= json_encode(array_merge(json_decode(<<<'LDJSON'
{"@context":"https://schema.org","@type":"ProfessionalService","@id":"https://birostweb.fr/#business","name":"Birostweb — Théo Birost","description":"Développeur web full-stack indépendant : sites vitrines, boutiques et applications sur mesure, du design au déploiement.","url":"https://birostweb.fr/","email":"contact@theo-birost.fr","telephone":"+33659753908","address":{"@type":"PostalAddress","addressLocality":"Bréviandes","postalCode":"10450","addressRegion":"Grand Est","addressCountry":"FR"},"areaServed":["France","Troyes","Aube"],"logo":"https://birostweb.fr/favicon.png","image":"https://birostweb.fr/og-image.png","founder":{"@type":"Person","name":"Théo Birost"},"sameAs":["https://www.instagram.com/birost.web/","https://github.com/tbirostweb","https://www.linkedin.com/company/birostweb/"],"priceRange":"€€"}
LDJSON
, true), ($ldOffers = offers_jsonld($siteContent)) ? ['makesOffer' => $ldOffers] : []), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<script type="application/ld+json">{"@context":"https://schema.org","@graph":[{"@type":"WebSite","@id":"https://birostweb.fr/#website","url":"https://birostweb.fr/","name":"Birostweb — Théo Birost","inLanguage":"fr-FR","publisher":{"@id":"https://birostweb.fr/#business"}},{"@type":"WebPage","@id":"https://birostweb.fr/#webpage","url":"https://birostweb.fr/","name":"Développeur web freelance | Sites sur mesure — Birostweb","inLanguage":"fr-FR","isPartOf":{"@id":"https://birostweb.fr/#website"},"about":{"@id":"https://birostweb.fr/#business"}}]}</script>
<style>
/* ================= TOKENS ================= */
:root{
  --paper:#E5E2D6;        /* greige (fond) */
  --surface:#FBFAF6;      /* blanc chaud (cartes) */
  --ink:#231F20;          /* noir chaud */
  --accent:#F0451E;       /* vermillon — change juste cette valeur pour reskin */
  --accent-d:#CE3711;     /* accent survol */
  --gray:#6E6A5F;         /* texte secondaire */
  --line:#CFCABC;         /* filet sur greige */
  --line-2:#E9E5DB;       /* filet sur blanc */
  /* zones sombres */
  --d-bg:#231F20; --d-text:#F0EDE4; --d-dim:#AEA99C; --d-line:#3A3532;
  --fd:'IBM Plex Sans Condensed',system-ui,sans-serif;
  --fb:'IBM Plex Sans',system-ui,sans-serif;
  --fm:'IBM Plex Mono',ui-monospace,monospace;
  --max:1160px; --r:10px;
}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{background:var(--paper);color:var(--ink);font-family:var(--fb);font-size:17px;line-height:1.6;-webkit-font-smoothing:antialiased;overflow-x:hidden}
a{color:inherit;text-decoration:none}
img{max-width:100%;display:block}
::selection{background:var(--accent);color:#fff}
:focus-visible{outline:2px solid var(--accent);outline-offset:3px}
.wrap{width:100%;max-width:var(--max);margin:0 auto;padding:0 24px}
.section{padding:clamp(48px,6.5vw,88px) 0}
.section--paper{background:var(--paper)}
.section--dark{background:var(--d-bg);color:var(--d-text)}

/* ================= TYPO ================= */
.eyebrow{font-family:var(--fm);font-weight:500;font-size:12px;letter-spacing:.16em;text-transform:uppercase;color:var(--accent);display:inline-flex;align-items:center;gap:11px}
.eyebrow::before{content:"";width:22px;height:2px;background:var(--accent)}
.section--dark .eyebrow{color:var(--accent)}
.h2{font-family:var(--fd);font-weight:700;line-height:1.02;font-size:clamp(30px,4.6vw,50px);letter-spacing:-.01em}
.lead{font-size:clamp(16.5px,1.7vw,19px);color:var(--gray);max-width:56ch;margin-top:14px}
.section--dark .lead{color:var(--d-dim)}
.sec-head{margin-bottom:clamp(28px,4vw,40px)}
.sec-head .eyebrow{margin-bottom:16px}
.accent{color:var(--accent)}

/* ================= BUTTONS ================= */
.btn{font-family:var(--fm);font-weight:500;font-size:13.5px;letter-spacing:.03em;padding:15px 26px;border-radius:var(--r);display:inline-flex;align-items:center;gap:9px;cursor:pointer;border:1.5px solid transparent;transition:.18s ease;white-space:nowrap}
.btn svg{width:15px;height:15px}
.btn-accent{background:var(--accent);color:#fff}
.btn-accent:hover{background:var(--accent-d)}
.btn-ghost{background:transparent;color:var(--ink);border-color:var(--ink)}
.btn-ghost:hover{background:var(--ink);color:var(--paper)}
.section--dark .btn-ghost{color:var(--d-text);border-color:var(--d-line)}
.section--dark .btn-ghost:hover{background:var(--d-text);color:var(--ink);border-color:var(--d-text)}
.btn-lg{padding:18px 32px;font-size:14.5px}

/* ================= NAV ================= */
.nav{position:sticky;top:0;z-index:60;background:rgba(229,226,214,.9);backdrop-filter:blur(8px);border-bottom:1px solid var(--line)}
.nav__in{display:flex;align-items:center;justify-content:space-between;height:66px}
.brand{font-family:var(--fd);font-weight:700;font-size:20px;letter-spacing:.01em;display:flex;align-items:center;gap:9px}
.brand b{width:9px;height:9px;background:var(--accent);border-radius:50%;display:inline-block}
.nav__links{display:flex;align-items:center;gap:28px}
.nav__links a:not(.btn){font-family:var(--fm);font-size:13px;color:var(--gray);transition:.15s}
.nav__links a:not(.btn):hover{color:var(--ink)}
.nav__toggle{display:none;background:none;border:1.5px solid var(--ink);border-radius:8px;width:44px;height:40px;cursor:pointer;flex-direction:column;gap:5px;align-items:center;justify-content:center}
.nav__toggle span{width:18px;height:1.5px;background:var(--ink)}

/* ================= HERO ================= */
.hero{padding:clamp(44px,6vw,80px) 0 clamp(56px,7vw,90px)}
.hero__grid{display:grid;grid-template-columns:1.35fr .95fr;gap:clamp(32px,5vw,64px);align-items:center}
.chip{display:inline-flex;align-items:center;gap:9px;font-family:var(--fm);font-size:12px;letter-spacing:.04em;color:var(--ink);background:var(--surface);border:1px solid var(--line);border-radius:100px;padding:8px 15px}
.chip b{width:8px;height:8px;border-radius:50%;background:var(--accent);display:inline-block}
.hero h1{font-family:var(--fd);font-weight:700;line-height:.98;font-size:clamp(42px,6.4vw,74px);letter-spacing:-.02em;margin:22px 0 20px}
.hero__sub{font-size:clamp(17px,1.9vw,20px);color:var(--gray);max-width:46ch}
.hero__cta{display:flex;flex-wrap:wrap;gap:14px;margin-top:32px}
.hero__note{font-family:var(--fm);font-size:12.5px;color:var(--gray);margin-top:18px;display:flex;align-items:center;gap:8px}
.hero__note svg{width:15px;height:15px;color:var(--accent)}
/* portrait : le texte décoratif de studio.css (illisible sur la photo) est masqué */
.hero .portrait::before{display:none}
/* portrait */
.portrait{position:relative;aspect-ratio:4/5;border-radius:var(--r);background:var(--surface);border:1px solid var(--line);display:flex;align-items:center;justify-content:center;overflow:hidden}
.portrait img{width:100%;height:100%;object-fit:cover}
.portrait__mono{font-family:var(--fd);font-weight:700;font-size:clamp(88px,12vw,140px);color:var(--ink);line-height:1;letter-spacing:-.04em}
.portrait__badge{position:absolute;left:14px;bottom:14px;right:14px;display:flex;justify-content:space-between;align-items:center;background:var(--ink);color:var(--paper);border-radius:8px;padding:11px 14px;font-family:var(--fm);font-size:11.5px;letter-spacing:.04em}
.portrait__badge .dot{color:var(--accent)}

/* ================= BENEFITS BAR ================= */
.bene{background:var(--ink);color:var(--d-text)}
.bene__grid{display:grid;grid-template-columns:repeat(3,1fr)}
.bcell{padding:clamp(22px,2.6vw,32px) clamp(18px,2vw,28px);border-left:1px solid var(--d-line)}
.bcell:first-child{border-left:0;padding-left:0}
.bcell .t{font-family:var(--fd);font-weight:600;font-size:clamp(16px,1.6vw,19px);line-height:1.2}

/* ================= REALISATIONS ================= */
.projects{display:flex;flex-direction:column;gap:clamp(20px,3vw,32px)}
.project{display:grid;grid-template-columns:1.05fr .95fr;gap:clamp(24px,4vw,52px);align-items:center}
.project:nth-child(even) .shot{order:2}
.shot{border:1px solid var(--line);border-radius:var(--r);overflow:hidden;background:var(--surface);box-shadow:0 1px 0 rgba(35,31,32,.04)}
.shot__bar{display:flex;align-items:center;gap:6px;padding:11px 14px;border-bottom:1px solid var(--line-2);background:#F1EEE7}
.shot__bar i{width:10px;height:10px;border-radius:50%;background:var(--line)}
.shot__bar i:first-child{background:var(--accent)}
.shot__url{font-family:var(--fm);font-size:11px;color:var(--gray);margin-left:8px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.shot__img{aspect-ratio:16/10;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;background:repeating-linear-gradient(-45deg,#F3F1EA,#F3F1EA 12px,#EFECE3 12px,#EFECE3 24px);color:var(--gray)}
.shot__img img{width:100%;height:100%;object-fit:cover;object-position:top}
.shot__ph{font-family:var(--fd);font-weight:700;font-size:clamp(22px,3vw,30px);color:#C7C1B2}
.shot__phk{font-family:var(--fm);font-size:11px;letter-spacing:.14em;color:#C7C1B2;text-transform:uppercase}
.project__k{font-family:var(--fm);font-size:12px;letter-spacing:.1em;color:var(--accent);text-transform:uppercase}
.project h3{font-family:var(--fd);font-weight:700;font-size:clamp(24px,3vw,34px);line-height:1.03;margin:12px 0 6px}
.project__ctx{font-family:var(--fm);font-size:12.5px;color:var(--gray);text-transform:uppercase;letter-spacing:.02em}
.project p{margin:16px 0 18px;color:var(--ink);max-width:46ch}
.project .tags{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:20px}
.tag{font-family:var(--fm);font-size:11.5px;color:var(--gray);border:1px solid var(--line);border-radius:6px;padding:5px 10px;white-space:nowrap}
.plink{font-family:var(--fm);font-size:13px;color:var(--accent);display:inline-flex;align-items:center;gap:8px;font-weight:500}
.plink svg{width:14px;height:14px;transition:transform .2s}
.plink:hover svg{transform:translate(2px,-2px)}

/* ================= OFFRES ================= */
.offers{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.offer{position:relative;display:flex;flex-direction:column;background:var(--surface);border:1px solid var(--line);border-radius:var(--r);padding:clamp(28px,3vw,38px)}
.offer--feat{border-color:var(--accent);box-shadow:0 0 0 1px var(--accent)}
.offer__badge{position:absolute;top:-12px;left:clamp(28px,3vw,38px);font-family:var(--fm);font-size:11px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;background:var(--accent);color:#fff;padding:5px 12px;border-radius:6px}
.offer__kind{display:block;margin-top:6px;font-family:var(--fm);font-size:11.5px;letter-spacing:.1em;text-transform:uppercase;color:var(--gray)}
.offer h3{font-family:var(--fd);font-weight:700;font-size:clamp(22px,2.3vw,27px);line-height:1.04}
.offer__promise{font-weight:500;font-size:15.5px;line-height:1.45;margin:10px 0 18px;padding-bottom:18px;border-bottom:1px solid var(--line-2)}
.offer__inc{font-size:14.5px;line-height:1.55;color:var(--gray)}
.offer__inc b{color:var(--ink);font-weight:600;font-family:var(--fm);font-size:11px;letter-spacing:.14em;text-transform:uppercase;display:block;margin-bottom:6px}
.offer__price{margin-top:auto;padding-top:18px}
.offer__price .lbl{font-family:var(--fm);font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:var(--gray)}
.offer__price .amt{font-family:var(--fd);font-weight:700;font-size:clamp(26px,2.6vw,32px);line-height:1.1;margin-top:2px}
.offer__price .amt span{font-family:var(--fb);font-weight:500;font-size:14px;color:var(--gray)}
.offer__price .note{font-family:var(--fm);font-size:11.5px;color:var(--gray);margin-top:6px}
.offer .btn{margin-top:20px;justify-content:center}
.offer--feat .btn-ghost{background:var(--accent);color:#fff;border-color:var(--accent)}
.offer--feat .btn-ghost:hover{background:var(--accent-d);border-color:var(--accent-d)}
.addon{display:flex;align-items:center;flex-wrap:wrap;gap:10px 26px;margin-top:20px;padding:20px clamp(22px,2.4vw,30px);background:var(--surface);border:1px dashed var(--line);border-radius:var(--r)}
.addon .t{font-family:var(--fm);font-size:13px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:var(--ink);white-space:nowrap}
.addon .t span{color:var(--accent)}
.addon .d{font-size:14px;color:var(--gray);flex:1 1 260px}
.addon .p{font-family:var(--fm);font-size:13px;color:var(--ink);white-space:nowrap}
/* --- Offre sur-mesure (bandeau sombre) --- */
.custom{margin-top:22px;display:grid;grid-template-columns:1fr auto;gap:clamp(20px,3vw,44px);align-items:center;background:var(--ink);color:var(--d-text);border-radius:var(--r);padding:clamp(28px,3.4vw,42px)}
.custom__k{font-family:var(--fm);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--accent);display:inline-flex;align-items:center;gap:10px}
.custom__k::before{content:"";width:20px;height:2px;background:var(--accent)}
.custom h3{font-family:var(--fd);font-weight:700;font-size:clamp(23px,2.6vw,31px);line-height:1.04;margin:12px 0 10px;color:var(--d-text)}
.custom p{font-size:15px;line-height:1.55;color:var(--d-dim);max-width:58ch}
.custom .btn-accent{background:var(--accent);color:#fff}
.custom .btn-accent:hover{background:var(--accent-d)}
/* --- Maintenance mensuelle --- */
.maint{margin-top:clamp(52px,7vw,84px)}
.maint__head{max-width:660px;margin-bottom:clamp(28px,4vw,40px)}
.maint__head .eyebrow{margin-bottom:14px}
.maint__head h3{font-family:var(--fd);font-weight:700;font-size:clamp(26px,3.4vw,38px);line-height:1.03;letter-spacing:-.01em}
.maint__head p{color:var(--gray);margin-top:12px;font-size:16px;line-height:1.55}
.plans{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;max-width:860px}
.plan{position:relative;display:flex;flex-direction:column;background:var(--surface);border:1px solid var(--line);border-radius:var(--r);padding:clamp(26px,2.8vw,34px)}
.plan--feat{border-color:var(--accent);box-shadow:0 0 0 1px var(--accent)}
.plan__badge{position:absolute;top:-12px;left:clamp(26px,2.8vw,34px);font-family:var(--fm);font-size:11px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;background:var(--accent);color:#fff;padding:5px 12px;border-radius:6px}
.plan__name{font-family:var(--fd);font-weight:700;font-size:clamp(20px,2vw,23px)}
.plan__price{margin:12px 0 3px;font-family:var(--fd);font-weight:700;font-size:clamp(30px,3.4vw,38px);line-height:1;letter-spacing:-.02em}
.plan__price span{font-family:var(--fb);font-weight:500;font-size:15px;color:var(--gray);letter-spacing:0}
.plan__for{font-family:var(--fm);font-size:12px;color:var(--gray);letter-spacing:.02em;padding-bottom:18px;border-bottom:1px solid var(--line-2)}
.plan__list{list-style:none;margin:18px 0 0;padding:0;display:flex;flex-direction:column;gap:11px;flex:1}
.plan__list li{position:relative;padding-left:26px;font-size:14.5px;line-height:1.45;color:var(--ink)}
.plan__list li::before{content:"";position:absolute;left:2px;top:3px;width:13px;height:8px;border-left:2px solid var(--accent);border-bottom:2px solid var(--accent);transform:rotate(-45deg)}
.plan__packs{margin-top:18px;border-top:1px solid var(--line-2);padding-top:16px;display:flex;flex-direction:column;gap:10px}
.plan__packs .pk-lbl{font-family:var(--fm);font-size:10.5px;letter-spacing:.14em;text-transform:uppercase;color:var(--gray)}
.plan__pack{display:flex;justify-content:space-between;align-items:baseline;gap:12px;font-family:var(--fm);font-size:14px}
.plan__pack .a{color:var(--ink)}
.plan__pack .b{color:var(--ink);font-weight:500;white-space:nowrap}
.plan__pack .b small{color:var(--accent);font-size:11.5px;margin-left:7px;font-weight:500}
.plan .btn{margin-top:22px;justify-content:center}
.plan--feat .btn-ghost{background:var(--accent);color:#fff;border-color:var(--accent)}
.plan--feat .btn-ghost:hover{background:var(--accent-d);border-color:var(--accent-d)}
.maint__note{font-family:var(--fm);font-size:12.5px;color:var(--gray);margin-top:24px;display:flex;align-items:center;gap:10px}
.maint__note::before{content:"";width:22px;height:1px;background:var(--accent);flex:none}

/* ================= APPROCHE ================= */
.steps{display:grid;grid-template-columns:repeat(3,1fr);gap:clamp(20px,3vw,30px)}
.step{border-top:2px solid var(--accent);padding-top:20px}
.step .n{font-family:var(--fm);font-size:13px;color:var(--accent);letter-spacing:.08em}
.step h3{font-family:var(--fd);font-weight:700;font-size:22px;margin:12px 0 10px;color:var(--d-text)}
.step p{font-size:15.5px;color:var(--d-dim);line-height:1.55}
.stack{display:flex;flex-wrap:wrap;gap:9px;margin-top:clamp(38px,5vw,56px)}
.section--dark .tag{color:var(--d-dim);border-color:var(--d-line)}


/* ================= FAQ ================= */
.faq{max-width:820px}
.faq__item{border-bottom:1px solid var(--line)}
.faq__q{width:100%;text-align:left;background:none;border:0;cursor:pointer;padding:22px 0;display:flex;justify-content:space-between;align-items:center;gap:20px;font-family:var(--fd);font-weight:600;font-size:clamp(17px,1.8vw,20px);color:var(--ink)}
.faq__q .ic{flex:none;width:22px;height:22px;position:relative}
.faq__q .ic::before,.faq__q .ic::after{content:"";position:absolute;background:var(--accent);border-radius:2px;transition:.2s;top:50%;left:50%;transform:translate(-50%,-50%)}
.faq__q .ic::before{width:14px;height:2px}
.faq__q .ic::after{width:2px;height:14px}
.faq__item.open .ic::after{transform:translate(-50%,-50%) scaleY(0)}
.faq__a{max-height:0;overflow:hidden;transition:max-height .3s ease}
.faq__a p{padding:0 0 22px;color:var(--gray);font-size:15.5px;line-height:1.6;max-width:70ch}

/* ================= CONTACT / CTA ================= */
.cta__grid{display:grid;grid-template-columns:1fr .9fr;gap:clamp(34px,6vw,72px);align-items:start}
.cta h2{font-size:clamp(32px,4.6vw,54px);margin-bottom:16px}
.manifest{margin-top:28px;border-top:1px solid var(--d-line)}
.mrow{display:grid;grid-template-columns:110px 1fr;gap:16px;padding:13px 0;border-bottom:1px solid var(--d-line);align-items:baseline}
.mrow .mk{font-family:var(--fm);font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:var(--accent)}
.mrow .mv{font-family:var(--fm);font-size:14.5px;color:var(--d-text);word-break:break-word}
.mrow .mv a:hover{color:var(--accent)}
.form{display:flex;flex-direction:column;gap:16px;background:rgba(255,255,255,.03);border:1px solid var(--d-line);border-radius:var(--r);padding:clamp(22px,3vw,30px)}
.field label{font-family:var(--fm);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--d-dim);display:block;margin-bottom:8px}
.field input,.field textarea{width:100%;background:rgba(255,255,255,.04);border:1px solid var(--d-line);border-radius:8px;color:var(--d-text);font-family:var(--fb);font-size:16px;padding:12px 14px;transition:.2s}
.field input:focus,.field textarea:focus{outline:none;border-color:var(--accent)}
.field textarea{resize:vertical;min-height:110px}

/* ================= FOOTER ================= */
.footer{background:var(--d-bg);color:var(--d-dim);padding:36px 0 30px;border-top:1px solid var(--d-line)}
.footer__in{display:flex;flex-wrap:wrap;gap:18px;justify-content:space-between;align-items:center}
.footer__b{font-family:var(--fd);font-weight:700;color:var(--d-text);font-size:16px}
.footer__l{display:flex;gap:20px;flex-wrap:wrap}
.footer__l a{font-family:var(--fm);font-size:12px;color:var(--d-dim)}
.footer__l a:hover{color:var(--accent)}
.footer__meta{width:100%;margin-top:22px;padding-top:20px;border-top:1px solid var(--d-line);font-family:var(--fm);font-size:11.5px;color:var(--d-dim);display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px}

/* ================= REVEAL ================= */
.reveal{opacity:0;transform:translateY(14px);transition:opacity .6s ease,transform .6s ease}
.reveal.in{opacity:1;transform:none}

/* ================= RESPONSIVE ================= */
@media (max-width:920px){
  .hero__grid,.cta__grid{grid-template-columns:1fr;gap:36px}
  .hero__card{max-width:380px}
  .project,.project:nth-child(even) .shot{grid-template-columns:1fr;order:0}
  .project .shot{order:0!important}
  .offers,.steps,.plans{grid-template-columns:1fr 1fr}
  .custom{grid-template-columns:1fr;gap:22px}
  .custom .btn{width:100%;justify-content:center}
  .steps{gap:24px}
}
@media (max-width:640px){
  .nav__links{position:absolute;top:66px;left:0;right:0;background:var(--paper);border-bottom:1px solid var(--line);flex-direction:column;align-items:flex-start;gap:0;padding:8px 24px 20px;display:none}
  .nav__links.open{display:flex}
  .nav__links a:not(.btn){width:100%;padding:13px 0;border-bottom:1px solid var(--line)}
  .nav__links .btn{margin-top:14px;width:100%;justify-content:center}
  .nav__toggle{display:flex}
  .offers,.steps,.plans{grid-template-columns:1fr}
  .mrow{grid-template-columns:84px 1fr;gap:12px}
}
@media (prefers-reduced-motion:reduce){
  html{scroll-behavior:auto}
  .reveal{opacity:1!important;transform:none!important}
  *{transition:none!important}
}

/* ===== Projets : rôle + liens (repris du portfolio) ===== */
.project__role{font-size:14.5px;color:var(--gray);margin:-6px 0 16px;line-height:1.5}
.project__role b{color:var(--ink);font-family:var(--fm);font-size:11px;letter-spacing:.12em;text-transform:uppercase;margin-right:8px}
.project__links{display:flex;flex-wrap:wrap;gap:12px 22px}

/* ===== Autres projets (mini-grid) ===== */
.subhead{font-family:var(--fm);font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--gray);margin:clamp(32px,4vw,44px) 0 18px;display:flex;align-items:center;gap:14px}
.subhead::after{content:"";flex:1;height:1px;background:var(--line)}
.mini-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:20px}
.mini{background:var(--surface);border:1px solid var(--line);border-radius:var(--r);padding:clamp(22px,2.4vw,28px);display:flex;flex-direction:column;transition:border-color .2s}
.mini:hover{border-color:var(--ink)}
.mini__k{font-family:var(--fm);font-size:11px;letter-spacing:.12em;color:var(--accent);text-transform:uppercase}
.mini h3{font-family:var(--fd);font-weight:700;font-size:22px;line-height:1.05;margin:9px 0 8px}
.mini p{font-size:14.5px;color:var(--gray);line-height:1.5;margin-bottom:14px}
.mini .tags{margin-top:auto;margin-bottom:16px}

/* ===== Champs select du formulaire ===== */
.field select{width:100%;background:rgba(255,255,255,.04);border:1px solid var(--d-line);border-radius:8px;color:var(--d-text);font-family:var(--fb);font-size:16px;padding:12px 40px 12px 14px;transition:.2s;appearance:none;-webkit-appearance:none;cursor:pointer;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23AEA99C' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 12px center;background-size:18px}
.field select:focus{outline:none;border-color:var(--accent)}
.field select option{background:var(--d-bg);color:var(--d-text)}
.form__status{font-family:var(--fm);font-size:13px;line-height:1.5;padding:12px 14px;border-radius:8px;display:none}
.form__status.ok{display:block;background:rgba(240,69,30,.10);border:1px solid var(--accent);color:var(--d-text)}
.form__status.err{display:block;background:rgba(255,255,255,.04);border:1px solid var(--d-line);color:var(--d-dim)}

@media (max-width:640px){.mini-grid{grid-template-columns:1fr}}

/* ===== CTA sticky mobile ===== */
.sticky-cta{display:none}
@media (max-width:640px){
  body{padding-bottom:74px}
  .sticky-cta{display:flex;position:fixed;left:0;right:0;bottom:0;z-index:70;padding:10px 16px calc(10px + env(safe-area-inset-bottom));background:rgba(229,226,214,.95);backdrop-filter:blur(8px);border-top:1px solid var(--line)}
  .sticky-cta .btn{flex:1;justify-content:center}
}

/* ===== Captcha Altcha (thème sombre du formulaire) ===== */
altcha-widget{display:block;margin:2px 0;--altcha-max-width:100%;--altcha-border-radius:8px;--altcha-border-width:1px;--altcha-color-base:rgba(255,255,255,.04);--altcha-color-border:var(--d-line);--altcha-color-border-focus:var(--accent);--altcha-color-text:var(--d-text);--altcha-color-footer-bg:transparent}

/* ===== Hébergement (3 cartes) ===== */
.hosting{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
@media (max-width:920px){.hosting{grid-template-columns:1fr}}

/* ===== Onglets des offres (CSS pur) ===== */
.tabs{position:relative}
.tabs>input{position:absolute;width:1px;height:1px;opacity:0;pointer-events:none}
.tabs__nav{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:clamp(28px,4vw,44px)}
.tabs__nav label{font-family:var(--fm);font-size:13.5px;letter-spacing:.02em;padding:12px 20px;border:1.5px solid var(--line);border-radius:8px;cursor:pointer;color:var(--gray);background:var(--surface);transition:.15s;white-space:nowrap}
.tabs__nav label:hover{color:var(--ink);border-color:var(--ink)}
.tabs__panel{display:none}
#tab-crea:checked~.tabs__nav label[for="tab-crea"],#tab-heb:checked~.tabs__nav label[for="tab-heb"],#tab-seo:checked~.tabs__nav label[for="tab-seo"],#tab-maint:checked~.tabs__nav label[for="tab-maint"]{background:var(--accent);border-color:var(--accent);color:#fff}
#tab-crea:checked~#panel-crea,#tab-heb:checked~#panel-heb,#tab-seo:checked~#panel-seo,#tab-maint:checked~#panel-maint{display:block}
.tabs__panel .reveal{opacity:1;transform:none}
/* Facturation mensuelle / annuelle (CSS pur, radios #bill-m / #bill-y ; position:fixed pour ne pas faire sauter la page au clic) */
#bill-m,#bill-y{position:fixed;top:0;left:0}
.bill-toggle{display:inline-flex;gap:4px;padding:4px;margin-bottom:clamp(20px,3vw,28px);border:1.5px solid var(--line);border-radius:10px;background:var(--surface)}
.bill-toggle label{display:inline-flex;align-items:center;padding:9px 18px;border-radius:7px;font-family:var(--fm);font-size:13.5px;letter-spacing:.02em;color:var(--gray);cursor:pointer;transition:.15s;white-space:nowrap}
#bill-m:checked~.tabs__panel label[for="bill-m"],#bill-y:checked~.tabs__panel label[for="bill-y"]{background:var(--ink);color:#fff}
#tab-crea:focus-visible~.tabs__nav label[for="tab-crea"],#tab-heb:focus-visible~.tabs__nav label[for="tab-heb"],#tab-seo:focus-visible~.tabs__nav label[for="tab-seo"],#tab-maint:focus-visible~.tabs__nav label[for="tab-maint"]{outline:2px solid var(--ink);outline-offset:3px}
.maint__included{max-width:660px;margin:0 0 clamp(20px,3vw,28px);padding:12px 16px;border-left:3px solid var(--accent);background:var(--surface);font-size:15px;line-height:1.5}
.maint__included:focus{outline:2px solid var(--accent);outline-offset:2px}
#bill-m:focus-visible~.tabs__panel label[for="bill-m"],#bill-y:focus-visible~.tabs__panel label[for="bill-y"]{outline:2px solid var(--accent);outline-offset:2px}
.bill{font-style:normal}
#bill-m:checked~.tabs__panel .bill--y,#bill-y:checked~.tabs__panel .bill--m{display:none}
@media (min-width:921px){#panel-seo .plans{grid-template-columns:repeat(3,1fr);max-width:1100px}}
.plan--later{border-style:dashed;background:transparent;justify-content:flex-start}
.plan--later[hidden]{display:none}
.plan--later .plan__name{font-size:20px}
.plan--later .plan__for{margin-top:10px;font-size:15px}
.plan__annual{margin:0 0 6px;font-size:13.5px;color:var(--gray)}
#bill-y:checked~.tabs__panel .plan__annual{color:var(--accent)}
.plan__steps{display:flex;flex-direction:column;gap:4px;color:var(--gray);font-size:14px}
.plan__steps s{margin-right:6px;font-family:var(--fd);font-weight:700;text-decoration-thickness:1px}
.plan__steps .bf{color:var(--accent);font-weight:600}
.plan__steps .bf b{margin-right:6px;font-family:var(--fd);font-size:1.15em}
.plan__steps .pm{margin-top:2px;color:var(--ink)}
@media (max-width:640px){.bill-toggle{display:flex}.bill-toggle label{flex:1;justify-content:center;padding:9px 8px}}

/* Mobile : contenu secondaire replié / compacté (voir js/offers-fold.js) */
@media (max-width:640px){
  .section{padding:38px 0}
  .sec-head{margin-bottom:22px}
  .sec-head .lead{font-size:15.5px}
  .hero{padding:28px 0 36px}
  .hero__card{max-width:none;width:100%}
  .portrait{aspect-ratio:1/1}
  .portrait img{object-position:center 20%}
  .portrait__badge{left:10px;right:10px;bottom:10px;padding:8px 12px;font-size:12px;gap:2px 12px;flex-wrap:wrap}
  .hero__note{display:none}
  .bene__grid{grid-template-columns:1fr}
  .bcell{padding:13px 0;border-left:0}
  .bcell+.bcell{border-top:1px solid var(--d-line)}
  .bcell .t{font-size:15px}
  .js-fold .project .shot__img{aspect-ratio:16/8}
  .js-fold .project:not(.is-open) .fold{display:none}
  .js-fold .project .fold-toggle{display:flex;width:fit-content;margin-top:10px;margin-bottom:10px}
  .js-fold .project{gap:16px}
  .js-fold .project.is-open .project__links{margin-top:4px}
  .steps{gap:18px}
  .step{padding-top:14px}
  .step p{font-size:14.5px}
  .manifest .mrow:nth-child(2),.manifest .mrow:nth-child(3){display:none}
}

/* Offres repliables sur mobile (voir js/offers-fold.js) */
.fold-toggle{display:none}
@media (max-width:640px){
  .js-fold .fold-toggle{display:inline-flex;align-items:center;gap:8px;align-self:flex-start;margin-top:14px;padding:6px 0;background:none;border:0;border-bottom:1px solid var(--accent);font-family:var(--fm);font-size:13px;letter-spacing:.02em;color:var(--accent);cursor:pointer}
  .js-fold .fold-toggle::after{content:"";width:7px;height:7px;border-right:1.5px solid currentColor;border-bottom:1.5px solid currentColor;transform:rotate(45deg) translateY(-2px);transition:transform .15s}
  .js-fold .is-open .fold-toggle::after{transform:rotate(-135deg) translateY(-2px)}
  .js-fold .offer:not(.is-open) .fold,.js-fold .plan:not(.is-open) .fold,
  .js-fold .offer:not(.is-open) .offer__price .indic{display:none}
  .js-fold .offer,.js-fold .plan{padding:22px 22px 20px}
  .js-fold .offer__price{padding-top:12px}
  .js-fold .offer:not(.is-open) .offer__top{margin-bottom:8px}
}

/* ===== Estimation (configurateur d'offre) ===== */
.estimate{background:rgba(240,69,30,.10);border:1px solid var(--accent);border-radius:10px;padding:16px 18px;margin-bottom:4px}
.estimate__t{font-family:var(--fm);font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:var(--accent);margin-bottom:10px}
.estimate__row{display:flex;justify-content:space-between;gap:12px;font-size:13.5px;color:var(--d-dim);padding:3px 0}
.estimate__row b{color:var(--d-text);font-weight:600;text-align:right}
.estimate__total{margin-top:10px;padding-top:10px;border-top:1px solid var(--d-line);display:flex;flex-direction:column;gap:4px}
.estimate__sum{display:flex;justify-content:space-between;align-items:baseline;gap:12px;font-size:13.5px;color:var(--d-dim)}
.estimate__sum b{font-family:var(--fd);font-weight:700;font-size:17px;color:var(--d-text);text-align:right}
.estimate:focus{outline:2px solid var(--accent);outline-offset:3px}
.estimate__note{font-family:var(--fm);font-size:11px;color:var(--d-dim);margin-top:8px;line-height:1.5}
</style>
<link rel="stylesheet" href="<?= asset('/css/studio.css') ?>">
<link rel="stylesheet" href="<?= asset('/css/banner.css') ?>">
<!-- Animations : GSAP auto-hébergé (CSP 'self'), voir js/motion/ -->
<link rel="stylesheet" href="<?= asset('/css/motion.css') ?>">
<script src="<?= asset('/js/no-track.js') ?>"></script>
<script src="<?= asset('/js/motion/init.js') ?>"></script>
<script src="<?= asset('/js/offers-fold.js') ?>"></script>
<script defer src="<?= asset('/js/consent.js') ?>"></script>
<script defer src="<?= asset('/js/lib/gsap.min.js') ?>"></script>
<script defer src="<?= asset('/js/lib/ScrollTrigger.min.js') ?>"></script>
<script defer src="<?= asset('/js/lib/SplitText.min.js') ?>"></script>
<script defer src="<?= asset('/js/motion/core.js') ?>"></script>
<script defer src="<?= asset('/js/motion/site.js') ?>"></script>
  <script defer src="https://umami.birostweb.fr/script.js" data-do-not-track="true" data-website-id="0ee73c30-9df2-4d1a-99fc-1ae604e9562c"></script>
</head>
<body>

<!-- ============ NAV ============ -->
<header class="nav">
  <div class="wrap nav__in">
    <a href="#top" class="brand"><b></b>Birostweb</a>
    <nav class="nav__links" id="menu">
      <a href="#realisations">Réalisations</a>
      <a href="#offres">Offres</a>
      <a href="#approche">Approche</a>
      <a href="#faq">FAQ</a>
      <a href="#contact" class="btn btn-accent">Devis gratuit</a>
    </nav>
    <button class="nav__toggle" id="toggle" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
  </div>
<?= cs_banner_html(cs_banner($siteContent)) ?>
</header>

<main id="top">

<!-- ============ HERO ============ -->
<section class="hero">
  <div class="wrap hero__grid">
    <div>
      <span class="chip"><b></b>Disponible · Réponse sous 48 h</span>
      <h1>Création et refonte de <span class="accent">sites web</span></h1>
      <p class="hero__sub">Je suis Théo Birost, développeur web freelance près de Troyes. Je crée des sites et des boutiques en ligne pour les indépendants et les petites entreprises. Du premier appel à la mise en ligne, vous échangez directement avec moi. Je travaille à distance partout en France.</p>
      <div class="hero__cta">
        <a href="#contact" class="btn btn-accent btn-lg">Demander un devis gratuit
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        <a href="#realisations" class="btn btn-ghost btn-lg">Voir mes réalisations</a>
      </div>
      <p class="hero__note">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
        <span>Dernier projet livré : <a href="https://maisondubonheurstesavine.fr/" target="_blank" rel="noopener">Maison du Bonheur</a>, site de réservation pour deux logements touristiques (Vue 3, Vite, SEO).</span>
      </p>
    </div>
    <aside class="hero__card">
      <div class="portrait">
        <img src="<?= asset('/img/theo-birost.webp') ?>" srcset="<?= asset('/img/theo-birost-800.webp') ?> 800w, <?= asset('/img/theo-birost.webp') ?> 1003w" sizes="(max-width: 920px) min(380px, 100vw), 460px" alt="Théo Birost, développeur web" width="1003" height="1254" fetchpriority="high" decoding="async">
        <div class="portrait__badge"><span>Théo Birost</span><span class="dot">● France · Remote</span></div>
      </div>
    </aside>
  </div>
</section>

<!-- ============ BENEFITS ============ -->
<div class="bene">
  <div class="wrap bene__grid">
    <div class="bcell"><div class="t">Site vitrine en 2 à 4 semaines</div></div>
    <div class="bcell"><div class="t">Lisible sur mobile comme sur ordinateur</div></div>
    <div class="bcell"><div class="t">Un devis détaillé avant de vous engager</div></div>
  </div>
</div>

<!-- ============ REALISATIONS ============ -->
<section class="section section--paper" id="realisations">
  <div class="wrap">
    <div class="sec-head">
      <span class="eyebrow">Réalisations</span>
      <h2 class="h2 reveal">Deux sites clients et mes projets personnels</h2>
      <p class="lead reveal">J’ai réalisé les deux premiers sites pendant mes stages. Vous pouvez les consulter en ligne. Les autres sont des projets que j’ai développés de mon côté.</p>
    </div>
    <div class="projects">

      <article class="project reveal">
        <div class="shot">
          <div class="shot__bar"><i></i><i></i><i></i><span class="shot__url">maisondubonheurstesavine.fr</span></div>
          <div class="shot__img"><img src="<?= asset('/img/maisondubonheur.webp') ?>" alt="Maison du Bonheur — site de réservation" width="1400" height="875" loading="lazy" decoding="async"></div>
        </div>
        <div>
          <span class="project__k">Projet client · Stage</span>
          <h3>Maison du Bonheur</h3>
          <span class="project__ctx">Site de réservation · Deux logements touristiques</span>
          <button type="button" class="fold-toggle" aria-expanded="false"><span>Voir le détail</span></button>
          <p class="fold">Le site de deux appartements meublés à Troyes et Sainte-Savine. Il présente les logements, les avis des voyageurs et l'accueil de l'hôtesse, et mène le visiteur jusqu'à la réservation.</p>
          <p class="project__role fold"><b>Mon rôle</b>Seul développeur, de la conception à la mise en ligne, pendant mon stage à la SCI Birost.</p>
          <div class="tags fold"><span class="tag">Vue 3</span><span class="tag">Vite</span><span class="tag">JavaScript</span><span class="tag">SEO</span></div>
          <div class="project__links">
            <a class="plink" href="https://maisondubonheurstesavine.fr/" target="_blank" rel="noopener">Voir le site
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M9 7h8v8"/></svg></a>
          </div>
        </div>
      </article>

      <article class="project reveal">
        <div class="shot">
          <div class="shot__bar"><i></i><i></i><i></i><span class="shot__url">hydrogenbusinessforclimate.com</span></div>
          <div class="shot__img"><img src="<?= asset('/img/hydrogen_website.webp') ?>" alt="Site du Forum Hydrogen Business for Climate" width="1400" height="804" loading="lazy" decoding="async"></div>
        </div>
        <div>
          <span class="project__k">Projet client · Stage</span>
          <h3>Forum Hydrogen Business for Climate</h3>
          <span class="project__ctx">Réalisé pour AER BFC · Événement B2B international</span>
          <button type="button" class="fold-toggle" aria-expanded="false"><span>Voir le détail</span></button>
          <p class="fold">Refonte intégrale du site d'un forum international de la filière hydrogène : bascule bilingue FR/EN, blocs sur mesure (intervenants, exposants, presse) et pages optimisées pour charger vite malgré un contenu dense.</p>
          <p class="project__role fold"><b>Mon rôle</b>Seul développeur sur le projet, de l'intégration au déploiement, pendant mon stage chez AER BFC.</p>
          <div class="tags fold"><span class="tag">WordPress</span><span class="tag">ACF</span><span class="tag">CPT UI</span><span class="tag">TranslatePress</span><span class="tag">PHP</span><span class="tag">SEO</span></div>
          <div class="project__links">
            <a class="plink" href="https://www.hydrogenbusinessforclimate.com" target="_blank" rel="noopener">Voir le site en ligne
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M9 7h8v8"/></svg></a>
          </div>
        </div>
      </article>

      <article class="project reveal">
        <div class="shot">
          <div class="shot__bar"><i></i><i></i><i></i><span class="shot__url">generique.theo-birost.fr</span></div>
          <div class="shot__img"><img src="<?= asset('/img/generique.webp') ?>" alt="Générique — index de cinéma" width="1400" height="875" loading="lazy" decoding="async"></div>
        </div>
        <div>
          <span class="project__k">Application web · Full-stack</span>
          <h3>Générique</h3>
          <span class="project__ctx">Index de cinéma · Recherche &amp; fiches détaillées</span>
          <button type="button" class="fold-toggle" aria-expanded="false"><span>Voir le détail</span></button>
          <p class="fold">Une application pour explorer un index de films, d'interprètes et de réalisateurs : recherche instantanée, fiches détaillées et données à jour.</p>
          <p class="project__role fold"><b>Mon rôle</b>Conception et développement complet, du front à l'API.</p>
          <div class="tags fold"><span class="tag">Vue 3</span><span class="tag">Vite</span><span class="tag">JavaScript</span><span class="tag">API</span></div>
          <div class="project__links">
            <a class="plink" href="https://generique.theo-birost.fr" target="_blank" rel="noopener">Voir le projet
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M9 7h8v8"/></svg></a>
          </div>
        </div>
      </article>

      <article class="project reveal">
        <div class="shot">
          <div class="shot__bar"><i></i><i></i><i></i><span class="shot__url">clicker — jeu</span></div>
          <div class="shot__img"><img src="<?= asset('/img/clicker_img.webp') ?>" alt="Jeu du clicker" width="1400" height="741" loading="lazy" decoding="async"></div>
        </div>
        <div>
          <span class="project__k">Projet perso · Solo</span>
          <h3>Jeu du clicker</h3>
          <span class="project__ctx">Jeu de clic old-school · Système de progression</span>
          <button type="button" class="fold-toggle" aria-expanded="false"><span>Voir le détail</span></button>
          <p class="fold">Un petit jeu de clic old-school : on accumule des points, on débloque des améliorations et on grimpe au classement.</p>
          <p class="project__role fold"><b>Mon rôle</b>Conception, développement du front et du back, déploiement avec Docker.</p>
          <div class="tags fold"><span class="tag">HTML</span><span class="tag">Tailwind</span><span class="tag">PHP</span><span class="tag">Docker</span></div>
          <div class="project__links">
            <a class="plink" href="https://portfolio.theo-birost.fr/clicker/" target="_blank" rel="noopener">Voir le projet
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M9 7h8v8"/></svg></a>
          </div>
        </div>
      </article>

    </div>

    <div class="subhead reveal">Autres projets — perso</div>
    <div class="mini-grid reveal">
      <article class="mini">
        <span class="mini__k">Défi perso · Intégration</span>
        <h3>One Page Challenge</h3>
        <p>Un défi que je me lance : concevoir et coder une landing page complète en une heure, from scratch. Quatre pages à ce jour : e-commerce, voyage, tech et SaaS.</p>
        <div class="tags"><span class="tag">Vue 3</span><span class="tag">Vite</span><span class="tag">Tailwind</span><span class="tag">HTML</span></div>
        <a class="plink" href="https://onepage.birostweb.fr" target="_blank" rel="noopener">Voir le projet <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M9 7h8v8"/></svg></a>
      </article>
      <article class="mini">
        <span class="mini__k">Jeu web · Solo</span>
        <h3>Empire Culturel</h3>
        <p>Jeu incrémental de collection de monuments : farm, boosters, arbre technologique et classement. Parties sauvegardées en local.</p>
        <div class="tags"><span class="tag">Vue 3</span><span class="tag">Tailwind</span><span class="tag">JavaScript</span></div>
        <a class="plink" href="https://carte.theo-birost.fr" target="_blank" rel="noopener">Voir le projet <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M9 7h8v8"/></svg></a>
      </article>
      <article class="mini">
        <span class="mini__k">Projet perso · Solo</span>
        <h3>Sidequest</h3>
        <p>Une collection de mini-jeux à découvrir dans le navigateur : dactylographie, lancer de dés, morpion et Snake.</p>
        <div class="tags"><span class="tag">Mini-jeux</span><span class="tag">Jeu web</span></div>
        <a class="plink" href="https://jeu.birostweb.fr/" target="_blank" rel="noopener">Voir le projet <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M9 7h8v8"/></svg></a>
      </article>
      <article class="mini">
        <span class="mini__k">Projet perso · Solo</span>
        <h3>Portfolio template</h3>
        <p>Un template de portfolio en Tailwind et PHP, multilingue FR/EN, facile à reprendre et à adapter.</p>
        <div class="tags"><span class="tag">Tailwind</span><span class="tag">PHP</span><span class="tag">JavaScript</span></div>
        <a class="plink" href="https://portfolio.theo-birost.fr" target="_blank" rel="noopener">Voir le projet <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M9 7h8v8"/></svg></a>
      </article>
    </div>
  </div>
</section>

<!-- Expériences professionnelles : missions et dates issues des conventions de stage. -->
<section class="section section--paper" id="parcours">
  <div class="wrap">
    <div class="sec-head">
      <span class="eyebrow">Parcours</span>
      <h2 class="h2 reveal">Deux stages en entreprise</h2>
      <p class="lead reveal">Pendant mon BUT MMI, avant de lancer Birostweb, j'ai travaillé sur des projets web et de communication dans deux structures.</p>
    </div>
    <div class="mini-grid reveal">
      <article class="mini">
        <span class="mini__k">22 juin – 15 août 2026 · 8 semaines</span>
        <h3>SCI BIROST</h3>
        <p>Stage en développement web et communication digitale. Mission : création d'un site de réservation pour deux logements touristiques, gestion de leur communication digitale et participation à leur promotion publicitaire.</p>
      </article>
      <article class="mini">
        <span class="mini__k">20 avril – 19 juin 2026 · 9 semaines</span>
        <h3>AER BFC</h3>
        <p>Stage à l'Agence économique régionale de Bourgogne-Franche-Comté, à Dijon. Mission : contribuer à la refonte d'un site internet, avec un travail sur le Forum Hydrogen Business for Climate présenté dans mes réalisations.</p>
      </article>
    </div>
  </div>
</section>

<!-- ============ OFFRES ============ -->
<section class="section section--paper" id="offres" style="background:#DEDACD">
  <div class="wrap">
    <div class="sec-head">
      <span class="eyebrow">Offres &amp; tarifs</span>
      <h2 class="h2 reveal">Mes offres et leurs tarifs</h2>
      <p class="lead reveal">Les prix affichés vous donnent un premier repère. Le devis précise les pages, les fonctionnalités et le délai.</p>
    </div>

    <div class="tabs">
      <input type="radio" name="offtab" id="tab-crea" aria-label="Création de site" checked>
      <input type="radio" name="offtab" id="tab-heb" aria-label="Hébergement">
      <input type="radio" name="offtab" id="tab-seo" aria-label="Référencement">
      <input type="radio" name="offtab" id="tab-maint" aria-label="Maintenance">
      <input type="radio" name="billing" id="bill-m" aria-label="Facturation mensuelle" checked>
      <input type="radio" name="billing" id="bill-y" aria-label="Facturation annuelle">
      <div class="tabs__nav">
        <label for="tab-crea">Création de site</label>
        <label for="tab-heb">Hébergement</label>
        <label for="tab-seo">Référencement</label>
        <label for="tab-maint">Maintenance</label>
      </div>

      <div class="tabs__panel" id="panel-crea">
    <div class="offers">

<?= offers_render_tab($offersByTab['crea'], 'crea') ?>

    </div>

    <!-- Projet sur mesure / sur demande : renseigne « Projet sur mesure » dans le formulaire (remplace une offre choisie avant) -->
    <div class="custom reveal">
      <div>
        <span class="custom__k">Projet sur mesure</span>
        <h3>Un besoin qui ne rentre pas dans une case&nbsp;?</h3>
        <p>Vous avez une migration à faire, un outil à créer ou besoin d’un coup de main sur un projet web&nbsp;? Décrivez-moi ce que vous avez en tête. Je vous dirai ce qui est faisable et ce que je peux prendre en charge.</p>
      </div>
      <a href="#contact" class="btn btn-accent btn-lg" data-step="offre" data-form="<?= OFFERS_CUSTOM_QUOTE_VALUE ?>" data-label="<?= OFFERS_CUSTOM_QUOTE_LABEL ?>" data-oneoff="0">Demander un devis sur mesure
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
      </a>
    </div>
      </div><!-- /panel Création -->

      <!-- Onglet Hébergement -->
      <div class="tabs__panel" id="panel-heb">
      <div class="maint__head">
        <h3>Où héberger votre site&nbsp;?</h3>
        <p>Deux possibilités : vous gardez la main sur votre hébergement, ou je m'occupe de tout, serveur compris.</p>
      </div>
<?= offers_billing_toggle_html($offersByTab['heb']) ?>
      <div class="hosting">

<?= offers_render_tab($offersByTab['heb'], 'heb') ?>

      </div>
      <p class="maint__note"><span>Avec l'offre <b>Essentiel</b>, la maintenance est déjà incluse. Si vous gardez votre hébergeur, vous pouvez l'ajouter à part (onglet Maintenance).</span></p>
    </div>

      <!-- Onglet Référencement -->
      <div class="tabs__panel" id="panel-seo">
      <div class="maint__head">
        <h3>Référencement sur Google</h3>
        <p>Je pose les bases du référencement de votre site et je crée ou mets à jour votre fiche Google Business. Ce sont deux prestations ponctuelles, sans abonnement.</p>
      </div>
      <div class="plans">

<?= offers_render_tab($offersByTab['seo'], 'seo') ?>

        <article class="plan plan--later" id="seo-later" hidden>
          <div class="plan__name">Pas décidé pour le moment</div>
          <div class="plan__for">Pas de souci, on verra plus tard. Le référencement pourra toujours s'ajouter après la mise en ligne.</div>
          <a href="#contact" class="btn btn-ghost" id="seo-skip">Voir le résumé et me contacter</a>
        </article>

      </div>
      <p class="maint__note">Le suivi mensuel n'est pas inclus. Les résultats et les délais varient selon votre site et la concurrence.</p>
      </div>

      <!-- Onglet Maintenance -->
      <div class="tabs__panel" id="panel-maint">
      <div class="maint__head">
        <h3>Maintenance après la mise en ligne</h3>
        <p>Un site a besoin de mises à jour, de sauvegardes et d'un œil sur la sécurité. Vous pouvez me confier ce suivi chaque mois, ou prendre des heures quand vous avez des modifications à faire.</p>
      </div>
<?= offers_billing_toggle_html($offersByTab['maint']) ?>
      <p class="maint__included" id="maint-included" tabindex="-1" hidden>Vous avez choisi un hébergement qui comprend déjà le suivi mensuel : il n'est pas facturé en plus. Vous pouvez ajouter un pack d'heures pour des modifications.</p>
      <div class="plans">

<?= offers_render_tab($offersByTab['maint'], 'maint') ?>

      </div>
      <p class="maint__note">Sans engagement : le suivi mensuel s'arrête quand vous voulez, et les heures d'un pack restent valables 24 mois.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ APPROCHE ============ -->
<section class="section section--dark" id="approche">
  <div class="wrap">
    <div class="sec-head">
      <span class="eyebrow">Approche</span>
      <h2 class="h2 reveal">Comment se passe un projet</h2>
    </div>
    <div class="steps reveal">
      <div class="step"><span class="n">01</span><h3>On échange</h3><p>On parle de votre activité, de ce que vous attendez du site et de votre budget. Je vous envoie ensuite un devis qui précise le travail prévu.</p></div>
      <div class="step"><span class="n">02</span><h3>Maquettes et développement</h3><p>Je vous montre les maquettes. On les ajuste ensemble, puis je développe le site une fois qu’elles vous conviennent.</p></div>
      <div class="step"><span class="n">03</span><h3>Mise en ligne</h3><p>Je teste le site, je le mets en ligne et je vous montre comment il fonctionne. Vous pouvez ensuite me contacter si vous souhaitez le faire évoluer.</p></div>
    </div>
    <div class="stack reveal">
      <span class="tag">Vue 3</span><span class="tag">Vite</span><span class="tag">JavaScript</span><span class="tag">Tailwind</span><span class="tag">Node.js</span><span class="tag">MySQL</span><span class="tag">PHP</span><span class="tag">WordPress</span><span class="tag">Docker</span><span class="tag">Figma</span>
    </div>
  </div>
</section>

<!-- ============ FAQ ============ -->
<section class="section section--paper" id="faq" style="background:#DEDACD">
  <div class="wrap">
    <div class="sec-head">
      <h2 class="h2 reveal">Questions fréquentes</h2>
    </div>
    <div class="faq reveal">
      <div class="faq__item"><button class="faq__q">Combien de temps pour créer mon site ?<span class="ic"></span></button><div class="faq__a"><p>Comptez 2 à 4 semaines pour un site vitrine, selon le nombre de pages et le contenu. Pour une boutique ou une application, le délai est fixé dans le devis.</p></div></div>
      <div class="faq__item"><button class="faq__q">Comment se déroule un projet à distance ?<span class="ic"></span></button><div class="faq__a"><p>On échange en visio, par téléphone ou par e-mail. Vous travaillez directement avec moi, que vous soyez près de Troyes ou ailleurs. Pour un premier contact, vous pouvez aussi réserver un appel de 15 min.</p></div></div>
      <div class="faq__item"><button class="faq__q">Que comprend le prix de mon site ?<span class="ic"></span></button><div class="faq__a"><p>Le devis précise les pages, les fonctionnalités, les contenus à intégrer et la mise en ligne. Le nom de domaine, l’hébergement et la maintenance y sont indiqués comme inclus ou chiffrés séparément, selon l’offre choisie. Vous connaissez le périmètre avant de vous engager.</p></div></div>
      <div class="faq__item"><button class="faq__q">À qui appartient le site une fois livré ?<span class="ic"></span></button><div class="faq__a"><p>Après paiement, vous pouvez exploiter, faire évoluer et faire maintenir par le prestataire de votre choix le code original livré (licence d'utilisation non exclusive, détaillée dans les <a href="/cgv.html">CGV</a>). Vos contenus restent les vôtres, et le nom de domaine comme l'hébergement peuvent être ouverts à votre nom lorsque le devis le prévoit.</p></div></div>
      <div class="faq__item"><button class="faq__q">Et après la mise en ligne ?<span class="ic"></span></button><div class="faq__a"><p>Vous pouvez gérer le site vous-même, ou souscrire au suivi mensuel (<?= $maintFrom ?>) : mises à jour, sécurité, sauvegardes et petites corrections. Pour faire évoluer le site, il existe des packs d'heures. Je reste joignable dans tous les cas.</p></div></div>
    </div>
  </div>
</section>

<!-- ============ CONTACT / CTA ============ -->
<section class="section section--dark cta" id="contact">
  <div class="wrap">
    <div class="cta__grid">
      <div>
        <span class="eyebrow" style="margin-bottom:16px">Contact</span>
        <h2 class="h2">Parlons de votre projet</h2>
        <p class="lead">Dites-moi ce que vous souhaitez faire avec votre site. Si vous avez déjà un site ou une date en tête, indiquez-les dans votre message. Je vous réponds sous 48 h (jours ouvrés).</p>
        <a href="https://cal.com/birostweb" target="_blank" rel="noopener" class="btn btn-ghost" style="margin:4px 0 4px">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v3M16 2v3M3.5 9h17M5 5h14a1.5 1.5 0 011.5 1.5v13A1.5 1.5 0 0119 21H5a1.5 1.5 0 01-1.5-1.5v-13A1.5 1.5 0 015 5z"/></svg>
          Ou réservez un appel de 15 min
        </a>
        <div class="manifest">
          <div class="mrow"><span class="mk">Mail</span><span class="mv"><a href="mailto:contact@theo-birost.fr">contact@theo-birost.fr</a></span></div>
          <div class="mrow"><span class="mk">GitHub</span><span class="mv"><a href="https://github.com/tbirostweb" target="_blank" rel="noopener">github.com/tbirostweb</a></span></div>
          <div class="mrow"><span class="mk">LinkedIn</span><span class="mv"><a href="https://www.linkedin.com/company/birostweb/" target="_blank" rel="noopener">linkedin.com/company/birostweb</a></span></div>
          <div class="mrow"><span class="mk">Zone</span><span class="mv">Troyes &amp; Aube · France entière à distance</span></div>
        </div>
      </div>
      <form class="form" id="cform" method="post" action="send_mail.php">
        <div class="estimate" id="estimate" tabindex="-1" hidden>
          <div class="estimate__t">Votre sélection</div>
          <div class="estimate__row"><span>Projet</span><b id="est-offre">—</b></div>
          <div class="estimate__row"><span>Référencement</span><b id="est-seo">—</b></div>
          <div class="estimate__row"><span>Hébergement</span><b id="est-heb">—</b></div>
          <div class="estimate__row"><span>Maintenance</span><b id="est-maint">—</b></div>
          <div class="estimate__total">
            <div class="estimate__sum"><span>Paiement unique</span><b id="est-oneoff">—</b></div>
            <div class="estimate__sum"><span>Abonnement</span><b id="est-sub">—</b></div>
          </div>
          <div class="estimate__note">Estimation indicative : le prix exact dépend du périmètre et vous est confirmé dans le devis.</div>
        </div>
        <div class="field"><label for="cn">Nom</label><input id="cn" name="name" type="text" autocomplete="name" required maxlength="100"></div>
        <div class="field"><label for="ce">Email</label><input id="ce" name="email" type="email" autocomplete="email" required maxlength="254"></div>
        <!-- Champs remplis automatiquement par le configurateur (onglets Offres). Masqués pour garder le formulaire court. -->
        <div id="form-details" hidden>
        <div class="field"><label for="coffer">Offre qui vous intéresse</label>
          <select id="coffer" name="offre">
<?= offers_contact_options_html($siteContent) ?>          </select>
        </div>
        <div class="field"><label for="cseo">Référencement</label>
          <select id="cseo" name="referencement">
<?= offers_seo_options_html($siteContent) ?>          </select>
        </div>
        <div class="field"><label for="cmaint">Maintenance</label>
          <select id="cmaint" name="maintenance">
<?= offers_plan_options_html($siteContent, 'maint', true) ?>          </select>
        </div>
        <div class="field"><label for="cheb">Hébergement</label>
          <select id="cheb" name="hebergement">
<?= offers_plan_options_html($siteContent, 'heb') ?>          </select>
        </div>
        </div><!-- /form-details -->
        <!-- Pack d'heures : visible et actif seulement si « Pack d'heures » est choisi (sinon rien n'est envoyé). -->
        <div class="field" id="pack-detail" hidden>
          <label for="cpack">Pack d'heures</label>
          <select id="cpack" name="pack" disabled data-base="<?= (int) (offers_pack_info($siteContent)['base'] ?? 0) ?>">
<?= offers_pack_options_html($siteContent) ?>          </select>
          <div id="pack-custom" hidden style="margin-top:10px">
            <label for="chours">Nombre d'heures souhaité</label>
            <input id="chours" name="hours" type="number" min="1" max="500" inputmode="numeric" disabled placeholder="Ex. 7">
            <div id="chours-price" style="font-family:var(--fm);font-size:12.5px;color:var(--d-dim);margin-top:8px"></div>
          </div>
        </div>
        <div class="field"><label for="cm">Votre projet</label><textarea id="cm" name="message" required minlength="10" maxlength="5000" placeholder="Votre activité, le site souhaité, votre site actuel si vous en avez un, et votre délai idéal…"></textarea></div>
        <input type="hidden" name="ts" value="<?= htmlspecialchars((string) $contactFormTs, ENT_QUOTES) ?>">
        <input type="hidden" name="token" value="<?= htmlspecialchars($contactFormToken, ENT_QUOTES) ?>">
        <div style="position:absolute;left:-9999px;top:-9999px" aria-hidden="true">
          <label for="website">Laisser ce champ vide</label>
          <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
        </div>
        <altcha-widget challengeurl="/altcha.php" auto="onload"></altcha-widget>
        <div class="form__status" id="cstatus" role="status" aria-live="polite"></div>
        <p style="font-family:var(--fm);font-size:11.5px;color:var(--d-dim);line-height:1.5;margin-top:-4px">En envoyant ce formulaire, vous acceptez d'être recontacté au sujet de votre demande. Voir la <a href="/mentions-legales.html" style="color:var(--accent)">politique de confidentialité</a>.</p>
        <button type="submit" class="btn btn-accent btn-lg" style="justify-content:center">Envoyer ma demande
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </button>
      </form>
    </div>
  </div>
</section>
</main>

<!-- CTA sticky mobile (visible uniquement sur petit écran) -->
<div class="sticky-cta"><a href="#contact" class="btn btn-accent">Demander un devis gratuit</a></div>

<!-- ============ FOOTER ============ -->
<footer class="footer">
  <div class="wrap">
    <div class="footer__in">
      <span class="footer__b">Théo Birost — Développeur web full-stack</span>
      <nav class="footer__l">
        <a href="#realisations">Réalisations</a><a href="#offres">Offres</a><a href="#approche">Approche</a><a href="#faq">FAQ</a><a href="#contact">Contact</a><a href="/mentions-legales.html">Mentions légales</a><a href="/cgv.html">CGV</a><a href="#" data-consent-open hidden>Cookies</a><a href="#top">↑ Haut</a>
      </nav>
    </div>
    <div class="footer__meta"><span>© 2026 Théo Birost · Troyes &amp; Aube · France à distance</span><span>Micro-entreprise · Développement web sur-mesure</span></div>
  </div>
</footer>

<script>
// Menu mobile
(function(){var t=document.getElementById('toggle'),m=document.getElementById('menu');
 t.addEventListener('click',function(){var o=m.classList.toggle('open');t.setAttribute('aria-expanded',String(o));});
 m.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){m.classList.remove('open');t.setAttribute('aria-expanded','false');});});})();
// FAQ
document.querySelectorAll('.faq__q').forEach(function(q){
 q.setAttribute('type','button');q.setAttribute('aria-expanded','false');
 q.addEventListener('click',function(){
 var it=q.parentElement,a=q.nextElementSibling,open=it.classList.toggle('open');
 q.setAttribute('aria-expanded',String(open));
 a.style.maxHeight=open?a.scrollHeight+'px':0;});});
// Formulaire -> envoi via send_mail.php (back-end PHP + SMTP).
// Succès : formulaire ET sélection du configurateur remis à zéro. Échec : saisie et choix conservés.
(function(){var f=document.getElementById('cform');if(!f)return;
 var s=document.getElementById('cstatus'),b=f.querySelector('button[type=submit]');
 f.addEventListener('submit',function(e){e.preventDefault();b.disabled=true;
  fetch('send_mail.php',{method:'POST',body:new FormData(f)})
   .then(function(r){return r.text().then(function(t){return{ok:r.ok,t:t};});})
   .then(function(res){s.className='form__status '+(res.ok?'ok':'err');s.textContent=res.t;if(res.ok){f.reset();document.dispatchEvent(new CustomEvent('devis:reset'));}})
   .catch(function(){s.className='form__status err';s.textContent='Une erreur est survenue. Merci de réessayer.';})
   .finally(function(){b.disabled=false;});
 });})();
// Configurateur d'offre : une sélection par catégorie (projet, référencement, hébergement, maintenance).
// Le récapitulatif et les champs du formulaire sont recalculés à partir de cet état à chaque changement
// (choix d'une offre, période Mensuel/Annuel, pack). Les prix viennent des data-* des cartes (tarif en
// vigueur, promo comprise) ; les champs envoyés sont des identifiants, le serveur recalcule ses libellés.
(function(){
 var $=function(id){return document.getElementById(id);};
 var box=$('estimate'); if(!box) return;
 var billY=$('bill-y'),pack=$('cpack'),packBox=$('pack-detail'),packCustom=$('pack-custom'),hours=$('chours'),
     hoursPrice=$('chours-price'),later=$('seo-later'),incNote=$('maint-included'),state={};
 function eur(n){return n.toLocaleString('fr-FR')+' €';}
 function setSelect(id,val){var sel=$(id);if(!sel)return;val=val||'';var ok=false;
  for(var i=0;i<sel.options.length;i++){if(sel.options[i].value===val){ok=true;break;}}
  if(!ok&&val){sel.add(new Option(val,val));} sel.value=val;}
 // Abonnement (hébergement / suivi) selon la période affichée.
 function sub(d){if(!d)return null;
  if(billY&&billY.checked&&d.yr){return {label:d.labelYr||d.label,price:parseInt(d.yr,10),unit:'an',form:d.formYr};}
  var mo=parseInt(d.mo||'0',10);return {label:d.label,price:mo,unit:mo>0?'mois':'',form:d.form};}
 function included(){return !!(state.heb&&state.heb.included);}
 function isPack(){return !!(state.maint&&state.maint.kind==='heures');}
 function packRate(h){var r=parseInt(pack.getAttribute('data-base')||'0',10);
  for(var i=0;i<pack.options.length;i++){var ph=parseInt(pack.options[i].value,10);if(ph&&h>=ph)r=parseInt(pack.options[i].getAttribute('data-rate'),10);}
  return r;}
 function packChoice(){if(!pack.value)return null;
  if(pack.value==='autre'){var h=parseInt(hours.value,10);if(!h||h<1)return {label:"Nombre d'heures à préciser",price:null};
   var r=packRate(h);return {label:h+' h à '+r+' €/h',price:h*r,approx:true};}
  var o=pack.options[pack.selectedIndex];return {label:o.text.split(' — ')[0],price:parseInt(o.getAttribute('data-price'),10)};}
 function render(){
  box.hidden=!(state.offre||state.heb||state.seo||state.maint);
  if(later)later.hidden=!(state.offre||state.heb);
  if(incNote)incNote.hidden=!included();
  document.querySelectorAll('#panel-maint [data-maint="suivi"]').forEach(function(a){
   if(included()){a.setAttribute('aria-disabled','true');a.classList.add('is-disabled');}
   else{a.removeAttribute('aria-disabled');a.classList.remove('is-disabled');}});
  var once=0,from=false,approx=false,quote=false,mo=0,yr=0,o=state.offre;
  // Projet : le prix de départ d'une fourchette reste un « à partir de ».
  $('est-offre').textContent=!o?'—':(o.oneoff>0?o.label+' — à partir de '+eur(o.oneoff):o.label+' — sur devis');
  if(o){if(o.oneoff>0){once+=o.oneoff;from=true;}else{quote=true;}}
  $('est-seo').textContent=state.seo?state.seo.label+' — '+eur(state.seo.oneoff):'—';
  if(state.seo)once+=state.seo.oneoff;
  var h=sub(state.heb);
  $('est-heb').textContent=h?h.label+(h.price>0?' — '+eur(h.price)+'/'+h.unit:''):'—';
  if(h&&h.unit==='mois')mo+=h.price; if(h&&h.unit==='an')yr+=h.price;
  var m='—';
  if(state.maint&&state.maint.kind==='suivi'){var ms=sub(state.maint.d);m=ms.label+' — '+eur(ms.price)+'/'+ms.unit;
   if(ms.unit==='mois')mo+=ms.price;else yr+=ms.price;}
  else if(isPack()){var p=packChoice();
   m=p?p.label+(p.price!=null?' — '+(p.approx?'≈ ':'')+eur(p.price):''):"Pack d'heures — pack à choisir";
   if(p&&p.price!=null){once+=p.price;if(p.approx)approx=true;}
   if(included())m+=' · suivi mensuel inclus dans l’hébergement';}
  else if(included())m='Suivi mensuel inclus dans l’hébergement';
  $('est-maint').textContent=m;
  var parts=[];if(once>0)parts.push((from?'à partir de ':(approx?'environ ':''))+eur(once));if(quote)parts.push('projet sur devis');
  var t=parts.join(' + ');$('est-oneoff').textContent=t?t.charAt(0).toUpperCase()+t.slice(1):'—';
  var st=[];if(mo>0)st.push(eur(mo)+'/mois');if(yr>0)st.push(eur(yr)+'/an');
  $('est-sub').textContent=st.length?st.join(' + '):'—';
  // Champs du formulaire : uniquement ce qui est sélectionné.
  setSelect('coffer',o?o.form:'');
  setSelect('cseo',state.seo?state.seo.form:'');
  setSelect('cheb',h?h.form:'');
  setSelect('cmaint',!state.maint?'':(isPack()?state.maint.d.form:sub(state.maint.d).form));
  packBox.hidden=!isPack();pack.disabled=!isPack();
  if(!isPack()){pack.value='';hours.value='';}
  var custom=isPack()&&pack.value==='autre';packCustom.hidden=!custom;hours.disabled=!custom;
  if(!custom){hours.value='';hoursPrice.textContent='';}
  else{var pc=packChoice();hoursPrice.textContent=pc.price!=null?'≈ '+eur(pc.price)+' ('+packRate(parseInt(hours.value,10))+' €/h)':"Indiquez un nombre d'heures.";}
 }
 function focusEl(el){if(el)el.focus({preventScroll:true});}
 // Changement d'onglet : le bouton cliqué disparaît avec son panneau, le focus passe sur l'onglet affiché.
 function toTab(id){var r=$(id);if(!r)return;r.checked=true;var n=document.querySelector('.tabs__nav'),hd=document.querySelector('.nav');
  if(n)window.scrollTo({top:n.getBoundingClientRect().top+window.pageYOffset-((hd?hd.getBoundingClientRect().height:80)+24),behavior:'instant'});
  focusEl(r);}
 // Le formulaire peut être encore masqué par son animation d'apparition : on réessaie le focus pendant le défilement.
 function toContact(target){var c=$('contact');if(c)c.scrollIntoView({behavior:'smooth'});
  var el=target||(box.hidden?$('cn'):box),n=0;
  (function tryFocus(){focusEl(el);if(document.activeElement!==el&&n++<30)setTimeout(tryFocus,60);})();}
 document.querySelectorAll('[data-step]').forEach(function(btn){
  btn.addEventListener('click',function(e){
   e.preventDefault();var d=btn.dataset,next=d.next||'';
   if(d.step==='offre'){state.offre={label:d.label,oneoff:parseInt(d.oneoff||'0',10),form:d.form};}
   else if(d.step==='heb'){state.heb=d;if(d.included&&state.maint&&state.maint.kind==='suivi')state.maint=null;}
   else if(d.step==='seo'){state.seo={label:d.label,oneoff:parseInt(d.oneoff||'0',10),form:d.form};}
   else if(d.step==='maint'){
    if(d.maint==='suivi'){if(included()){render();focusEl(incNote);return;}state.maint={kind:'suivi',d:d};}
    else{state.maint={kind:'heures',d:d};}}
   render();
   if(d.step==='maint'&&d.maint==='heures'){toContact(pack);return;}
   if(d.step==='seo'&&included())next='';
   if(next)toTab(next);else toContact();
  });
 });
 var skip=$('seo-skip');
 if(skip)skip.addEventListener('click',function(e){e.preventDefault();state.seo=null;render();toContact();});
 document.querySelectorAll('input[name=billing]').forEach(function(r){r.addEventListener('change',render);});
 pack.addEventListener('change',render);
 hours.addEventListener('input',render);
 document.addEventListener('devis:reset',function(){state={};render();});
 // La bascule Mensuel / Annuel n'est affichée que dans Hébergement et Maintenance : ailleurs, ses radios sortent de l'ordre de tabulation.
 function syncBillFocus(){var on=($('tab-heb')||{}).checked||($('tab-maint')||{}).checked;
  document.querySelectorAll('input[name=billing]').forEach(function(r){r.tabIndex=on?0:-1;});}
 document.querySelectorAll('input[name=offtab]').forEach(function(r){r.addEventListener('change',syncBillFocus);});
 var _toTab=toTab;toTab=function(id){_toTab(id);syncBillFocus();};
 syncBillFocus();
 render();
})();
// Reveal
(function(){if(window.matchMedia('(prefers-reduced-motion: reduce)').matches)return;
 var io=new IntersectionObserver(function(es){es.forEach(function(en){if(en.isIntersecting){en.target.classList.add('in');io.unobserve(en.target);}});},{threshold:.12});
 document.querySelectorAll('.reveal').forEach(function(el){io.observe(el);});})();
</script>
</body>
</html>
