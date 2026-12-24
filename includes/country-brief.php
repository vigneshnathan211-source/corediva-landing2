<?php
/**
 * "At a glance" block for a country home: one direct, quotable answer to
 * "who is Corediva in <country>", then the local rules a build has to fit.
 *
 * Written for generative engines as much as for people: self-contained
 * sentences, named regulations, and a real table, because answer engines lift
 * whole passages and rows. Facts here are statutory or already published
 * elsewhere on this site. Nothing claims a certification or a local office
 * that doesn't exist (see render_schema_localbusiness()).
 *
 * Expects $country in scope.
 */

declare(strict_types=1);

const COUNTRY_BRIEFS = [
    'sg' => [
        'answer' => 'Corediva Tech Solutions builds ERP and CRM systems, WhatsApp and AI chatbots, websites, mobile apps and cloud infrastructure for businesses in Singapore. Work is delivered remotely from our headquarters in Tiruchirapalli, India, on Singapore time, and priced in Singapore dollars.',
        'rows'   => [
            ['Tax and invoicing', 'GST-itemised invoices, with records structured so they can feed InvoiceNow, the national Peppol e-invoicing network.'],
            ['Data protection', 'Consent capture, retention rules and access limits planned around the Personal Data Protection Act (PDPA).'],
            ['Payments', 'PayNow and card payments connected through your chosen gateway.'],
            ['Working hours', 'Meetings and support on SGT (UTC+8).'],
            ['How customers reach you', 'WhatsApp first, wired into your CRM so after-hours enquiries still get a reply.'],
        ],
        'window' => ['Built for the pace of Singapore.', 'Orders, enquiries and stock move all day here. We connect the systems behind them so your team works from one set of numbers.', 'imgs/global/port-dusk-3840.webp', 'Container port cranes at dusk with the yard lights on'],
    ],
    'ae' => [
        'answer' => 'Corediva Tech Solutions builds ERP and CRM systems, WhatsApp and AI chatbots, websites, mobile apps and cloud infrastructure for businesses in the UAE. A company representative in the UAE coordinates locally, and our engineers deliver from Tiruchirapalli, India, priced in dirhams.',
        'rows'   => [
            ['Tax and invoicing', '5% VAT itemised by line with TRN fields, and records structured for the Federal Tax Authority and the national e-invoicing programme.'],
            ['Data protection', 'Consent, retention and access rules planned around the UAE Personal Data Protection Law (Federal Decree-Law No. 45 of 2021).'],
            ['Languages', 'Interfaces and documents can be scoped in English and Arabic, including right-to-left layouts.'],
            ['Working hours', 'Meetings and support on Gulf Standard Time (UTC+4), Monday to Friday.'],
            ['How customers reach you', 'WhatsApp first, wired into your CRM so every enquiry has an owner.'],
        ],
        'window' => ['Systems that keep trade moving.', 'From the quote to the VAT return, the same record follows the job. No re-keying between sales, stock and accounts.', 'imgs/global/port-dusk-3840.webp', 'Container port cranes at dusk with the yard lights on'],
    ],
    'us' => [
        'answer' => 'Corediva Tech Solutions builds ERP and CRM systems, AI chatbots, websites, mobile apps and cloud infrastructure for businesses in the United States. Work is delivered remotely from Tiruchirapalli, India, with meeting hours that overlap US time zones, and priced in US dollars.',
        'rows'   => [
            ['Tax and invoicing', 'State and local sales tax itemised by line, because there is no single national rate to design around.'],
            ['Data protection', 'Data collection, deletion and opt-out flows planned around state privacy laws such as the CCPA in California.'],
            ['Payments', 'Card and ACH payments connected through your chosen gateway.'],
            ['Working hours', 'Meetings scheduled to overlap Eastern through Pacific time.'],
            ['Local page', 'Texas businesses have a dedicated page covering Austin, Dallas and Houston.'],
        ],
        'window' => ['Infrastructure that scales by the state.', 'Sell into one state or all fifty. Tax, stock and customer records stay in one system while the rules around them change.', 'imgs/global/server-cabling-3840.webp', 'Network cabling and status lights in a data centre'],
    ],
    'uk' => [
        'answer' => 'Corediva Tech Solutions builds ERP and CRM systems, AI chatbots, websites, mobile apps and cloud infrastructure for businesses in the United Kingdom. A company representative in the UK coordinates locally, and our engineers deliver from Tiruchirapalli, India, priced in pounds sterling.',
        'rows'   => [
            ['Tax and invoicing', "VAT itemised by line, with digital records structured for HMRC's Making Tax Digital."],
            ['Data protection', 'Consent, retention and access rules planned around UK GDPR and the Data Protection Act 2018.'],
            ['Payments', 'Card payments and Direct Debit connected through your chosen gateway.'],
            ['Working hours', 'Meetings and support on GMT and BST.'],
            ['Hosting', 'Workloads can be placed in UK or EU cloud regions, agreed during scoping.'],
        ],
        'window' => ['One team behind every system.', 'The engineer who scopes your project is the one who ships it, and the one who answers when something needs changing.', 'imgs/global/engineering-team-3840.webp', 'Corediva engineers working at their desks'],
    ],
    'au' => [
        'answer' => 'Corediva Tech Solutions builds ERP and CRM systems, AI chatbots, websites, mobile apps and cloud infrastructure for businesses in Australia. Work is delivered remotely from Tiruchirapalli, India, with hours that span AEST through AWST, and priced in Australian dollars.',
        'rows'   => [
            ['Tax and invoicing', 'ABN fields and 10% GST itemised by line, with records structured for BAS reporting.'],
            ['Data protection', 'Collection notices, retention and access rules planned around the Privacy Act 1988 and the Australian Privacy Principles.'],
            ['Payments', 'Card and PayID payments connected through your chosen gateway.'],
            ['Working hours', 'Meetings and support from AEST through AWST.'],
            ['Hosting', 'Workloads can be placed in Australian cloud regions, agreed during scoping.'],
        ],
        'window' => ['Coast to coast, on one system.', 'Sites, warehouses and field teams in different time zones, all reading the same stock, jobs and invoices.', 'imgs/global/warehouse-aisle-3840.webp', 'Warehouse aisle with racking stacked to the ceiling'],
    ],
    'in' => [
        'answer' => 'Corediva Tech Solutions is headquartered in Tiruchirapalli, Tamil Nadu, with a representative in Coimbatore. We build ERP and CRM systems, WhatsApp and AI chatbots, websites, mobile apps and cloud infrastructure for businesses across India, priced in rupees.',
        'rows'   => [
            ['Tax and invoicing', 'GST invoices with HSN and SAC codes and CGST, SGST and IGST splits, structured for the e-invoicing portal.'],
            ['Data protection', 'Consent notices, retention and access rules planned around the Digital Personal Data Protection Act, 2023.'],
            ['Payments', 'UPI, cards and net banking connected through your chosen gateway.'],
            ['Working hours', 'Meetings and support on IST (UTC+5:30), in person around Trichy and Coimbatore.'],
            ['How customers reach you', 'WhatsApp first, wired into your CRM so every enquiry has an owner.'],
        ],
        'window' => ['Built here, supported here.', 'Our engineers sit in Trichy. Clients in Tamil Nadu can meet the people writing the code, not only join a call.', 'imgs/global/engineering-team-3840.webp', 'Corediva engineers working at their desks'],
    ],
    'my' => [
        'answer' => 'Corediva Tech Solutions builds ERP and CRM systems, WhatsApp and AI chatbots, websites, mobile apps and cloud infrastructure for businesses in Malaysia. Work is delivered remotely from Tiruchirapalli, India, on Malaysian time, and priced in ringgit.',
        'rows'   => [
            ['Tax and invoicing', "SST itemised by line, with records structured for LHDN's MyInvois e-Invoicing system."],
            ['Data protection', 'Consent, retention and access rules planned around the Personal Data Protection Act 2010.'],
            ['Payments', 'FPX, DuitNow and card payments connected through your chosen gateway.'],
            ['Working hours', 'Meetings and support on MYT (UTC+8).'],
            ['How customers reach you', 'WhatsApp first, wired into your CRM so after-hours enquiries still get a reply.'],
        ],
        'window' => ['Ready for e-Invoicing, not catching up.', 'Invoices, stock and payments share one record, so submitting to LHDN is a step in the workflow and not a month-end project.', 'imgs/global/warehouse-aisle-3840.webp', 'Warehouse aisle with racking stacked to the ceiling'],
    ],
];

$brief = COUNTRY_BRIEFS[$country['code']] ?? null;
if ($brief === null) {
    return;
}
$window = array_combine(['heading', 'text', 'image', 'alt'], $brief['window']);
?>
    <section class="cd-brief" id="at-a-glance">
        <div class="custom-container">
            <div class="cd-brief-grid">
                <div class="cd-brief-answer">
                    <h2 class="section-title">What does Corediva do in <?= esc(country_in_sentence($country)) ?>?</h2>
                    <p><?= esc($brief['answer']) ?></p>
                    <p>We reply to new enquiries within <?= esc(setting('response_time_hours', '4')) ?> hours on business days.
<?php if ($country['code'] === 'us'): ?>
                       <a href="<?= esc(url('us/texas/')) ?>">See the Texas page</a>.
<?php endif; ?>
                    </p>
                </div>
                <table class="cd-brief-table">
                    <caption>What we plan for on a <?= esc($country['name']) ?> build</caption>
                    <tbody>
<?php foreach ($brief['rows'] as [$rowLabel, $rowText]): ?>
                        <tr><th scope="row"><?= esc($rowLabel) ?></th><td><?= esc($rowText) ?></td></tr>
<?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
<?php include __DIR__ . '/scroll-window.php'; ?>
