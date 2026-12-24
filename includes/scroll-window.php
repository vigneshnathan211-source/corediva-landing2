<?php
/**
 * Media panel that opens from a framed window to full bleed as it is
 * scrolled through (scroll-motion.js). Without JS, or with reduced motion,
 * it is a plain full-width panel with the same content.
 *
 * Motion adapted from: Corvane Capital Private Equity Page
 * INSTALANDING.AI (MIT) https://instalanding.ai/prompt/corvane-capital-private-equity-page
 *
 * Expects in scope:
 *   $window  array  heading, text, image (asset path), alt; optional video (asset path)
 */

declare(strict_types=1);
?>
    <section class="cd-window" data-window>
        <div class="cd-window-stage">
            <div class="cd-window-media">
<?php if (!empty($window['video'])): ?>
                <video muted loop playsinline preload="none" poster="<?= esc(asset($window['image'])) ?>" data-lazy-video
                       aria-label="<?= esc($window['alt']) ?>">
                    <source data-src="<?= esc(asset($window['video'])) ?>" type="video/mp4">
                </video>
<?php else: ?>
                <img src="<?= esc(asset($window['image'])) ?>" srcset="<?= esc(image_srcset($window['image'])) ?>" sizes="max(100vw, 178vh)" alt="<?= esc($window['alt']) ?>" loading="lazy" width="1600" height="900">
<?php endif; ?>
            </div>
            <div class="cd-window-copy">
                <h2 class="section-title"><?= esc($window['heading']) ?></h2>
                <p><?= esc($window['text']) ?></p>
            </div>
        </div>
    </section>
