<?php
/**
 * Points the social links at the accounts linked from corediva365.com.
 * Safe to run again. Usage: php tools/update-social-links.php
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

require __DIR__ . '/../includes/db.php';

// platform => [settings key, link]
$links = [
    'LinkedIn'  => ['linkedin_url',  'https://www.linkedin.com/company/corediva-inc/'],
    'X'         => ['twitter_url',   'https://x.com/corediva_tech'],
    'Facebook'  => ['facebook_url',  'https://www.facebook.com/people/Corediva-Tech-Solutions/61579835425068/'],
    'Instagram' => ['instagram_url', 'https://www.instagram.com/corediva_techsolutions'],
];

foreach ($links as $platform => [$key, $url]) {
    $count = db_exec('UPDATE social_links SET url = ? WHERE platform = ?', [$url, $platform]);
    db_exec('UPDATE site_settings SET setting_value = ? WHERE setting_key = ?', [$url, $key]);
    echo "$platform: $count updated\n";
}
