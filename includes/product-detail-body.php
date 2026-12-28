<?php
/**
 * Body for a single product-detail page. Included by each flat
 * sg/products/{slug}-singapore.php file, between header.php and
 * footer.php, with these already in scope:
 *
 *   $product      row from `products`
 *   $content      row from `product_content`, or null if not written yet
 *   $sections     rows from `product_page_sections` (render_product_sections()
 *                 already knows how to draw each type)
 *   $country      row from `countries`
 *   $lead_result  return value of save_lead(), or null
 *
 * Same shared-include pattern as includes/service-detail-body.php. No
 * $product/$service naming collision to work around here -- header.php's
 * mega-menu loop only exists for services (mega_type='services'), so
 * unlike service-detail-body.php this doesn't need a renamed variable.
 */

declare(strict_types=1);

$heroH1      = $content['h1'] ?? $product['title'];
$heroIntro   = $content['intro'] ?? ('<p>' . esc($product['short_description'] ?? '') . '</p>');
$productsUrl = url($country['code'] . '/products/');
$trialDays   = TRIAL_DAYS[$product['slug']] ?? 0;
?>

    <section class="hero-service-wrap hero-section-wrap">
        <div class="hero-section-content-wrap">
            <div class="custom-container">
                <div class="hero-section-content text-center">
                    <ol class="cd-svc-breadcrumb">
                        <li><a href="<?= esc(country_url($country['code'])) ?>">Home</a></li>
                        <li><a href="<?= esc($productsUrl) ?>">Products</a></li>
                        <li><?= esc($product['title']) ?></li>
                    </ol>
                    <?php if (!empty($product['category'])): ?>
                    <div class="section-subtitle"><?= esc($product['category']) ?></div>
                    <?php endif; ?>
                    <h1 class="section-title"><?= esc($heroH1) ?></h1>
                    <div class="cd-svc-prose cd-svc-hero-intro"><?= $heroIntro ?></div>
                    <div class="cd-hero-service-cta">
                        <a href="#rfq-form" class="theme-btn"><?= $trialDays ? 'Start your ' . $trialDays . '-day free trial' : 'Request a Quote' ?> <i class="iconoir-arrow-up-right" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php
require_once __DIR__ . '/product-media.php';
if (isset(PRODUCT_MEDIA[$product['slug']])) {
    $window = PRODUCT_MEDIA[$product['slug']] + ['image' => 'imgs/products/' . $product['slug'] . '-3840.webp'];
    include __DIR__ . '/scroll-window.php';
}
?>
<?php if (is_file(doc_root() . '/assets/video/works/' . $product['slug'] . '.mp4')): ?>
    <section class="cd-demo-section">
        <div class="custom-container">
            <h2 class="cd-svc-heading">See it working</h2>
            <?php render_demo_video($product['slug'], $product['title'] . ' demo'); ?>
        </div>
    </section>
<?php endif; ?>
<?php if ($trialDays): ?>
    <section class="cd-trial" id="trial">
        <div class="custom-container">
            <h2 class="cd-svc-heading">Try it free for <?= $trialDays ?> days, then subscribe if it fits</h2>
            <ol class="cd-trial-steps">
                <li><h3>Ask for a trial</h3><p>Send the form on this page. No card is needed.</p></li>
                <li><h3>Get your login</h3><p>We set up your account, send the login and tell you the subscription price. The <?= $trialDays ?> days start then.</p></li>
                <li><h3>Decide at the end</h3><p>Subscribe and keep your data, or do nothing and the trial closes. You are never charged automatically.</p></li>
            </ol>
            <p class="cd-trial-note">Read the <a href="<?= esc(url('terms/')) ?>">trial terms</a>.</p>
        </div>
    </section>
<?php endif; ?>
<?php /* Country-specific copy: the part of this page no other market shares. */ ?>
<?php if (!empty($content['local_proof'])): ?>
    <section class="cd-local">
        <div class="custom-container cd-local-inner">
            <h2 class="cd-svc-heading">How it works in <?= esc(country_in_sentence($country)) ?></h2>
            <div class="cd-svc-prose">
                <?= $content['local_proof'] ?>
            </div>
        </div>
    </section>
<?php endif; ?>

    <?php render_product_sections($sections, $product, $country); ?>

    <section class="about-area cd-rfq-area">
        <div class="custom-container">
            <div class="cd-rfq-row">
                <div class="cd-rfq-col cd-rfq-form-col">
<?php
    // $product is the base row -- a product with a per-country title
    // override (e.g. "invoice" -> "Invoice USA") needs that override
    // merged in, same COALESCE lead-form.php's dropdown already applies.
    $lead_service = $product;
    if (!empty($content['title'])) {
        $lead_service['display_title'] = $content['title'];
    }
    $lead_trial = $trialDays;
    $lead_variant = 'rfq'; $lead_label = 'Product'; include __DIR__ . '/lead-form.php';
?>
                </div>

                <div class="cd-rfq-col cd-rfq-media">
                    <img <?= image_attrs('imgs/global/code-screens-3840.webp', '(max-width: 991px) 100vw, 1500px') ?> alt="Source code open across two screens" loading="lazy">
                </div>
            </div>
        </div>
    </section>

<?php
$faqs = get_faqs('product', (int) $product['id'], (int) $country['id']);
render_schema_product($product, $content, $country);
render_schema_faq($faqs);
render_schema_breadcrumbs([
    'Home'               => $country['code'] . '/',
    'Products'           => $country['code'] . '/products/',
    $product['title']    => $country['code'] . '/products/' . $product['slug'] . '-' . $country['slug_suffix'] . '/',
]);
