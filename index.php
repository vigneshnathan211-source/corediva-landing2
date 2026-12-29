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
    'Web & App Dev'   => ['Web development and mobile apps', 'Corporate websites, online stores, customer portals and mobile apps, connected to the systems behind them. Every site is built to load fast, work on a phone and be found in search.', 'imgs/services/web-dev/web-dev-3840.webp', 'Code open on a laptop at a white desk'],
    'ERP & CRM'       => ['ERP and CRM systems on one shared record', 'Finance, stock, HR and sales on the same data, whether that is a custom ERP build, SAP or Zoho. We move your existing records across, check them against the old system, and set up tax fields for the country you invoice in.', 'imgs/services/erp-crm/erp-crm-3840.webp', 'Performance dashboard on a laptop screen'],
    'AI & Automation' => ['AI chatbots and workflow automation', 'WhatsApp and web chatbots that answer common questions, qualify leads and pass the conversation to a person when it matters. Behind them, automated workflows end the copying between forms, spreadsheets, your CRM and your accounts.', 'imgs/global/svc-ai.webp', 'Corediva engineer at a workstation'],
    'IT & Cloud'      => ['Cloud, cybersecurity and managed IT support', 'Microsoft 365, AWS and Azure hosting, security hardening and day-to-day IT support. Monitoring, backups and a way to roll back are in place before go-live, and an annual contract keeps updates and security patches on schedule.', 'imgs/global/svc-cloud.webp', 'Corediva engineer with a laptop beside server racks'],
    'Marketing'       => ['Digital marketing, design and video', 'Search, design, video and corporate events from the team that built the site they lead to. Campaigns can feed your CRM, so you can see which channel brought in the work.', 'imgs/services/digital-marketing/digital-marketing-3840.webp', 'Website analytics report open on a laptop'],
];

$pageTitle = 'ERP, AI Chatbot & Web Development Company | Corediva Global';
$seo = [
    'title'            => $pageTitle,
    'description'      => 'ERP, AI chatbots, cloud and web development for businesses in the United States, United Kingdom, United Arab Emirates, Singapore, Australia, India and Malaysia.',
    'canonical'        => '',
    'hreflang_pattern' => '',
];

include __DIR__ . '/includes/header.php';
?>

    <!-- Hero: answer first, then the one decision this page exists for. -->
    <section class="cd-global-hero">
        <div class="cd-container">
            <h1 class="cd-global-title">ERP, AI chatbots and web development for businesses in <span>seven countries</span></h1>
            <p class="cd-hero-sub">Corediva is a software development company with one engineering team in India. We build ERP systems, AI chatbots, websites and cloud hosting around your country's tax rules, currency and working hours.</p>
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
                        <tr><th scope="row">Contact</th><td><a <?= email_attrs() ?>><?= email_text() ?></a><br><a href="tel:<?= esc(setting('phone_e164')) ?>"><?= esc(setting('phone_display')) ?></a></td></tr>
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
                <h2 class="section-title">ERP, AI chatbot, cloud and web development services</h2>
                <p>Five practices, one team. Take a single service, or have us connect several into one system.</p>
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
                    <img <?= image_attrs($pImage, '(max-width: 991px) 92vw, 560px') ?> alt="<?= esc($pAlt) ?>" loading="lazy" width="1100" height="825">
                </article>
<?php endforeach; ?>
            </div>
        </div>
    </section>

<?php include __DIR__ . '/includes/product-spotlight.php'; ?>

    <!-- Every ready-made product, with its one-line description -->
    <section class="cd-catalogue" id="products">
        <div class="custom-container">
            <div class="section-header">
                <h2 class="section-title">Ready-made business software</h2>
                <p><?= count($catalogue) ?> products for booking, billing, HR, sales and school management. Use one as it is, or have us adapt it to the way you work.</p>
            </div>
            <?php /* Card grid adapted from INSTALANDING.AI's "Cutcrew AI Video Agents Page" (MIT). */ ?>
            <ul class="cd-catalogue-grid">
