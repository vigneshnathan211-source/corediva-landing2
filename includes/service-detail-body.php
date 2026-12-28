<?php
/**
 * Body for a single service-detail page. Included by each flat
 * sg/services/{slug}-singapore.php file, between header.php and
 * footer.php, with these already in scope:
 *
 *   $detailService      row from `services`
 *   $content      row from `service_content`, or null if not written yet
 *   $sections     rows from `service_page_sections` (render_service_sections()
 *                 already knows how to draw each type)
 *   $country      row from `countries`
 *   $lead_result  return value of save_lead(), or null
 *
 * Same shared-include pattern as header.php/footer.php: one physical file
 * per country per service (so nav_target()/hreflang_map() still gate on
 * is_file() correctly), the repeated section-loop markup lives here once.
 */

declare(strict_types=1);

$heroH1     = $content['h1'] ?? $detailService['title'];
$heroIntro  = $content['intro'] ?? ('<p>' . esc($detailService['short_description'] ?? '') . '</p>');
$servicesUrl = url($country['code'] . '/services/');
$heroBanner = service_card_image($detailService);
?>

    <section class="hero-service-wrap hero-section-wrap">
        <div class="hero-section-content-wrap">
            <div class="custom-container">
<?php if ($heroBanner): ?>
                <div class="cd-hero-video-content cd-hero-photo-banner">
                    <div class="cd-hero-video-bg" aria-hidden="true">
                        <img <?= image_attrs($heroBanner, '(max-width: 991px) 178vh, 1600px') ?> alt="" fetchpriority="high">
                        <div class="cd-hero-video-overlay"></div>
                    </div>
<?php endif; ?>
                    <div class="hero-section-content text-center">
                        <ol class="cd-svc-breadcrumb">
                            <li><a href="<?= esc(country_url($country['code'])) ?>">Home</a></li>
                            <li><a href="<?= esc($servicesUrl) ?>">What We Do</a></li>
                            <li><?= esc($detailService['title']) ?></li>
                        </ol>
                        <?php if (!empty($detailService['category'])): ?>
                        <div class="section-subtitle"><?= esc($detailService['category']) ?></div>
                        <?php endif; ?>
                        <h1 class="section-title"><?= esc($heroH1) ?></h1>
                        <div class="cd-svc-prose cd-svc-hero-intro"><?= $heroIntro ?></div>
                        <div class="cd-hero-service-cta">
                            <a href="#rfq-form" class="theme-btn">Request a Quote <i class="iconoir-arrow-up-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
<?php if ($heroBanner): ?>
                </div>
<?php endif; ?>
            </div>
        </div>
    </section>

<?php /* Country-specific copy: the part of this page no other market shares. */ ?>
<?php if (!empty($content['local_proof'])): ?>
    <section class="cd-local">
        <div class="custom-container cd-local-inner">
            <h2 class="cd-svc-heading">How it works in <?= esc(country_in_sentence($country)) ?></h2>
            <div class="cd-svc-prose">
                <?= $content['local_proof'] ?>
                <?= $content['compliance_note'] ?? '' ?>
            </div>
        </div>
    </section>
<?php endif; ?>

    <?php render_service_sections($sections, $detailService, $country); ?>

    <section class="about-area cd-rfq-area">
        <div class="custom-container">
            <div class="cd-rfq-row">
                <div class="cd-rfq-col cd-rfq-form-col">
<?php $lead_variant = 'rfq'; $lead_service = $detailService; include __DIR__ . '/lead-form.php'; ?>
                </div>

                <div class="cd-rfq-col cd-rfq-media">
                    <img <?= image_attrs('imgs/global/code-screens-3840.webp', '(max-width: 991px) 100vw, 1500px') ?> alt="Source code open across two screens" loading="lazy">
                </div>
            </div>
        </div>
    </section>

<?php
$faqs = get_faqs('service', (int) $detailService['id'], (int) $country['id']);
render_schema_service($detailService, $content, $country);
render_schema_faq($faqs);
render_schema_breadcrumbs([
    'Home'             => $country['code'] . '/',
    'What We Do'       => $country['code'] . '/services/',
    $detailService['title']  => $country['code'] . '/services/' . $detailService['slug'] . '-' . $country['slug_suffix'] . '/',
]);
