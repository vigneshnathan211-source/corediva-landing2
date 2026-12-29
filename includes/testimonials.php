<?php
/*
 * Layout adapted from the testimonial wall of INSTALANDING.AI's
 * "Cutcrew AI Video Agents Page" (MIT):
 * https://instalanding.ai/prompt/cutcrew-ai-video-agents-page
 */
/**
 * Client testimonials. Visitors only ever see quotes with 'confirmed' => true;
 * with none confirmed the section is left out. A local copy (app.debug) also
 * shows the unconfirmed ones, marked "Draft".
 *
 * Set 'confirmed' only once the named client has agreed to the wording.
 * The six below were copied from corediva365.com/testimonials.html on
 * 2026-12-29 and nobody has confirmed them yet.
 */

declare(strict_types=1);

$testimonials = [
    ['confirmed' => false, 'name' => 'Marcus Vance', 'role' => 'Director of Marketing, GlobalTech Solutions', 'quote' => "Corediva's custom full-stack web engineering architecture delivered an incredibly sleek, high-performance web dashboard application that modernized our entire customer-facing operations system."],
    ['confirmed' => false, 'name' => 'Anand Kumar', 'role' => 'VP of Operations, RetailCo Commerce', 'quote' => 'Deploying custom Frappe modules for inventory control and regional Indian statutory payroll processing saved our operations division thousands of spreadsheet verification hours. Faultless technical execution.'],
    ['confirmed' => false, 'name' => 'Sarah Jenkins', 'role' => 'Customer Success Lead, E-Com Logistics', 'quote' => "Connecting our centralized database arrays directly to the Meta WhatsApp Business API transformed our customer interactions. Corediva's AI support layer handles Tier-1 troubleshooting flawlessly around the clock."],
    ['confirmed' => false, 'name' => 'David Sterling', 'role' => 'Chief Technology Officer, FinServe Global', 'quote' => "Moving our operations to a containerized Docker setup on AWS completely eliminated traffic load spikes. Corediva's cloud migration parameters were executed without single-point database disruptions."],
    ['confirmed' => false, 'name' => 'Dr. Alistair Reed', 'role' => 'Managing Director, HealthPlus Laboratories', 'quote' => "Our account-based marketing campaign outperformed expectations. By leveraging precise keyword mapping and targeted database sequences, we captured enterprise accounts we couldn't close before."],
    ['confirmed' => false, 'name' => 'Elena Rostova', 'role' => 'Lead Architecture Designer, Nexus Digital', 'quote' => 'The pixel-perfect Figma UI/UX prototyping layouts developed by Corediva completely modernized our administrative interface. Task paths are entirely streamlined and highly intuitive for internal use.'],
];

$testimonials = array_values(array_filter($testimonials, static fn (array $t): bool => $t['confirmed'] || cfg('app.debug') === true));
if (!$testimonials) {
    return;
}
$quoteColumns = min(3, count($testimonials));
?>
    <section class="cd-quotes" id="testimonials">
        <div class="custom-container">
            <div class="section-header text-center">
                <h2 class="section-title">What our clients say</h2>
            </div>
            <div class="cd-quotes-wall" style="--cols: <?= $quoteColumns ?>">
<?php for ($col = 0; $col < $quoteColumns; $col++): ?>
                <div class="cd-quotes-col">
<?php for ($i = $col; $i < count($testimonials); $i += $quoteColumns): $t = $testimonials[$i]; ?>
                    <figure class="cd-quote">
                        <div class="cd-quote-top" aria-hidden="true">
                            <span class="cd-quote-initials"><?= esc(implode('', array_map(static fn (string $w): string => mb_substr($w, 0, 1), array_slice(explode(' ', $t['name']), -2)))) ?></span>
                            <svg width="34" height="26" viewBox="0 0 34 26" fill="currentColor"><path d="M0 26V14C0 6 4 1 13 0v5c-4 1-6 4-6 8h6v13H0Zm20 0V14c0-8 4-13 13-14v5c-4 1-6 4-6 8h6v13H20Z"/></svg>
                        </div>
                        <blockquote><p><?= esc($t['quote']) ?></p></blockquote>
                        <figcaption><strong><?= esc($t['name']) ?></strong><?= esc($t['role']) ?></figcaption>
<?php if (!$t['confirmed']): ?>
                        <span class="cd-quote-draft">Draft: not confirmed, hidden from visitors</span>
<?php endif; ?>
                    </figure>
<?php endfor; ?>
                </div>
<?php endfor; ?>
            </div>
        </div>
    </section>
