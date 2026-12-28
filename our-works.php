<?php
/**
 * Our Works: the software and websites we have built, each with a demo clip.
 * URL: /our-works/
 *
 * One page for every market, not one per country: the work is the same
 * everywhere, so country copies would only compete with each other.
 * Clips live in assets/video/works/{key}.mp4 with a {key}.webp poster.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$isGlobal = true;
$country  = get_country((string) cfg('app.default_country', 'in'));
if (!$country) {
    http_response_code(404);
    exit('Country not configured.');
}

$lead_result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'lead') {
    $lead_result = save_lead($_POST);
}

// Software clips use sample data. No client name appears unless the work is
// already public under that name.
$works = [
    'Software' => [
        'business-hub' => [
            'title' => 'Business Hub',
            'type'  => 'ERP and CRM for small businesses',
            'text'  => 'Leads, quotes, invoices, expenses and staff records in one place. An AI assistant drafts replies and quotes, and a person approves each one before it goes out.',
            'points' => ['Leads from WhatsApp and email', 'Quotes that turn into invoices', 'Payslips and offer letters'],
            'link'  => ['See our ERP and CRM service', service_url('erp-crm', $country)],
        ],
        'billbook' => [
            'title' => 'Billbook',
            'type'  => 'GST billing for shops and distributors',
            'text'  => 'Counter billing, purchase bills, stock and party ledgers. GST reports come from the same bills, so nothing is typed twice.',
            'points' => ['Barcode counter billing', 'Stock across godowns', 'GSTR-1 and GSTR-3B summaries'],
            'trial' => 'billbook',
        ],
        'site-attendance' => [
            'title' => 'Site Attendance',
            'type'  => 'Attendance and salary for site teams',
            'text'  => 'Workers punch in from a phone. The system checks that they are at the site and that the face matches, then works out timesheets, overtime and salary.',
            'points' => ['GPS and face check', 'Salary from approved timesheets', 'Labour cost by site'],
            'trial' => 'site-attendance',
        ],
        'invoice' => [
            'title' => 'Invoice',
            'type'  => 'Invoicing with Peppol delivery',
            'text'  => 'Quotes, invoices, receipts and purchase bills for service companies, with e-invoices sent over the Peppol network where the client uses it.',
            'points' => ['Quote to receipt in one flow', 'Peppol e-invoice delivery', 'Client page for every invoice'],
            'link'  => ['See Invoice', product_url('invoice', $country)],
        ],
    ],
    'Websites' => [
        'sunex' => [
            'title' => 'SunEx Tech Asia',
            'type'  => 'Product website, hazardous-area equipment',
            'text'  => 'A product site for explosion-proof engines and generators. Buyers can compare ranges, check certificates and ask for a quote from any product page.',
            'points' => ['Product range with downloads', 'Quote request form', 'Admin panel for all content'],
            'link'  => ['Visit sunexeu.com', 'https://sunexeu.com/'],
        ],
        'toolfab' => [
            'title' => 'Toolfab Towers',
            'type'  => 'Corporate website, wind tower manufacturing',
            'text'  => 'A film-led site for a wind tower manufacturer in Tiruchirapalli, with pages for each plant, product and project.',
            'points' => ['Full-screen plant film', 'Interactive footprint map', 'Projects and certifications'],
            'link'  => ['See how the platform works', product_url('toolfab', $country)],
        ],
    ],
];

$seo = [
    'title'       => 'Our Works: Software and Websites We Built | Corediva',
    'description' => 'Watch short demos of ERP, billing, attendance and invoicing software and company websites built by Corediva. Two of them are free to try for 15 days.',
    'canonical'   => 'our-works/',
];

include __DIR__ . '/includes/header.php';
?>

    <section class="hero-service-wrap hero-section-wrap">
        <div class="hero-section-content-wrap">
            <div class="custom-container">
                <div class="cd-hero-video-content cd-hero-photo-banner">
                    <div class="cd-hero-video-bg" aria-hidden="true">
                        <img <?= image_attrs('imgs/global/code-screens-3840.webp', '(max-width: 991px) 178vh, 1600px') ?> alt="" fetchpriority="high">
                        <div class="cd-hero-video-overlay"></div>
                    </div>
                    <div class="hero-section-content text-center">
                        <div class="section-subtitle">Our Works</div>
                        <h1 class="section-title">Software and websites we have built</h1>
                        <p>Watch a short demo of each one. The software demos use sample data, and
                           two of the products are free to try for 15 days.</p>
                        <div class="cd-hero-service-cta">
                            <a href="#rfq-form" class="theme-btn">Request a Quote <i class="iconoir-arrow-up-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php foreach ($works as $group => $items): ?>
    <section class="cd-works" id="<?= esc(strtolower($group)) ?>">
        <div class="custom-container">
            <h2 class="section-title"><?= esc($group) ?></h2>
            <div class="cd-works-grid">
<?php foreach ($items as $key => $w): ?>
                <article class="cd-work" id="<?= esc($key) ?>">
                    <?php render_demo_video($key, $w['title'] . ' demo'); ?>
                    <div class="cd-work-body">
                        <h3><?= esc($w['title']) ?></h3>
                        <p class="cd-work-type"><?= esc($w['type']) ?></p>
                        <p><?= esc($w['text']) ?></p>
                        <ul>
<?php foreach ($w['points'] as $point): ?>
                            <li><?= esc($point) ?></li>
<?php endforeach; ?>
                        </ul>
<?php if (isset($w['trial'])): ?>
                        <a class="theme-btn" href="<?= esc(product_url($w['trial'], $country)) ?>#rfq-form">Try free for <?= TRIAL_DAYS[$w['trial']] ?> days</a>
<?php else: ?>
                        <a class="cd-work-link" href="<?= esc($w['link'][1]) ?>"<?= str_starts_with($w['link'][1], url()) ? '' : ' target="_blank" rel="noopener"' ?>><?= esc($w['link'][0]) ?></a>
<?php endif; ?>
                    </div>
                </article>
<?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endforeach; ?>

    <section class="about-area cd-rfq-area">
        <div class="custom-container">
            <div class="cd-rfq-row">
                <div class="cd-rfq-col cd-rfq-form-col">
<?php $lead_variant = 'rfq'; $lead_service = null; $lead_options = null; include __DIR__ . '/includes/lead-form.php'; ?>
                </div>
                <div class="cd-rfq-col cd-rfq-media">
                    <img <?= image_attrs('imgs/global/developer-desk-3840.webp', '(max-width: 991px) 100vw, 1500px') ?> alt="Code open on two monitors at a developer desk" loading="lazy">
                </div>
            </div>
        </div>
    </section>

<?php
render_schema_breadcrumbs(['Home' => '', 'Our Works' => 'our-works/']);
include __DIR__ . '/includes/footer.php';
