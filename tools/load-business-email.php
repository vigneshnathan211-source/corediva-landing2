<?php
/**
 * Adds the "Business Email Setup" service under IT & Cloud in every market
 * this site serves itself. Safe to re-run: page sections and FAQs are only
 * added where the service has none, so admin edits stay.
 *   php tools/load-business-email.php
 *
 * It is kept apart from microsoft-365 on purpose. This page is about getting
 * mail working on your own domain, whichever provider you choose; that one is
 * about running a Microsoft 365 tenant. The base text of microsoft-365 is
 * reworded below so the two pages do not compete for the same search.
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$slug = 'business-email-setup';

db_exec(
    'INSERT INTO services (slug, title, short_description, icon, category, sort_order, is_active) VALUES (?,?,?,?,?,?,1)
     ON DUPLICATE KEY UPDATE slug = VALUES(slug)',
    [$slug, 'Business Email Setup',
     'Email on your own domain with Google Workspace, Microsoft 365 or Zoho Mail: mailboxes, migration, and SPF, DKIM and DMARC.',
     'las la-at', 'IT & Cloud', 35]
);
db_exec(
    'UPDATE services SET short_description = ? WHERE slug = "microsoft-365" AND short_description LIKE "Professional business email setup%"',
    ['Microsoft 365 and Google Workspace for teams: Teams, SharePoint, shared drives, user accounts and access policies.']
);
db_exec(
    'UPDATE service_content sc JOIN services s ON s.id = sc.service_id JOIN countries c ON c.id = sc.country_id
        SET sc.h1 = ?, sc.meta_description = ?
      WHERE s.slug = "microsoft-365" AND c.code = "us" AND sc.region_id = 0 AND sc.h1 LIKE "Business email and Microsoft 365%"',
    ['Microsoft 365 and Workspace, set up and secured for US teams.',
     'Microsoft 365 and Google Workspace setup for US businesses: Teams, SharePoint, user accounts, access policies and security hardening.']
);
$sid = (int) db_value('SELECT id FROM services WHERE slug = ?', [$slug]);

// h1, intro, how it works locally, local rule, meta title, meta description, local FAQ.
$markets = [
    'ae' => [
        'Business email on your own domain, ready for UAE clients.',
        'We set up name@yourcompany.ae or .com for your team, move your old mail across, and configure the records that help your quotes reach the inbox.',
        'We plan the switch for the Saturday and Sunday weekend, so staff open working mailboxes on Monday. If you run a mainland and a free-zone company, both domains can sit in one account with separate addresses and signatures.',
        'Signatures can be set in English and Arabic, with your trade licence name and TRN where you want them shown.',
        'Business Email Setup UAE | Corediva',
        'Business email setup in the UAE on your .ae or .com domain. Google Workspace, Microsoft 365 or Zoho Mail, with migration, SPF, DKIM and DMARC.',
        ['Can one account cover our mainland and free-zone companies?', 'Yes. Both domains can run from one admin account, with separate addresses, signatures and shared inboxes for each company.'],
    ],
    'us' => [
        'Business email on your own domain, set up for US teams.',
        'We create mailboxes on your company domain, move your existing mail, and set the sending records so your proposals and invoices reach the inbox.',
        'Teams spread over several time zones are moved in groups, so nobody loses mail during their working day. Everyone gets short setup steps for their phone and laptop.',
        'If you also send marketing email, we keep it on a separate subdomain and add the postal address and opt-out link that the CAN-SPAM Act requires.',
        'Business Email Setup USA | Corediva',
        'Business email setup for US companies on your own domain. Google Workspace, Microsoft 365 or Zoho Mail, with migration, SPF, DKIM and DMARC.',
        ['Can you move a remote team without downtime?', 'We plan for none. New mailboxes are built and filled first while the old ones keep working. We then switch delivery and copy across anything that arrived late.'],
    ],
    'uk' => [
        'Business email on your own domain, done properly for UK firms.',
        'We set up mailboxes on your .co.uk or .com domain, bring your old mail with you, and configure the records that make it harder for others to send as you.',
        'We make the switch outside UK office hours and check each mailbox the next morning. Shared addresses such as accounts@ and info@ go to the right people from day one.',
        'UK limited companies must show their registered name, number and office address on business emails. We build that into one signature for the whole team.',
        'Business Email Setup UK | Corediva',
        'Business email setup for UK companies on your .co.uk or .com domain. Google Workspace, Microsoft 365 or Zoho Mail, with migration and DMARC.',
        ['What has to appear in a UK limited company email signature?', 'Your registered company name, company number, place of registration and registered office address. We add these to a shared signature so every email carries them.'],
    ],
    'au' => [
        'Business email on your own domain for Australian companies.',
        'We set up mailboxes on your .com.au or .com domain, move your old mail across, and configure the records that help quotes and tax invoices reach the inbox.',
        'We work the switch around your state\'s business hours, so a Perth office is not cut off by a Sydney schedule. Each mailbox is checked before the old service is closed.',
        'Marketing email in Australia needs consent, clear sender details and a working unsubscribe link under the Spam Act 2003. We keep bulk mail apart from your day-to-day addresses.',
        'Business Email Setup Australia | Corediva',
        'Business email setup for Australian companies on your .com.au domain. Google Workspace, Microsoft 365 or Zoho Mail, with migration and DMARC.',
        ['Do we need an ABN to use a .com.au email address?', 'A .com.au domain needs an Australian presence, and an ABN or ACN is the usual proof. If you already own the domain, we only need access to its DNS settings.'],
    ],
    'in' => [
        'Business email on your own domain for Indian companies.',
        'Move from a shared Gmail address to name@yourcompany.in or .com. We create the mailboxes, bring your old mail and set the records that help keep your quotations out of spam.',
        'Our Trichy and Coimbatore teams can set up staff laptops and phones in person, or we do it remotely anywhere in India. We compare Google Workspace, Microsoft 365 and Zoho Mail on price per mailbox before you choose.',
        'Signatures can carry your company name, CIN and GSTIN, and your setup invoice shows GST so you can claim input credit where it applies.',
        'Business Email Setup India | Corediva',
        'Business email setup in India on your own .in or .com domain. Google Workspace, Microsoft 365 or Zoho Mail, with migration, SPF, DKIM and DMARC.',
        ['Can you set up email at our office?', 'Yes, we can visit offices in and around Trichy and Coimbatore. For other cities in India we set up each laptop and phone over a remote session.'],
    ],
    'my' => [
        'Business email on your own domain for Malaysian companies.',
        'We set up mailboxes on your .com.my or .com domain, move your old mail, and configure the records that help your quotations reach the inbox.',
        'Work is scheduled around Malaysian business hours, including states with a different weekend. Staff guides can be prepared in English and Bahasa Malaysia.',
        'We agree who can open shared mailboxes and how long mail is kept, so your setup supports your duties under the Personal Data Protection Act 2010.',
        'Business Email Setup Malaysia | Corediva',
        'Business email setup in Malaysia on your .com.my or .com domain. Google Workspace, Microsoft 365 or Zoho Mail, with migration and DMARC.',
        ['Do we need to register a company to get a .com.my address?', 'Yes, .com.my domains are for organisations registered in Malaysia. If you do not have one yet, a .com domain works the same way for email.'],
    ],
];

$faqs = [
    ['Which is better for us: Google Workspace, Microsoft 365 or Zoho Mail?', 'Google Workspace suits teams that work in a browser and share documents. Microsoft 365 suits teams that live in Outlook, Word and Excel. Zoho Mail suits small teams that mainly need mailboxes. We compare the current prices for your team size before you decide.'],
    ['Will we lose our old emails?', 'No old mailbox is closed until its mail has been copied and checked. We compare message counts for each mailbox, then ask you to confirm before anything is switched off.'],
    ['How long does the setup take?', 'It depends on how many mailboxes you have and how much old mail needs moving. DNS changes can take up to 48 hours to reach every mail server. We give you a date with the quote.'],
    ['Why do our emails go to spam?', 'A common cause is missing or wrong SPF, DKIM and DMARC records, which mail services use to check that a message really came from you. We fix those first. List quality and message content also matter, so no provider can promise that every email lands in the inbox.'],
    ['Do we have to change our website or hosting?', 'No. Email and website use separate DNS records, so your site stays where it is while your mail moves.'],
];

foreach (get_countries() as $c) {
    if (!isset($markets[$c['code']])) {
        continue; // Singapore is served by its own site
    }
    [$h1, $intro, $local, $rule, $mt, $md, $localFaq] = $markets[$c['code']];
    $cid = (int) $c['id'];
    $m365 = '/' . $c['code'] . '/services/microsoft-365-' . $c['slug_suffix'] . '/';

    db_exec(
        'INSERT INTO service_content (service_id, country_id, region_id, h1, intro, local_proof, compliance_note, cta_text, meta_title, meta_description, is_published)
         VALUES (?,?,0,?,?,?,?,"Get a business email quote",?,?,1)
         ON DUPLICATE KEY UPDATE service_id = VALUES(service_id)',
        [$sid, $cid, $h1, "<p>$intro</p>", "<p>$local</p>", "<p>$rule</p>", $mt, $md]
    );

    $sections = [
        ['feature_grid', 'What we set up', 'Everything between buying a domain and sending the first quote from it.', null, [
            ['icon' => 'las la-at', 'title' => 'Mailboxes on your domain', 'text' => 'Named addresses for staff, plus shared ones such as sales@ and accounts@.'],
            ['icon' => 'las la-exchange-alt', 'title' => 'Mail migration', 'text' => 'Old messages, folders, contacts and calendars copied from your current provider.'],
            ['icon' => 'las la-shield-alt', 'title' => 'SPF, DKIM and DMARC', 'text' => 'The three records that show a message is really from you and make spoofing harder.'],
            ['icon' => 'las la-mobile', 'title' => 'Phones and laptops', 'text' => 'Outlook, Gmail and phone mail apps connected for each person.'],
            ['icon' => 'las la-signature', 'title' => 'One company signature', 'text' => 'The same logo, contact details and legal text on every email.'],
            ['icon' => 'las la-user-lock', 'title' => 'Sign-in protection', 'text' => 'Two-step sign-in, recovery contacts, and a clear way to close accounts when people leave.'],
        ]],
        ['rich_text', 'Google Workspace, Microsoft 365 or Zoho Mail?', null,
            '<p>All three give you email on your own domain. The right one depends on how your team works.</p>'
            . '<ul><li><strong>Google Workspace</strong> fits teams that work in a browser and share documents all day.</li>'
            . '<li><strong>Microsoft 365</strong> fits teams that rely on Outlook, Word and Excel. See our <a href="' . $m365 . '">Microsoft 365 and Workspace service</a> for Teams and SharePoint.</li>'
            . '<li><strong>Zoho Mail</strong> fits small teams that mainly need mailboxes and want to keep the monthly cost down.</li></ul>'
            . '<p>You pay the provider for each mailbox. We quote the setup and migration as a separate fixed price.</p>', null],
        ['image_feature', 'Your old mailbox stays on until the new one is checked', null,
            '<p>We build the new mailboxes first and copy your mail while the old service keeps running. Then we switch delivery, compare message counts, and pick up anything that arrived in between.</p>', null],
        ['process_steps', 'How the setup runs', null, null, [
            ['title' => 'Check', 'text' => 'We review your domain, DNS records, current mailboxes and who needs access to what.'],
            ['title' => 'Build and copy', 'text' => 'Mailboxes, shared addresses and security records go in, and old mail is copied across.'],
            ['title' => 'Switch and support', 'text' => 'We move delivery at an agreed time, test sending and receiving, and help staff sign in.'],
        ]],
        ['deliverables', 'What is included', null, null, [
            'Mailboxes and shared addresses on your own domain',
            'Old mail moved and message counts checked',
            'SPF, DKIM and DMARC records set and tested',
            'Two-step sign-in and a company signature for each user',
            'A handover note listing accounts, records and renewal dates',
        ]],
        ['cta_banner', 'Need email on your own domain?', null,
            '<p>Tell us your domain and how many mailboxes you need. We reply within ' . esc(setting('response_time_hours', '4')) . ' hours on business days.</p>', null],
        ['faq', 'Business email questions', null, null, null],
    ];

    if (!db_value('SELECT COUNT(*) FROM service_page_sections WHERE service_id = ? AND country_id = ?', [$sid, $cid])) {
        foreach ($sections as $i => [$type, $heading, $sub, $body, $items]) {
            $img = $type === 'image_feature';
            $cta = $type === 'cta_banner';
            db_exec(
                'INSERT INTO service_page_sections (service_id, country_id, region_id, section_type, heading, subheading, body, items, media_url, media_alt, image_position, cta_label, cta_url, sort_order, is_published)
                 VALUES (?,?,0,?,?,?,?,?,?,?,"left",?,?,?,1)',
                [$sid, $cid, $type, $heading, $sub, $body, $items ? json_encode($items, JSON_UNESCAPED_UNICODE) : null,
                 $img ? "/assets/imgs/features/$slug-3840.webp" : null, $img ? 'Checking messages on a laptop and a phone' : null,
                 $cta ? 'Request a Quote' : null, $cta ? '#rfq-form' : null, ($i + 1) * 10]
            );
        }
    }

    if (!db_value('SELECT COUNT(*) FROM faqs WHERE page_type = "service" AND reference_id = ? AND country_id = ?', [$sid, $cid])) {
        foreach ([...$faqs, $localFaq] as $i => [$q, $a]) {
            db_exec('INSERT INTO faqs (page_type, reference_id, country_id, question, answer, sort_order, is_active) VALUES ("service",?,?,?,?,?,1)', [$sid, $cid, $q, $a, ($i + 1) * 10]);
        }
    }
}

$got = (int) db_value('SELECT COUNT(*) FROM service_content WHERE service_id = ?', [$sid]);
if ($got < count($markets)) {
    fwrite(STDERR, "service_content: expected " . count($markets) . " rows, found $got\n");
    exit(1);
}
echo "$slug: $got markets ready\n";
