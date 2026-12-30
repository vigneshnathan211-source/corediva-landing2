<?php
/**
 * Full copy for Connect ERP on the UAE site: page text, sections, questions
 * and a link from the UAE ERP service page. Safe to re-run: it replaces its
 * own sections and questions for this one product and country.
 *   php tools/load-erp-uae.php
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') { exit; }

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$pid = (int) db_value('SELECT id FROM products WHERE slug = ?', ['connect-erp']);
$cid = (int) db_value('SELECT id FROM countries WHERE code = ?', ['ae']);
$sid = (int) db_value('SELECT id FROM services WHERE slug = ?', ['erp-crm']);
if (!$pid || !$cid || !$sid) { fwrite(STDERR, "Product, country or service missing\n"); exit(1); }

// ---- Worked example: worked out here so the figures always agree -----
$aed    = static fn (float $n): string => 'AED ' . number_format($n, 2);
$goods  = 10000 * 3.6725;                      // USD 10,000 at the dirham peg
$freight = 3275.0;
$duty   = round(($goods + $freight) * 0.05, 2); // customs value includes freight and insurance
$landed = $goods + $freight + $duty;
$sales  = 100 * 120.0;
$cost   = round($landed / 500 * 100, 2);
$import = round($landed * 0.05, 2);             // import VAT is charged on value plus duty
$output = $sales * 0.05;
assert($landed === 42000.0 && $cost === 8400.0 && $import === 2100.0 && $output === 600.0);

$example = [
    ['title' => 'Buy in dollars', 'text' => 'You order 500 units from a supplier at USD 20 each.', 'rows' => [
        ['Supplier bill', 'USD 10,000.00'], ['AED per USD', '3.6725'], ['In your books', $aed($goods)],
    ]],
    ['title' => 'Add the cost of landing them', 'text' => 'Freight and duty join the price, so each unit carries its true cost.', 'rows' => [
        ['Goods', $aed($goods)], ['Freight, insurance', $aed($freight)], ['Duty, 5% of both', $aed($duty)], ['Total cost', $aed($landed)], ['Cost of one unit', $aed($landed / 500)],
    ]],
    ['title' => 'Sell in dirhams', 'text' => 'You sell 100 units at AED 120. The other 400 stay in stock at cost.', 'rows' => [
        ['Sale before VAT', $aed($sales)], ['Cost of goods sold', $aed($cost)], ['Gross profit', $aed($sales - $cost)],
    ]],
    ['title' => 'See both sides of the VAT', 'text' => 'Import VAT is 5% of the total cost. A VAT-registered importer usually declares and recovers it on the same return.', 'rows' => [
        ['VAT on sale, 5%', $aed($output)], ['Import VAT, 5%', $aed($import)], ['VAT recovered', '-' . $aed($import)], ['Net VAT to pay', $aed($output)],
    ]],
];

$sections = [
    ['feature_grid', 'What Connect ERP includes', ['subheading' => 'Stock, purchasing, finance and HR share one set of items, suppliers and accounts. Start with the modules you need and add the rest later.', 'items' => [
        ['icon' => 'las la-warehouse', 'title' => 'Stock and warehouses', 'text' => 'See what each warehouse holds and move stock between them. A purchase adds to the count and a sale takes from it.'],
        ['icon' => 'las la-shipping-fast', 'title' => 'Purchasing', 'text' => 'Order in one currency and sell in another. Freight and customs are added to the cost of the items they belong to.'],
        ['icon' => 'las la-file-invoice-dollar', 'title' => 'Finance and VAT', 'text' => 'Tax invoices with your TRN and VAT on each line, an AED ledger, and reminders for post-dated cheques.'],
        ['icon' => 'las la-id-card', 'title' => 'HR', 'text' => 'Employee records and leave are kept in the same system, so you do not run a separate tool for a small team.'],
        ['icon' => 'las la-check-double', 'title' => 'Approvals', 'text' => 'Set limits by amount, so a large purchase or discount waits for a manager before it goes through.'],
        ['icon' => 'las la-building', 'title' => 'Several companies', 'text' => 'Mainland and free zone companies keep separate books and TRNs, with one combined report for the owner.'],
    ]]],
    ['worked_example', 'One shipment, from supplier bill to VAT return', [
        'subheading' => 'This is what the system keeps track of when a Dubai trader imports goods and sells some of them.',
        'items' => $example,
        'body' => '<p>Example figures only. It assumes a VAT-registered importer who can recover import VAT in full. Duty and VAT depend on your goods and registration, so check yours with your tax adviser.</p>',
    ]],
    ['process_steps', 'How you move to Connect ERP', ['items' => [
        ['title' => 'List what you run today', 'text' => 'Tell us your trade licences, TRNs, warehouses and currencies, and which spreadsheets or software you want to replace.'],
        ['title' => 'Check your own data', 'text' => 'We load your items, customers, suppliers and opening balances into a test copy. Your team checks it before anything goes live.'],
        ['title' => 'Go live and close a month', 'text' => 'Your staff start using it, and we stay with your accountant through the first month end and VAT return.'],
    ]]],
    ['image_feature', 'Prepare for e-invoicing before your date', [
        'body' => '<p>UAE e-invoicing applies from 1 January 2027 for businesses with revenue of AED 50 million or more, and from 1 July 2027 for the rest. You send invoices through an accredited provider that you choose.</p>'
            . '<p>We get the customer records and tax fields in Connect ERP ready, then connect it to that provider. Corediva is not an accredited provider itself.</p>'
            . '<p><a class="cd-prose-link" href="/ae/blog/uae-e-invoicing-2027/">Read the UAE e-invoicing dates and checklist</a></p>',
        'media_url' => '/assets/imgs/global/warehouse-aisle-3840.webp',
        'media_alt' => 'Long aisle between tall racks of boxed goods in a warehouse',
    ]],
    ['deliverables', 'What your quote depends on', ['items' => [
        'How many people will use it, and in which roles',
        'How many companies, trade licences and warehouses you run',
        'Which modules you start with',
        'How much old data needs cleaning before it is loaded',
        'What it has to connect to, such as your website, bank files or e-invoicing provider',
    ]]],
    ['faq', 'Questions UAE companies ask about ERP software', []],
];

$faqs = [
    ['Is Connect ERP suitable for a small trading company?', 'Yes, if you hold stock and buy or sell on credit. You can start with stock, purchasing and finance. If you only send a few invoices a month, our UAE invoicing software is a simpler choice.'],
    ['Can it keep separate books for each trade licence?', 'Yes. Each company keeps its own books, TRN and invoice numbers, and the owner can see a combined report.'],
    ['Does it handle VAT in the UAE?', 'It records VAT by line on sales and purchases and keeps your TRN on tax invoices. Your accountant uses those records to prepare the VAT return. We do not file returns or give tax advice.'],
    ['Can invoices be printed in Arabic?', 'Yes. Customer documents can be printed in English and Arabic. We agree which screens need Arabic before we start.'],
    ['What is the difference between Connect ERP and a custom ERP?', 'Connect ERP starts from ready-made modules that we set up for you. A custom ERP is designed around your process from the beginning. If the modules cover most of your work, start with Connect ERP.'],
];

db()->beginTransaction();

db_exec(
    'INSERT INTO product_content (product_id, country_id, h1, intro, local_proof, meta_title, meta_description, is_published) VALUES (?,?,?,?,?,?,?,1)
     ON DUPLICATE KEY UPDATE h1=VALUES(h1), intro=VALUES(intro), local_proof=VALUES(local_proof), meta_title=VALUES(meta_title), meta_description=VALUES(meta_description)',
    [$pid, $cid,
     'ERP software for UAE trading and distribution companies.',
     '<p>Stock, purchasing, finance and HR in one system, with VAT recorded as you buy and sell.</p>',
     '<p>Many UAE traders buy in dollars, sell in dirhams and hold stock in more than one emirate. When each part lives in its own spreadsheet, nobody is sure what an item really cost or how much is left.</p>'
        . '<p>Connect ERP keeps the purchase, the stock and the sale in one record. If your process needs more than ready-made modules, see our <a href="/ae/services/erp-crm-uae/">custom ERP and CRM service</a>. If you only send a few invoices a month, our <a href="/ae/products/invoice-uae/">UAE invoicing software</a> is simpler.</p>',
     'ERP Software UAE for Trading Companies | Corediva',
     'ERP software for UAE trading and distribution companies: stock across warehouses, purchases in other currencies, landed cost, VAT by line and HR.']
);

db_exec('DELETE FROM product_page_sections WHERE product_id = ? AND country_id = ?', [$pid, $cid]);
foreach ($sections as $i => [$type, $heading, $s]) {
    db_exec(
        'INSERT INTO product_page_sections (product_id, country_id, section_type, heading, subheading, body, items, media_url, media_alt, image_position, sort_order, is_published) VALUES (?,?,?,?,?,?,?,?,?,"right",?,1)',
        [$pid, $cid, $type, $heading, $s['subheading'] ?? null, $s['body'] ?? null,
         isset($s['items']) ? json_encode($s['items'], JSON_UNESCAPED_UNICODE) : null,
         $s['media_url'] ?? null, $s['media_alt'] ?? null, ($i + 1) * 10]
    );
}

db_exec('DELETE FROM faqs WHERE page_type = "product" AND reference_id = ? AND country_id = ?', [$pid, $cid]);
foreach ($faqs as $i => [$q, $a]) {
    db_exec('INSERT INTO faqs (page_type, reference_id, country_id, question, answer, sort_order, is_active) VALUES ("product", ?, ?, ?, ?, ?, 1)', [$pid, $cid, $q, $a, ($i + 1) * 10]);
}

// Link here from the UAE ERP service page, once.
db_exec(
    'UPDATE service_content SET compliance_note = CONCAT(COALESCE(compliance_note, ""), ?) WHERE service_id = ? AND country_id = ? AND region_id = 0 AND COALESCE(compliance_note, "") NOT LIKE "%connect-erp-uae%"',
    ['<p>Want to start from ready-made modules? See <a href="/ae/products/connect-erp-uae/">Connect ERP, our ERP software for the UAE</a>.</p>', $sid, $cid]
);

db()->commit();

assert((int) db_value('SELECT COUNT(*) FROM product_page_sections WHERE product_id = ? AND country_id = ?', [$pid, $cid]) === count($sections));
echo "Connect ERP UAE page loaded\n";
