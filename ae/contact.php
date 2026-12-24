<?php
/**
 * Contact -- get in touch, quick-contact links, country-presence data
 * visualization + Google Maps embed (United Arab Emirates).
 * URL: /ae/contact/
 *
 * Same hero-video-section skeleton as about.php. The country-presence map
 * is includes/country-map.php, shared across all seven countries rather
 * than duplicated -- see that file for the projection/embed logic.
 */

declare(strict_types=1);

$country_code = 'ae';

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$country = get_country($country_code);
if (!$country) {
    http_response_code(404);
    exit('Country not configured.');
}

// Handle the form before any output, so we can redirect/re-render cleanly.
$lead_result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form'] ?? '') === 'lead') {
    $lead_result = save_lead($_POST);
}

$pageSeo = get_page_seo('contact', (int) $country['id']);
$seo = [
    'title'            => $pageSeo['meta_title'] ?? 'Contact Us | Corediva Tech Solutions United Arab Emirates',
    'description'      => $pageSeo['meta_description'] ?? ('Talk to the engineers building your ERP, CRM, AI or cloud project. '
                         . 'Replies within ' . setting('response_time_hours', '4') . ' business hours, no sales call required.'),
    'canonical'        => 'ae/contact/',
    'hreflang_pattern' => 'contact',
    'noindex'          => (bool) ($pageSeo['is_noindex'] ?? false),
];

include __DIR__ . '/../includes/header.php';
?>

    <!-- Hero: same full-bleed video treatment as about.php. -->
    <section class="hero-service-wrap hero-section-wrap hero-about-wrap cd-hero-video-section">
        <div class="cd-hero-video-bg" aria-hidden="true">
            <video autoplay muted loop playsinline>
                <source src="<?= esc(asset(setting('hero_video_contact', 'video/2.mp4'))) ?>" type="video/mp4">
            </video>
            <div class="cd-hero-video-overlay"></div>
        </div>
        <div class="hero-section-content-wrap">
            <div class="custom-container">
                <div class="hero-portfolio-body">
                    <div class="hero-section-content text-center">
                        <h5 class="section-subtitle">Get In Touch</h5>
                        <h1 class="section-title">Tell us what you're building.</h1>
                        <p>One engineer scopes your project and ships it -- no account manager relay, no
                           generic sales call. Reach us directly or send the details below.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quick contact: phone/email/WhatsApp lift over the hero's bottom
         edge, same overlap treatment the theme uses for stat strips. -->
    <div class="custom-container">
        <div class="cd-contact-quick">
            <a href="tel:<?= esc(setting('phone_e164')) ?>" class="cd-contact-quick-card">
                <span class="cd-contact-quick-icon"><i class="las la-phone" aria-hidden="true"></i></span>
                <span>
                    <span class="cd-contact-quick-label">Call us</span>
                    <span class="cd-contact-quick-value"><?= esc(setting('phone_display')) ?></span>
                </span>
            </a>
            <a href="mailto:<?= esc(setting('email')) ?>" class="cd-contact-quick-card">
                <span class="cd-contact-quick-icon"><i class="las la-envelope" aria-hidden="true"></i></span>
                <span>
                    <span class="cd-contact-quick-label">Email us</span>
                    <span class="cd-contact-quick-value"><?= esc(setting('email')) ?></span>
                </span>
            </a>
            <a href="<?= esc(whatsapp_url()) ?>" target="_blank" rel="noopener" class="cd-contact-quick-card">
                <span class="cd-contact-quick-icon"><i class="lab la-whatsapp" aria-hidden="true"></i></span>
                <span>
                    <span class="cd-contact-quick-label">WhatsApp</span>
                    <span class="cd-contact-quick-value">Chat now</span>
                </span>
            </a>
        </div>
    </div>

    <!-- Contact form + image split, same layout as the partners/services RFQ. -->
    <section class="about-area cd-rfq-area">
        <div class="custom-container">
            <div class="section-header text-center">
                <h5 class="section-subtitle">Start A Conversation</h5>
                <h2 class="section-title">Get a fixed-scope reply, not a form-fill black hole</h2>
                <p>Tell us what you need and we'll reply within <?= esc(setting('response_time_hours', '4')) ?> hours
                   with next steps.</p>
            </div>

            <div class="cd-rfq-row">
                <div class="cd-rfq-col cd-rfq-form-col">
<?php $lead_variant = 'full'; $lead_service = null; include __DIR__ . '/../includes/lead-form.php'; ?>
                </div>

                <div class="cd-rfq-col cd-rfq-media">
                    <img <?= image_attrs('imgs/global/planning-desk-3840.webp', '(max-width: 991px) 100vw, 1500px') ?> alt="Working through project figures on a laptop" loading="lazy">
                </div>
            </div>
        </div>
    </section>

<?php include __DIR__ . '/../includes/country-map.php'; ?>

<?php
render_schema_breadcrumbs([
    'Home'    => 'ae/',
    'Contact' => 'ae/contact/',
]);
include __DIR__ . '/../includes/footer.php';
?>
