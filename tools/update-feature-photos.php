<?php
/**
 * Points each service's "image_feature" section at its 4K photo, in every
 * country. Rows whose image was changed in the admin are left alone, so it is
 * safe to run again. Usage: php tools/update-feature-photos.php
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

require __DIR__ . '/../includes/db.php';

$alts = [
    'web-development'        => 'Laptop with source code on a desk by a window',
    'erp-crm'                => 'Mapping a business process on a whiteboard',
    'ai-solutions'           => 'Customer records open on a laptop',
    'microsoft-365'          => 'Typing on a laptop at a white desk',
    'sap'                    => 'Team working through a plan at a whiteboard',
    'salesforce'             => 'Two people shaking hands over a deal',
    'zoho'                   => 'Laptop and phone showing the same business data',
    'digital-marketing'      => 'Search performance report with clicks and impressions',
    'graphic-design'         => 'Design files open across two monitors',
    'video-editing'          => 'Colour grading wheels and a video timeline',
    'corporate-events'       => 'Conference audience seated in a dark hall',
    'managed-it-services'    => 'Network cables in a labelled patch panel',
    'cybersecurity'          => 'Close-up of source code under review',
    'mobile-app-development' => 'Sketching mobile app screens on paper',
    'cloud-solutions'        => 'Rows of server cabinets in a bright data centre',
    'automation'             => 'Robotic arms working along a production line',
];

foreach ($alts as $slug => $alt) {
    $count = db_exec(
        "UPDATE service_page_sections s JOIN services v ON v.id = s.service_id
            SET s.media_url = ?, s.media_alt = ?
          WHERE v.slug = ? AND s.section_type = 'image_feature'
            AND s.media_url REGEXP '^/assets/imgs/(about-service|service)-'",
        ["/assets/imgs/features/$slug-3840.webp", $alt, $slug]
    );
    echo $slug, ': ', $count, PHP_EOL;
}
