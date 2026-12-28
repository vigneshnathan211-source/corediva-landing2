<?php
/** Terms of service. URL: /terms/. The trial terms must match TRIAL_DAYS in includes/functions.php. */

declare(strict_types=1);

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$mail    = '<a href="mailto:' . esc(setting('email')) . '">' . esc(setting('email')) . '</a>';
$privacy = '<a href="' . esc(url('privacy-policy/')) . '">Privacy Policy</a>';

$legal = [
    'title'       => 'Terms of Service',
    'intro'       => 'The rules for using this website and for trying our software free of charge.',
    'updated'     => '2026-12-28',
    'canonical'   => 'terms/',
    'description' => 'Terms for using the Corediva Tech Solutions website, asking for a quote, and trying Billbook or Site Attendance free for 15 days before subscribing.',
    'body'        => <<<HTML
<h2>About these terms</h2>
<p>These terms cover this website and our free software trials. Corediva Tech Solutions, of No:09, Sai Street, Thendral Nagar, Trichy 620021, Tamil Nadu, India, provides both. Project work and paid subscriptions have their own written agreement. If that agreement says something different, it applies instead.</p>

<h2>Quotes and information</h2>
<p>We try to keep this website correct and up to date, but it is general information and not legal, tax or financial advice. Tax rules change, so please check with your accountant before relying on them. A price is only binding once we send it to you in a written quote and you accept it.</p>

<h2>Free 15-day trial</h2>
<ul>
<li>The trial covers Billbook and Site Attendance. It lasts 15 days from the day we send you a login.</li>
<li>We do not ask for a card, and you will not be charged when the trial ends.</li>
<li>To continue, you choose a subscription and accept its price in writing. If you do nothing, the trial account closes.</li>
<li>One trial per business for each product, unless we agree otherwise.</li>
<li>Trials are for testing. Please do not make one your only record of real invoices, attendance or salaries.</li>
<li>We delete trial data within 30 days of the trial ending, unless you subscribe. You can ask for an export before then.</li>
</ul>

<h2>Using our software and website</h2>
<p>Please do not try to break into, overload or copy our systems, send spam through our forms, or enter other people's details without the right to do so. We may close a trial that is used this way.</p>

<h2>Attendance checks</h2>
<p>Site Attendance can use a worker's location and face to confirm a punch. As the employer, you are responsible for telling your workers and getting any consent your local law requires.</p>

<h2>Ownership</h2>
<p>The text, design and software on this website belong to us or to the people who licensed them to us. Client names, logos and websites shown in our work belong to their owners. Your data stays yours.</p>

<h2>Our responsibility</h2>
<p>We provide this website and free trials as they are. As far as the law allows, we are not responsible for losses that come from using them. Nothing here limits any responsibility that cannot be limited by law.</p>

<h2>Privacy</h2>
<p>Our {$privacy} explains how we handle personal details.</p>

<h2>Law</h2>
<p>These terms follow the laws of India, and the courts of Tiruchirapalli, Tamil Nadu, handle disputes. If you are a consumer, you keep any protection that the law where you live gives you.</p>

<h2>Contact</h2>
<p>Questions about these terms: {$mail}.</p>
HTML,
];

include __DIR__ . '/includes/legal-page.php';
