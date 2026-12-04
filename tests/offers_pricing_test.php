<?php
// Tarifs du devis : étiquettes de promo, libellés au tarif en vigueur (mensuel / annuel), identifiants
// envoyés par le formulaire, maintenance incluse et packs d'heures. Usage : php tests/offers_pricing_test.php
require __DIR__ . '/../site/inc/offers_render.php';

$fail = 0;
$check = function (string $label, bool $ok, string $got = '') use (&$fail) {
    echo ($ok ? 'PASS ' : 'FAIL ') . $label . ($ok || $got === '' ? '' : "  (obtenu : $got)") . "\n";
    $fail += $ok ? 0 : 1;
};

/** Contenu par défaut, avec les promos de la version publique (Black Friday) si $promo. */
function content(bool $promo, string $until = '2099-12-31'): array
{
    $c = cs_default_content();
    $p = [
        'crea-vitrine'  => ['price' => '799 € – 1 499 €', 'label' => 'Black Friday - 21 %'],
        'crea-boutique' => ['price' => '1 999 € – 3 799 €', 'label' => 'Black Friday -20 %'],
        'crea-refonte'  => ['price' => '649 € – 1 499 €', 'label' => 'Black Friday - 21 %'],
        'crea-landing'  => ['price' => '399 € – 649 €', 'label' => 'Black Friday -20 %'],
        'heb-essentiel' => ['price' => '39 €', 'label' => 'Black Friday -13 %', 'price_yr' => '350 €', 'label_yr' => 'Black Friday -22 %'],
        'seo-local'     => ['price' => '319 €', 'label' => 'Black Friday -20 %'],
        'maint-suivi'   => ['price' => '33 €', 'label' => 'Black Friday -15 %', 'price_yr' => '290 €', 'label_yr' => 'Black Friday -26 %'],
    ];
    foreach ($c['offers'] as &$o) {
        if ($promo && isset($p[$o['id']])) {
            $o['promo'] = ['active' => true, 'until' => $until] + $p[$o['id']];
        }
    }
    return $c;
}
function offer(array $c, string $id): array { return cs_find_offer($c, $id); }

// --- Étiquettes de promo : un pourcentage n'est gardé que s'il vaut pour chaque borne ---
$c = content(true);
$tag = fn(string $id) => (preg_match('~promo-tag">([^<]*)~', offers_price_html(offer($c, $id), ''), $m) ? $m[1] : '');
$check('Boutique : −20 % / −15,6 % → étiquette neutre', $tag('crea-boutique') === 'Black Friday', $tag('crea-boutique'));
$check('Refonte : −18,8 % / −21,1 % → étiquette neutre', $tag('crea-refonte') === 'Black Friday', $tag('crea-refonte'));
$check('Site vitrine : −20 % / −21,1 % → étiquette neutre', $tag('crea-vitrine') === 'Black Friday', $tag('crea-vitrine'));
$check('Landing : −20 % / −18,8 % → étiquette neutre', $tag('crea-landing') === 'Black Friday', $tag('crea-landing'));
$check('SEO 399 → 319 € : « -20 % » exact, conservé', $tag('seo-local') === 'Black Friday -20 %', $tag('seo-local'));
$check('Suivi 39 → 33 € : « -15 % » exact, conservé', $tag('maint-suivi') === 'Black Friday -15 %', $tag('maint-suivi'));
$yr = offers_annual_info(offer($c, 'maint-suivi'));
$check('Suivi annuel 390 → 290 € : « -26 % » conservé', $yr['tag'] === 'Black Friday -26 %', $yr['tag']);
$yr = offers_annual_info(offer($c, 'heb-essentiel'));
$check('Essentiel annuel 450 → 350 € : « -22 % » conservé', $yr['tag'] === 'Black Friday -22 %', $yr['tag']);

