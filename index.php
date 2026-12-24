<?php
/**
 * Global home page. URL: /
 *
 * Previously a 302 to /sg/. Now a real page: it is the hreflang x-default
 * for the seven country homes, and routes visitors to their own market.
 * Still deliberately no geo-IP redirect -- Googlebot crawls mostly from US
 * IPs, so one would hide six of the seven markets from it.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$isGlobal = true;
// Nav, mega menu and footer links need some market to resolve against.
$country = get_country((string) cfg('app.default_country', 'sg'));
if (!$country) {
    http_response_code(404);
    exit('Country not configured.');
}

$lead_result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'lead') {
    $lead_result = save_lead($_POST);
}

$stats      = get_stats();
$markets    = array_values(array_filter(get_countries(), static fn (array $c): bool => is_file(path_to_file($c['code'], ''))));
$byCategory = get_services_by_category();
$catalogue  = get_products((int) $country['id']);
$faqs       = get_faqs('global') ?: get_faqs('home');
$flagIso    = static fn (string $code): string => $code === 'uk' ? 'gb' : $code;

$marketNotes = [
    'sg' => ['Served remotely', 'GST invoicing and PDPA-aware data handling, with WhatsApp wired into your CRM.'],
    'ae' => ['Company representative', 'VAT invoicing structured for the FTA, quoted in dirhams, on Gulf Standard Time.'],
    'us' => ['Served remotely', 'Sales tax itemised by state, with hours that overlap Eastern through Pacific.'],
    'uk' => ['Company representative', 'Records structured for Making Tax Digital, and UK GDPR planned in from scoping.'],
    'au' => ['Served remotely', 'ABN and BAS-ready records, with support from AEST through AWST.'],
    'in' => ['Headquarters', 'GST invoices with HSN and SAC codes, and engineers you can meet in Trichy.'],
    'my' => ['Served remotely', 'SST and LHDN e-Invoicing records, with support on Malaysian time.'],
];

$practice = [
    'Web & App Dev'   => ['Websites and apps that carry real work', 'Corporate sites, online stores, customer portals and mobile apps, connected to the systems behind them.', 'imgs/services/web-dev/web-dev-1600.webp', 'Code open on a laptop at a white desk'],
    'ERP & CRM'       => ['One record for the whole business', 'Finance, stock, HR and sales on the same data, whether that is a custom build, SAP, Salesforce or Zoho.', 'imgs/services/erp-crm/erp-crm-1600.webp', 'Performance dashboard on a laptop screen'],
    'AI & Automation' => ['Every enquiry answered, every handoff automatic', 'WhatsApp and web chatbots that qualify leads, and workflows that end the copying between tools.', 'imgs/global/svc-ai.webp', 'Corediva engineer at a workstation'],
    'IT & Cloud'      => ['Infrastructure someone is watching', 'Microsoft 365, AWS and Azure hosting, security hardening and day-to-day IT support.', 'imgs/global/svc-cloud.webp', 'Corediva engineer with a laptop beside server racks'],
    'Marketing'       => ['Demand to match the systems', 'Search, design, video and corporate events from the team that built the site they lead to.', 'imgs/services/digital-marketing/digital-marketing-1600.webp', 'Website analytics report open on a laptop'],
];

$pageTitle = 'ERP, AI, Cloud & Web Development Company | Corediva Global';
$seo = [
    'title'            => $pageTitle,
    'description'      => 'Corediva builds ERP, CRM, AI chatbot, cloud and web systems for businesses in Singapore, the UAE, USA, UK, Australia, India and Malaysia. Choose your country.',
    'canonical'        => '',
    'hreflang_pattern' => '',
];

include __DIR__ . '/includes/header.php';
?>

    <!-- Hero: answer first, then the one decision this page exists for. -->
    <section class="cd-global-hero">
        <div class="cd-container">
            <h1 class="cd-global-title">ERP, AI and cloud systems for businesses in <span>seven countries</span></h1>
            <p class="cd-hero-sub">One engineering team in India designs, builds and supports them. Each country gets its own tax rules, currency and working hours.</p>
            <nav class="cd-market-picker" aria-label="Choose your country">
                <ul>
<?php foreach ($markets as $m): ?>
                    <li>
                        <a href="<?= esc(country_url($m['code'])) ?>" hreflang="<?= esc($m['hreflang']) ?>">
                            <span class="fi fi-<?= esc($flagIso($m['code'])) ?>" aria-hidden="true"></span>
                            <?= esc($m['name']) ?>
                        </a>
                    </li>
<?php endforeach; ?>
                </ul>
            </nav>
        </div>
    </section>

<?php
$window = [
    'heading' => 'The systems behind the business.',
    'text'    => 'Quotes, stock, invoices and customers in one place, so your team stops re-typing the same job into five tools.',
    'image'   => 'imgs/global/port-dusk-1600.webp',
    'video'   => 'video/global-port.mp4',
    'alt'     => 'Corediva engineer and a client walking through a container port',
];
include __DIR__ . '/includes/scroll-window.php';

include __DIR__ . '/includes/partner-band.php';
?>

    <!-- Direct answer + facts table -->
    <section class="cd-brief" id="about">
        <div class="custom-container">
            <div class="cd-brief-grid">
                <div class="cd-brief-answer">
                    <h2 class="section-title">What is Corediva Tech Solutions?</h2>
                    <p>Corediva Tech Solutions is an IT and software company headquartered in Tiruchirapalli, India, and founded in <?= esc(setting('founding_year')) ?>. It builds custom ERP and CRM systems, WhatsApp and AI chatbots, websites, mobile apps and cloud infrastructure, and supports them after launch.</p>
                    <p>It works with businesses in Singapore, the United Arab Emirates, the United States, the United Kingdom, Australia, India and Malaysia, with company representatives in Coimbatore, the UK and the UAE.</p>
                    <a href="#markets" class="theme-btn">Find your country</a>
                </div>
                <table class="cd-brief-table">
                    <caption>Company facts</caption>
                    <tbody>
                        <tr><th scope="row">Founded</th><td><?= esc(setting('founding_year')) ?></td></tr>
                        <tr><th scope="row">Headquarters</th><td>Tiruchirapalli, Tamil Nadu, India</td></tr>
                        <tr><th scope="row">Services</th><td><?= count(get_services()) ?>, across web, ERP, AI, cloud and marketing</td></tr>
                        <tr><th scope="row">Ready-made products</th><td><?= count($catalogue) ?>, including invoicing, HR, scheduling and school management</td></tr>
                        <tr><th scope="row">Registrations</th><td><?= esc(setting('credentials')) ?></td></tr>
                        <tr><th scope="row">Response time</th><td>Within <?= esc(setting('response_time_hours')) ?> hours on business days</td></tr>
                        <tr><th scope="row">Contact</th><td><a href="mailto:<?= esc(setting('email')) ?>"><?= esc(setting('email')) ?></a><br><a href="tel:<?= esc(setting('phone_e164')) ?>"><?= esc(setting('phone_display')) ?></a></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Markets: sideways run on desktop, plain grid everywhere else -->
    <section class="cd-markets" id="markets" data-sideways>
        <div class="cd-markets-stage">
            <div class="custom-container">
                <h2 class="section-title">Pick the country you do business in</h2>
            </div>
            <ul class="cd-markets-track" data-sideways-track>
<?php foreach ($markets as $m): ?>
<?php [$role, $note] = $marketNotes[$m['code']] ?? ['Served remotely', '']; ?>
                <li class="cd-market">
                    <span class="fi fi-<?= esc($flagIso($m['code'])) ?> cd-market-flag" aria-hidden="true"></span>
                    <h3><a href="<?= esc(country_url($m['code'])) ?>"><?= esc($m['name']) ?></a></h3>
                    <p class="cd-market-role"><?= esc($role) ?>, quoted in <?= esc($m['currency']) ?></p>
                    <p><?= esc($note) ?></p>
                    <ul class="cd-market-links">
<?php foreach (['erp-crm' => 'ERP and CRM', 'ai-solutions' => 'AI chatbots', 'web-development' => 'Web development'] as $slug => $label): ?>
                        <li><a href="<?= esc(service_url($slug, $m)) ?>"><?= esc($label) ?><span class="visually-hidden"> in <?= esc($m['name']) ?></span></a></li>
<?php endforeach; ?>
                    </ul>
                </li>
<?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- Services: one sticky panel per practice, stacking as you scroll -->
    <section class="cd-stack-area" id="services">
        <div class="custom-container">
            <div class="section-header">
                <h2 class="section-title">What we build and run</h2>
            </div>
            <div class="cd-stack" data-stack>
<?php foreach ($byCategory as $category => $items): ?>
<?php if (!isset($practice[$category])) { continue; } ?>
<?php [$pHeading, $pText, $pImage, $pAlt] = $practice[$category]; ?>
                <article class="cd-stack-card">
                    <div class="cd-stack-copy">
                        <h3><?= esc($pHeading) ?></h3>
                        <p><?= esc($pText) ?></p>
                        <ul>
<?php foreach ($items as $svc): ?>
                            <li><?= esc($svc['title']) ?></li>
<?php endforeach; ?>
                        </ul>
                    </div>
                    <img src="<?= esc(asset($pImage)) ?>" alt="<?= esc($pAlt) ?>" loading="lazy" width="1100" height="825">
                </article>
<?php endforeach; ?>
            </div>
        </div>
    </section>

<?php include __DIR__ . '/includes/product-spotlight.php'; ?>

    <!-- Stats -->
    <section class="cd-stats">
        <div class="custom-container">
            <div class="cd-stats-grid">
<?php foreach ($stats as $stat): ?>
                <div class="cd-stat">
                    <p class="cd-stat-value"><?= esc($stat['value']) ?><span><?= esc($stat['suffix']) ?></span></p>
                    <p><?= esc($stat['label']) ?></p>
                </div>
<?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- FAQ + enquiry -->
    <section class="faq-area cd-faq cd-global-ask" id="faq">
        <div class="custom-container">
            <div class="cd-global-ask-grid">
                <div>
                    <h2 class="section-title">Before you get in touch</h2>
                    <div class="accordion cd-accordion" id="faqAccordion">
<?php foreach ($faqs as $i => $faq): ?>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="faq-heading-<?= $i ?>">
                                <button class="accordion-button<?= $i === 0 ? '' : ' collapsed' ?>" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq-body-<?= $i ?>"
                                        aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="faq-body-<?= $i ?>">
                                    <?= esc($faq['question']) ?>
                                </button>
                            </h3>
                            <div id="faq-body-<?= $i ?>" class="accordion-collapse collapse<?= $i === 0 ? ' show' : '' ?>"
                                 aria-labelledby="faq-heading-<?= $i ?>" data-bs-parent="#faqAccordion">
                                <div class="accordion-body"><?= esc($faq['answer']) ?></div>
                            </div>
                        </div>
<?php endforeach; ?>
                    </div>
                </div>
                <div>
<?php $lead_variant = 'hero'; include __DIR__ . '/includes/lead-form.php'; ?>
                </div>
            </div>
        </div>
    </section>

<?php
render_schema_faq($faqs);
emit_jsonld([
    '@context' => 'https://schema.org',
    '@type'    => 'ItemList',
    'name'     => 'Corediva country sites',
    'itemListElement' => array_map(static fn (int $i, array $m): array => [
        '@type' => 'ListItem', 'position' => $i + 1, 'name' => 'Corediva in ' . $m['name'], 'url' => country_url($m['code']),
    ], array_keys($markets), $markets),
]);
include __DIR__ . '/includes/footer.php';
