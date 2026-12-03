<?php
// Pages dédiées : rendu de chaque page du registre (inc/site.php) et contrôles SEO de base.
// Lancer : php tests/pages_test.php   (aucun serveur requis ; stockage de contenu temporaire)
$tmp = sys_get_temp_dir() . '/bwpages' . bin2hex(random_bytes(3));
mkdir($tmp, 0700, true);
putenv("DATA_DIR=$tmp");
putenv('CONTENT_BACKEND=local');
require __DIR__ . '/../site/inc/site.php';

$fail = 0;
$check = function (string $label, bool $ok) use (&$fail) { echo ($ok ? 'PASS ' : 'FAIL ') . $label . "\n"; $fail += $ok ? 0 : 1; };
$root = realpath(__DIR__ . '/../site');

$titles = $descs = [];
foreach (site_pages() as $path => $p) {
    $titles[] = $p['title'];
    $descs[] = $p['description'];
    $check("$path : titre ≤ 65 car. (" . mb_strlen($p['title']) . ')', mb_strlen($p['title']) <= 65);
    $dl = mb_strlen($p['description']);
    $check("$path : description 110–165 car. ($dl)", $dl >= 110 && $dl <= 165);
    $check("$path : date updated valide", (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $p['updated']));
    if ($path === '/') {
        continue;
    }
    $file = "$root/pages" . $path . '.php';
    if (!is_file($file)) {
        $check("$path : fichier pages$path.php présent", false);
        continue;
    }
    $cmd = 'cd ' . escapeshellarg($root) . ' && DATA_DIR=' . escapeshellarg($tmp)
        . ' php -d display_errors=1 -d error_reporting=-1 ' . escapeshellarg($file) . ' 2>&1';
    $html = (string) shell_exec($cmd);
    $check("$path : rendu sans warning/erreur", !preg_match('/(Warning|Notice|Fatal error|Deprecated|Uncaught)/', $html));
    $check("$path : un seul h1", preg_match_all('#<h1[\s>]#', $html) === 1);
    $check("$path : <title> du registre", str_contains($html, '<title>' . h($p['title']) . '</title>'));
    $check("$path : canonical", str_contains($html, '<link rel="canonical" href="' . SITE_URL . $path . '">'));
    $check("$path : meta description", str_contains($html, '<meta name="description" content="' . h($p['description']) . '">'));
    $check("$path : aucun script inline exécutable (CSP)",
        !preg_match('#<script(?![^>]*\bsrc=)(?![^>]*type="application/ld\+json")[^>]*>#', $html));
    preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $ld);
    $types = [];
    foreach ($ld[1] as $j) {
        $d = json_decode($j, true);
        $check("$path : JSON-LD valide", is_array($d));
        foreach ($d['@graph'] ?? [] as $n) {
            $types[] = $n['@type'];
        }
    }
    $check("$path : JSON-LD ProfessionalService + WebSite + BreadcrumbList",
        !array_diff(['ProfessionalService', 'WebSite', 'BreadcrumbList'], $types));
    if ($p['type'] === 'service') {
        $check("$path : JSON-LD Service", in_array('Service', $types, true));
    }
    $check("$path : fil d'Ariane visible", str_contains($html, 'class="crumbs"'));
    preg_match_all('#<img\b[^>]*>#', $html, $imgs);
    foreach ($imgs[0] as $img) {
        $check("$path : img avec alt, width, height", preg_match('/\balt="[^"]+"/', $img) && str_contains($img, 'width=') && str_contains($img, 'height='));
    }
    $main = preg_replace('#<(script|style)\b.*?</\1>#s', '', explode('</main>', explode('<main', $html, 2)[1] ?? '', 2)[0]);
    $words = count(preg_split('/\s+/u', trim(html_entity_decode(strip_tags('<x' . $main))), -1, PREG_SPLIT_NO_EMPTY));
    $min = $p['type'] === 'hub' ? 350 : 400;
    $check("$path : au moins $min mots ($words)", $words >= $min);
    $check("$path : prix jamais écrits en dur hors admin", !preg_match('/\b\d[\d  ]*\s?€/u', strip_tags(preg_replace('#<div class="pricebox".*?</div>#s', '', $main))));
}
$check('titres tous uniques', count(array_unique($titles)) === count($titles));
$check('descriptions toutes uniques', count(array_unique($descs)) === count($descs));

$sitemap = (string) shell_exec('cd ' . escapeshellarg($root) . ' && DATA_DIR=' . escapeshellarg($tmp) . ' php sitemap.php');
$xml = @simplexml_load_string($sitemap);
$check('sitemap : XML valide', $xml !== false);
$check('sitemap : une URL par page du registre', $xml !== false && count($xml->url) === count(site_pages()));
$check('sitemap : aucune page noindex', !str_contains($sitemap, 'mentions-legales') && !str_contains($sitemap, 'cgv'));
$robots = (string) file_get_contents("$root/robots.txt");
$check('robots.txt : déclare le sitemap', str_contains($robots, 'Sitemap: https://birostweb.fr/sitemap.xml'));
$check('robots.txt : OAI-SearchBot autorisé, GPTBot bloqué',
    (bool) preg_match('/User-agent: OAI-SearchBot\nAllow: \//', $robots) && (bool) preg_match('/User-agent: GPTBot\nDisallow: \/\n/', $robots));

exec('rm -rf ' . escapeshellarg($tmp));
exit($fail ? 1 : 0);
