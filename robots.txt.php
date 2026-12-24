<?php
/** Served at /robots.txt (see .htaccess), so the sitemap host follows app.base_url. */
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: text/plain; charset=UTF-8');
?>
User-agent: *
Allow: /

Disallow: /admin/
Disallow: /includes/
Disallow: /database/
Disallow: /tools/
Disallow: /vendor/

Sitemap: <?= url('sitemap.xml') . "\n" ?>
