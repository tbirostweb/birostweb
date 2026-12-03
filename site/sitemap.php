<?php
// Sitemap généré depuis le registre des pages (inc/site.php) : toutes les pages indexables, lastmod = date du contenu.
require __DIR__ . '/inc/site.php';
header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n", '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach (site_pages() as $path => $p) {
    echo '  <url><loc>', h(site_url($path)), '</loc><lastmod>', h($p['updated']), '</lastmod></url>', "\n";
}
echo '</urlset>', "\n";
