<?php
/**
 * Two photo cards for the newest products. Expects $country in scope.
 * Renders only products that are active in the database.
 */

declare(strict_types=1);

require_once __DIR__ . '/product-media.php';

$spotlight = array_filter(
    get_products((int) $country['id']),
    static fn (array $p): bool => isset(PRODUCT_MEDIA[$p['slug']])
);
?>
<?php if ($spotlight): ?>
    <section class="cd-spotlight" id="new-products">
        <div class="custom-container">
            <div class="section-header">
                <h2 class="section-title">Two products we built recently</h2>
<?php if (!empty($isGlobal)): ?>
                <p>These open our <?= esc($country['name']) ?> pages. Choose your country at the top for local tax and currency details.</p>
<?php endif; ?>
            </div>
            <div class="cd-spotlight-grid">
<?php foreach ($spotlight as $item): ?>
                <a class="cd-spotlight-card" href="<?= esc(product_url($item['slug'], $country)) ?>">
                    <img src="<?= esc(asset('imgs/products/' . $item['slug'] . '-1600.webp')) ?>"
                         srcset="<?= esc(image_srcset('imgs/products/' . $item['slug'] . '-3840.webp')) ?>"
                         sizes="(max-width: 767px) 100vw, 600px" width="1600" height="900" loading="lazy"
                         alt="<?= esc(PRODUCT_MEDIA[$item['slug']]['alt'] ?? $item['display_title']) ?>">
                    <div class="cd-spotlight-copy">
                        <h3><?= esc($item['display_title']) ?></h3>
                        <p><?= esc($item['short_description']) ?></p>
                    </div>
                </a>
<?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
