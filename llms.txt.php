<?php
/** Served at /llms.txt (see .htaccess): a plain-text site guide for AI answer engines. */
declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: text/plain; charset=UTF-8');

echo '# ' . setting('site_name') . "\n\n";
echo '> ' . setting('site_name') . ' is an IT and software company founded in ' . setting('founding_year')
    . ' and headquartered in Tiruchirapalli, India. It builds ERP and CRM systems, AI and WhatsApp chatbots, websites, mobile apps'
    . ' and cloud infrastructure for businesses in ' . implode(', ', array_column(get_countries(), 'name')) . ".\n\n";
echo '- Contact: ' . setting('email') . ', ' . setting('phone_display') . "\n";
echo '- Response time: within ' . setting('response_time_hours') . " hours on business days\n";
echo '- Global home: ' . url() . "\n";
echo '- Our works, with demo videos: ' . url('our-works/') . "\n";

foreach (get_countries() as $c) {
    echo "\n## {$c['name']}\n\n";
    echo "- [Corediva in {$c['name']}](" . country_url($c['code']) . ")\n";
    if (isset(EXTERNAL_COUNTRY_SITES[$c['code']])) {
        continue;
    }
    foreach (get_services() as $s) {
        if (is_file(path_to_file($c['code'], 'services/' . $s['slug'] . '-' . $c['slug_suffix']))) {
            echo "- [{$s['title']}](" . service_url($s['slug'], $c) . "): {$s['short_description']}\n";
        }
    }
    if (is_file(path_to_file($c['code'], 'blog/post'))) {
        foreach (get_posts((int) $c['id'], 100) as $post) {
            echo "- [{$post['title']}](" . blog_url($post['slug'], $c) . "): {$post['excerpt']}\n";
        }
    }
}
