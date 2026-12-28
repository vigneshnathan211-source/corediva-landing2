<?php
/** Privacy policy. URL: /privacy-policy/. Keep it in step with save_lead(), which decides what is stored. */

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$mail = '<a href="mailto:' . esc(setting('email')) . '">' . esc(setting('email')) . '</a>';

$legal = [
    'title'       => 'Privacy Policy',
    'intro'       => 'What we collect on this website, why, and how to have it corrected or deleted.',
    'updated'     => '2026-12-28',
    'canonical'   => 'privacy-policy/',
    'description' => 'How Corediva Tech Solutions collects, uses, stores and deletes the personal details you send through this website, and how to contact us about them.',
    'body'        => <<<HTML
<h2>Who we are</h2>
<p>Corediva Tech Solutions runs this website from No:09, Sai Street, Thendral Nagar, Trichy 620021, Tamil Nadu, India. For anything about your personal details, write to {$mail}.</p>

<h2>What we collect</h2>
<p>When you send a form, we store:</p>
<ul>
<li>your name, email address, phone number and country</li>
<li>the service or product you chose and your message</li>
<li>the page you sent it from and the page that led you there</li>
<li>your IP address and browser type, which we use to stop spam</li>
</ul>
<p>We do not ask for payment details on this website.</p>

<h2>Why we use it</h2>
<ul>
<li>To answer your enquiry, prepare a quote or set up a free trial you asked for.</li>
<li>To protect the forms from spam and misuse.</li>
<li>To keep records we are required to keep if you become a customer.</li>
</ul>
<p>We use your details because you asked us to respond, and because we have a fair need to keep the site secure. We do not sell your details, and we do not add you to a marketing list unless you ask to join one.</p>

<h2>Cookies</h2>
<p>We set one session cookie. It keeps the forms secure and ends when you close your browser. If we add analytics or advertising tags later, we will update this page and ask for your consent where the law requires it.</p>

<h2>Other services on this site</h2>
<ul>
<li>Contact pages show a map from Google Maps. Google can see your IP address when the map loads.</li>
<li>If you message us on WhatsApp, WhatsApp handles that conversation under its own terms.</li>
<li>Our hosting and email provider stores the website, its database and our mail for us.</li>
</ul>

<h2>Where your details go</h2>
<p>Our team is in India, so your details are read there. Our hosting provider may store them in another country. We limit access to the people who need it to reply to you or deliver your work.</p>

<h2>How long we keep them</h2>
<p>We keep an enquiry for up to 24 months after our last contact with you, then delete it. If you become a customer, we keep contract and tax records for as long as the law requires.</p>

<h2>Free trials</h2>
<p>Anything you enter in a trial account belongs to you. We delete trial data within 30 days of the trial ending, unless you subscribe. Ask us for an export before then if you want a copy.</p>

<h2>Your choices</h2>
<p>You can ask us to show you the details we hold, correct them, delete them, or stop using them. Write to {$mail} and we will reply within 30 days. You may have further rights where you live, including the right to complain to your data protection authority. That includes the Information Commissioner's Office in the UK and the Data Protection Board in India.</p>

<h2>Changes</h2>
<p>If we change this policy, we will put the new version here and change the date at the top.</p>
HTML,
];

include __DIR__ . '/includes/legal-page.php';
