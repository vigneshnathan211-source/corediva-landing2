<?php
/**
 * Blog -- post listing (India).
 * URL: /in/blog/
 */

declare(strict_types=1);

$country_code = 'in';

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$country = get_country($country_code);
if (!$country) {
    http_response_code(404);
    exit('Country not configured.');
}
$countryId = (int) $country['id'];

$posts = get_posts($countryId, 24);

$pageSeo = get_page_seo('blog', $countryId);
$seo = [
    'title'            => $pageSeo['meta_title'] ?? 'ERP, GST and Website Guides for Indian Businesses | Corediva',
    'description'      => $pageSeo['meta_description'] ?? 'Plain guides for Indian businesses on GST e-invoicing, ERP cost, data protection and WhatsApp, written by the Corediva engineers who build them.',
    'canonical'        => 'in/blog/',
    'hreflang_pattern' => 'blog',
    'noindex'          => (bool) ($pageSeo['is_noindex'] ?? false),
];

include __DIR__ . '/../includes/header.php';
?>

    <section class="hero-service-wrap hero-section-wrap">
        <div class="hero-section-content-wrap">
            <div class="custom-container">
                <div class="cd-hero-video-content cd-hero-photo-banner">
                    <div class="cd-hero-video-bg" aria-hidden="true">
                        <img <?= image_attrs('imgs/global/planning-desk-3840.webp', '(max-width: 991px) 178vh, 100vw') ?> alt="" fetchpriority="high">
                        <div class="cd-hero-video-overlay"></div>
                    </div>
                    <div class="hero-section-content text-center">
                        <div class="section-subtitle">Blog</div>
                        <h1 class="section-title">Guides for Indian businesses</h1>
                        <p>Straight answers on tax changes, software and websites, from the engineers who build them.</p>
                        <div class="cd-hero-service-cta">
                            <a href="#posts" class="theme-btn">Read the Guides <i class="iconoir-arrow-up-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="service-area" id="posts">
        <div class="custom-container">
<?php if ($posts): ?>
            <div class="cd-service-grid">
<?php foreach ($posts as $post): ?>
                <a href="<?= esc(blog_url($post['slug'], $country)) ?>" class="service-card simple-shadow">
<?php if ($post['category']): ?>
                    <p class="cd-product-category"><?= esc($post['category']) ?></p>
<?php endif; ?>
                    <h2 class="cd-post-title"><?= esc($post['title']) ?></h2>
<?php if ($post['excerpt']): ?>
                    <p><?= esc($post['excerpt']) ?></p>
<?php endif; ?>
<?php if ($post['published_at']): ?>
                    <p class="cd-product-category"><?= esc(date('j M Y', strtotime((string) $post['published_at']))) ?></p>
<?php endif; ?>
                </a>
<?php endforeach; ?>
            </div>
<?php else: ?>
            <div class="alert alert-info" role="status">
                <p class="mb-0">No guides here yet.</p>
            </div>
<?php endif; ?>
        </div>
    </section>

<?php
include __DIR__ . '/../includes/blog-next.php';
render_schema_breadcrumbs([
    'Home' => 'in/',
    'Blog' => 'in/blog/',
]);
include __DIR__ . '/../includes/footer.php';
?>