<?php foreach ($catalogue as $product): ?>
                <li class="cd-catalogue-card">
                    <span class="cd-catalogue-icon"><i class="<?= esc($product['icon']) ?>" aria-hidden="true"></i></span>
                    <i class="iconoir-arrow-up-right cd-catalogue-arrow" aria-hidden="true"></i>
                    <div>
                        <span class="cd-catalogue-kind"><?= esc($product['category']) ?></span>
                        <h3><a href="<?= esc(product_url($product['slug'], $country)) ?>"><?= esc($product['title']) ?></a></h3>
                        <p><?= esc($product['short_description']) ?></p>
<?php if (isset(TRIAL_DAYS[$product['slug']])): ?>
                        <span class="cd-catalogue-trial">Free for <?= TRIAL_DAYS[$product['slug']] ?> days</span>
<?php endif; ?>
                    </div>
                </li>
<?php endforeach; ?>
                <li class="cd-catalogue-card is-ask">
                    <div>
                        <h3>Not sure which one fits?</h3>
                        <p>Tell us how you work today and we'll suggest a product, or build what's missing.</p>
                    </div>
                    <a class="cd-submit" href="#hero-form">Ask an engineer <i class="iconoir-arrow-up-right" aria-hidden="true"></i></a>
                </li>
            </ul>
        </div>
    </section>

    <!-- Which service to start with, by problem -->
    <section class="cd-steps" id="start">
        <div class="custom-container">
            <div class="section-header">
                <h2 class="section-title">Where to start: ERP, AI chatbots, cloud or web development</h2>
                <p>You don't need everything at once. Find the problem that sounds like yours and begin there.</p>
            </div>
            <?php /* Expanding panels adapted from INSTALANDING.AI's "Cutcrew AI Video Agents Page" (MIT). */ ?>
            <div class="cd-start" data-start>
                <div class="cd-start-way is-open">
                    <div class="cd-start-copy">
                        <div class="cd-start-top"><span class="cd-catalogue-icon"><i class="la la-boxes" aria-hidden="true"></i></span><span class="cd-start-open" aria-hidden="true">Open</span></div>
                        <h3><button type="button" aria-expanded="true" aria-controls="start-1">Start with ERP if your numbers never agree</button></h3>
                        <div class="cd-start-full" id="start-1">
                            <p>Sales keeps one spreadsheet, the warehouse keeps another, and month end is spent finding out which is right. An ERP system puts orders, stock, purchasing and accounts on one record, so an invoice updates the stock count and the ledger together. If finance and stock already work and only follow-ups get lost, a CRM on its own is a smaller first step.</p>
                            <a href="#hero-form">Ask about ERP <i class="iconoir-arrow-up-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="cd-start-stage" aria-hidden="true">
                        <div class="cd-start-slip is-left"><small>Sales sheet</small><b>42</b> in stock</div>
                        <div class="cd-start-slip is-right"><small>Warehouse sheet</small><b>37</b> in stock</div>
                        <div class="cd-start-slip is-main"><small>One record</small><b>37</b> in stock<ul><li>Invoice raised</li><li>Stock updated</li><li>Ledger updated</li></ul></div>
                    </div>
                </div>
                <div class="cd-start-way">
                    <div class="cd-start-copy">
                        <div class="cd-start-top"><span class="cd-catalogue-icon"><i class="la la-comments" aria-hidden="true"></i></span><span class="cd-start-open" aria-hidden="true">Open</span></div>
                        <h3><button type="button" aria-expanded="false" aria-controls="start-2">Start with an AI chatbot if enquiries wait</button></h3>
                        <div class="cd-start-full" id="start-2">
                            <p>Prices, opening hours, order status: the same questions arrive all day, and the ones sent at night wait until morning. AI chatbots on WhatsApp or your website answer those from your own information and pass anything unusual to a person. Write down the twenty questions you are asked most. That list is the first version of the chatbot.</p>
                            <a href="#hero-form">Ask about a chatbot <i class="iconoir-arrow-up-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="cd-start-stage" aria-hidden="true">
                        <small class="cd-start-time">11:40 pm</small>
                        <div class="cd-start-msg is-in">What time do you open tomorrow?</div>
                        <div class="cd-start-msg">9 am. Do you want directions?</div>
                        <div class="cd-start-msg is-in">Can you match a quote I have?</div>
                        <div class="cd-start-msg">I'll pass that to a person. They'll reply in the morning.</div>
                    </div>
                </div>
                <div class="cd-start-way">
                    <div class="cd-start-copy">
                        <div class="cd-start-top"><span class="cd-catalogue-icon"><i class="la la-globe" aria-hidden="true"></i></span><span class="cd-start-open" aria-hidden="true">Open</span></div>
                        <h3><button type="button" aria-expanded="false" aria-controls="start-3">Start with web development if people can't find you</button></h3>
                        <div class="cd-start-full" id="start-3">
                            <p>If your website is slow, hard to use on a phone or missing from search results, fix that before paying for ads that lead to it. Web development covers the site itself and the parts behind it: online payments, customer logins, booking, and forms that go straight into your CRM instead of an inbox.</p>
                            <a href="#hero-form">Ask about a website <i class="iconoir-arrow-up-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="cd-start-stage" aria-hidden="true">
                        <div class="cd-start-page"><span class="cd-start-bar"><i></i><i></i><i></i></span><span class="cd-start-line"></span><span class="cd-start-line is-short"></span><ul><li>Book a visit</li><li>Pay online</li><li>Customer login</li></ul></div>
                        <div class="cd-start-note"><small>Form sent</small>New enquiry saved in your CRM</div>
                    </div>
                </div>
                <div class="cd-start-way">
                    <div class="cd-start-copy">
                        <div class="cd-start-top"><span class="cd-catalogue-icon"><i class="la la-cloud" aria-hidden="true"></i></span><span class="cd-start-open" aria-hidden="true">Open</span></div>
                        <h3><button type="button" aria-expanded="false" aria-controls="start-4">Start with cloud hosting if downtime costs you</button></h3>
                        <div class="cd-start-full" id="start-4">
                            <p>An ageing office server, files on one person's laptop and backups nobody has tested are all reasons to move first. We plan the move to Microsoft 365, AWS or Azure around your working hours, set up monitoring and backups before go-live, and keep a way to roll back.</p>
                            <a href="#hero-form">Ask about cloud hosting <i class="iconoir-arrow-up-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="cd-start-stage is-dark" aria-hidden="true">
                        <small class="cd-start-time">Moving plan</small>
                        <ul class="cd-start-list"><li>Backup restored and tested</li><li>Monitoring switched on</li><li>Move booked outside working hours</li><li>Roll-back ready</li></ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Delivery process: same six steps the country pages use -->
    <section class="cd-steps" id="process">
        <div class="custom-container">
            <div class="section-header">
                <h2 class="section-title">How an ERP, chatbot or website project runs</h2>
                <p>The same six steps for an ERP rollout, a chatbot or a new website, with a written scope and price before any work begins.</p>
            </div>
            <ol class="cd-steps-list">
<?php foreach (get_process_steps() as $step): ?>
                <li>
                    <h3><?= esc($step['title']) ?></h3>
                    <p><?= esc($step['summary']) ?></p>
                </li>
<?php endforeach; ?>
            </ol>
        </div>
    </section>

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

<?php include __DIR__ . '/includes/testimonials.php'; ?>

    <!-- FAQ + enquiry -->
    <section class="faq-area cd-faq cd-global-ask" id="faq">
        <div class="custom-container">
            <div class="cd-global-ask-grid">
                <div>
                    <h2 class="section-title">Questions about working with Corediva</h2>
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
