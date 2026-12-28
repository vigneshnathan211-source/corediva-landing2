<?php
/**
 * Rewrites the three hero banners shown in every country. A banner whose
 * heading was changed in the admin is left alone, so it is safe to run again.
 * Usage: php tools/update-hero-copy.php
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

require __DIR__ . '/../includes/db.php';

$wa = 'https://wa.me/918903855325';

// old heading => badge, heading, highlight (exact part of heading), subheading, button 1, link 1, button 2, link 2
$banners = [
    'Next-Generation IT, AI & Cloud Architecture for Global Leaders.' => [
        'ERP, AI, Cloud & Web Development',
        'Custom Software Development Company for Growing Businesses.', 'Custom Software Development',
        'ERP and CRM systems, AI chatbots, websites, mobile apps and cloud hosting from one engineering team. We scope it in writing, build it around your local tax rules and support it after launch.',
        'Book a Free Consultation', $wa, 'See All Services', '#services',
    ],
    'Let AI Qualify Your Leads While You Focus on Closing Deals.' => [
        'AI Chatbot & WhatsApp Automation Services',
        'AI Chatbots That Answer and Qualify Every Enquiry.', 'AI Chatbots',
        'WhatsApp and website chatbots that reply straight away, ask the right questions and save each lead to your CRM, so your sales team starts with people who are ready to talk.',
        'Plan Your Chatbot', $wa, 'See AI Services', '#services',
    ],
    'One Secure System of Record for Your Entire Business.' => [
        'ERP, CRM & Cloud Solutions',
        'Custom ERP and CRM Software to Run Your Whole Business.', 'Custom ERP and CRM Software',
        'Finance, stock, HR, payroll and sales on one shared record, hosted on AWS or Azure with security hardening included. We also implement SAP, Salesforce, Zoho and Microsoft 365.',
        'Plan Your ERP System', $wa, 'Explore ERP & Cloud', '#services',
    ],
];

foreach ($banners as $old => $new) {
    $count = db_exec(
        'UPDATE hero_slides SET badge = ?, heading = ?, heading_highlight = ?, subheading = ?,
                cta1_text = ?, cta1_url = ?, cta2_text = ?, cta2_url = ?
          WHERE country_id IS NULL AND heading = ?',
        [...$new, $old]
    );
    echo "$count updated: {$new[1]}\n";
}
