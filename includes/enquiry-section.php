<?php
/*
 * Layout adapted from the contact section of INSTALANDING.AI's
 * "Cutcrew AI Video Agents Page" (MIT):
 * https://instalanding.ai/prompt/cutcrew-ai-video-agents-page
 */
/**
 * Enquiry section: dark tray with the pitch on the left, lead-form.php on the
 * right and the other ways to reach us underneath. Takes the same $lead_*
 * variables as lead-form.php; $lead_variant is 'rfq', or 'full' on the contact
 * pages, which already list phone, email and WhatsApp above it.
 */

declare(strict_types=1);

$replyHours   = esc(setting('response_time_hours', '4'));
$enquiryItem  = !empty($lead_service) ? ($lead_service['display_title'] ?? $lead_service['title']) : '';
$enquiryTrial = (int) ($lead_trial ?? 0);
$enquiryPhoto = $lead_variant === 'full' ? 'planning-desk' : ($enquiryItem !== '' ? 'code-screens' : 'developer-desk');

if ($enquiryTrial) {
    $enquiryKicker = 'Free trial';
    $enquiryTitle  = "Start your $enquiryTrial-day free trial";
    $enquiryLead   = "We'll reply within $replyHours hours on business days to set up your account. No card needed.";
    $enquiryAsk    = "I'd like to try $enquiryItem free for $enquiryTrial days.";
    $enquiryReply  = "Thanks. We'll set up your account and send you the login.";
} else {
    $enquiryKicker = $lead_variant === 'full' ? 'Start a conversation' : 'Request a quote';
    $enquiryTitle  = $enquiryItem !== '' ? "Get a quote for $enquiryItem" : 'Get a fixed-scope quote';
    $enquiryLead   = "Tell us what you need and we'll reply within $replyHours hours with next steps, not a sales call.";
    $enquiryAsk    = $enquiryItem !== '' ? "I'd like a quote for $enquiryItem." : 'Can you help with my project?';
    $enquiryReply  = "Thanks. An engineer will read this and reply with next steps.";
}
?>
    <section class="cd-enquiry-area">
        <div class="custom-container">
            <div class="cd-enquiry">
                <div class="cd-enquiry-lead">
                    <img class="cd-enquiry-photo" <?= image_attrs("imgs/global/$enquiryPhoto-3840.webp", '(max-width: 1099px) 100vw, 720px') ?> alt="" loading="lazy">
                    <div class="cd-enquiry-copy">
                        <span class="cd-enquiry-kicker"><?= esc($enquiryKicker) ?></span>
                        <h2><?= preg_replace('/\w+-\w+/', '<span class="text-nowrap">$0</span>', esc($enquiryTitle)) ?></h2>
                        <p><?= $enquiryLead ?></p>
                    </div>
                    <?php /* Decorative: repeats the choice made in the form and the promise above. */ ?>
                    <div class="cd-enquiry-thread" aria-hidden="true">
                        <div class="cd-enquiry-bubble is-you"><span>You</span><p data-cd-ask><?= esc($enquiryAsk) ?></p></div>
                        <div class="cd-enquiry-bubble"><span>Corediva</span><p><?= esc($enquiryReply) ?></p></div>
                    </div>
                </div>

                <div class="cd-enquiry-card">
<?php include __DIR__ . '/lead-form.php'; ?>
                </div>

<?php if ($lead_variant !== 'full'): ?>
                <div class="cd-enquiry-facts">
                    <div class="cd-enquiry-fact">
                        <span>Reply time</span>
                        <strong>Within <?= $replyHours ?> hours</strong>
                    </div>
                    <a class="cd-enquiry-fact" href="tel:<?= esc(setting('phone_e164')) ?>">
                        <span>Call us</span>
                        <strong><?= esc(setting('phone_display')) ?></strong>
                    </a>
                    <a class="cd-enquiry-fact" href="<?= esc(whatsapp_url()) ?>" target="_blank" rel="noopener">
                        <span>WhatsApp</span>
                        <strong>Chat now</strong>
                    </a>
                    <a class="cd-enquiry-fact is-wide" <?= email_attrs() ?>>
                        <span>Prefer email?</span>
                        <strong><?= email_text() ?></strong>
                        <i class="iconoir-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </div>
<?php endif; ?>
            </div>
        </div>
    </section>