// --- Libellés résolus côté serveur : tarif en vigueur, identifiant conservé ---
$hebId = 'Essentiel · VPS-1 (45 €/mois)'; // identifiant historique (data-form stocké)
$r = offers_plan_resolve($c, 'heb', $hebId);
$check('Essentiel mensuel en promo : 39 €/mois (pas 45)', ($r['label'] ?? '') === 'Essentiel · VPS-1 — 39 €/mois', $r['label'] ?? 'null');
$r = offers_plan_resolve($c, 'heb', 'Essentiel · VPS-1 · formule annuelle');
$check('Essentiel annuel en promo : 350 €/an', ($r['label'] ?? '') === 'Essentiel · VPS-1 — 350 €/an (formule annuelle)', $r['label'] ?? 'null');
$r = offers_plan_resolve($c, 'maint', 'Suivi mensuel (39 €/mois)');
$check('Suivi mensuel en promo : 33 €/mois', ($r['label'] ?? '') === 'Suivi mensuel — 33 €/mois', $r['label'] ?? 'null');
$r = offers_plan_resolve($c, 'maint', 'Suivi mensuel · formule annuelle (290 €/an)');
$check('Ancien identifiant annuel (avec prix) accepté', ($r['period'] ?? '') === 'year');
$r = offers_plan_resolve($c, 'heb', 'heb-essentiel');
$check('Id envoyé par le formulaire (heb-essentiel) : 39 €/mois', ($r['label'] ?? '') === 'Essentiel · VPS-1 — 39 €/mois', $r['label'] ?? 'null');
$r = offers_plan_resolve($c, 'maint', 'maint-suivi:annuel');
$check('Id annuel (maint-suivi:annuel) : 290 €/an', ($r['label'] ?? '') === 'Suivi mensuel — 290 €/an (formule annuelle)', $r['label'] ?? 'null');
$attrs = offers_cta_attrs(offer($c, 'heb-essentiel'));
$check('Bouton Essentiel : valeurs de formulaire sans prix', str_contains($attrs, 'data-form="heb-essentiel"') && str_contains($attrs, 'data-form-yr="heb-essentiel:annuel"'), $attrs);
$check('Pack d\'heures : id et ancienne valeur acceptés', offers_pack_info($c)['forms'] === ['maint-heures', "Pack d'heures"]);
$check('Valeur inconnue refusée', offers_plan_resolve($c, 'maint', 'Suivi mensuel (1 €/mois)') === null);
$check('Identifiants proposés au formulaire = identifiants acceptés',
    array_filter(offers_plan_choices($c, 'heb'), fn($v) => offers_plan_resolve($c, 'heb', $v) === null) === []
    && array_filter(offers_plan_choices($c, 'maint'), fn($v) => offers_plan_resolve($c, 'maint', $v) === null) === []);

// --- Fin de promo : le tarif standard reprend sa place ---
$e = content(true, '2000-01-01');
$r = offers_plan_resolve($e, 'heb', $hebId);
$check('Promo expirée : Essentiel 45 €/mois', ($r['label'] ?? '') === 'Essentiel · VPS-1 — 45 €/mois', $r['label'] ?? 'null');
$r = offers_plan_resolve($e, 'maint', 'Suivi mensuel · formule annuelle');
$check('Promo expirée : suivi annuel 390 €/an', ($r['label'] ?? '') === 'Suivi mensuel — 390 €/an (formule annuelle)', $r['label'] ?? 'null');
$check('Promo expirée : prix de départ du site vitrine 999 €', offers_start_price(offer($e, 'crea-vitrine')) === 999);
$attrs = offers_cta_attrs(offer($e, 'maint-suivi'));
$check('Promo expirée : bouton du suivi data-mo=39', str_contains($attrs, 'data-mo="39"'), $attrs);
$attrs = offers_cta_attrs(offer($c, 'maint-suivi'));
$check('Promo active : bouton du suivi data-mo=33 et libellé sans ancien prix',
    str_contains($attrs, 'data-mo="33"') && str_contains($attrs, 'data-label="Suivi mensuel"'), $attrs);

// --- Maintenance incluse dans Essentiel ---
$check('Essentiel inclut la maintenance', offers_plan_includes_maint($c, $hebId));
$check('Hébergement propre : maintenance non incluse', !offers_plan_includes_maint($c, 'Sur mon propre serveur / hébergeur'));

// --- Packs d'heures (une seule source : les packs de l'offre) ---
$info = offers_pack_info($c);
$check('Packs lus depuis le ContentStore (5 h = 175 €, 10 h = 320 €)',
    $info['packs'][0]['hours'] === 5 && $info['packs'][0]['price'] === 175 && $info['packs'][1]['price'] === 320);
$check('Tarif libre : 39 €/h sous 5 h, 35 €/h de 5 à 9 h, 32 €/h dès 10 h',
    offers_pack_rate($info, 3) === 39 && offers_pack_rate($info, 7) === 35 && offers_pack_rate($info, 12) === 32);
$check('Select du pack : aucun pack présélectionné', str_starts_with(trim(offers_pack_options_html($c)), '<option value="">'));

// --- Étiquettes de carte ---
$check('« Refonte » au-dessus de « Refonte de site » : retirée', offers_card_tag('Refonte', 'Refonte de site') === '');
$check('« Application · Full-stack » → « Full-stack »', offers_card_tag('Application · Full-stack', 'Application web') === 'Full-stack');

exit($fail ? 1 : 0);
