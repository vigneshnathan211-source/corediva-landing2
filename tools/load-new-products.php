<?php
/**
 * Adds Billbook and Toolfab as products in every market. Safe to re-run:
 * page sections are only added where a product has none, so admin edits stay.
 *   php tools/load-new-products.php
 *
 * Billbook copy follows the app's real feature list; it is an Indian GST
 * product, so other markets say that and describe setup work instead of
 * claiming their tax rules are built in. Toolfab is the website built for
 * TOOLFAB Towers, offered as a base for other manufacturers.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$rows = [
    'billbook' => [
        'base' => ['Billbook', 'GST billing for shops and distributors: a fast counter, purchase bills, stock, party ledgers and payments in one app.', 'las la-receipt', 'Billing', 'Finance & Payments', 130],
        'h1'    => 'Billing, stock and ledgers for shops in %s.',
        'intro' => 'Make the bill, take the payment and see who still owes you, all in Billbook.',
        'meta'  => ['Billbook Billing Software %s | Corediva', 'Billbook is counter billing software by Corediva for businesses in %s: barcode billing, stock, purchase bills, party ledgers and payment tracking.'],
        'local' => [
            'sg' => 'Billbook was built around Indian GST. For Singapore we set the currency to SGD, set up the 9% GST rate and agree the invoice fields you need before rollout.',
            'ae' => 'Billbook was built around Indian GST. For the UAE we set the currency to dirhams, set up 5% VAT with TRN fields and agree the invoice layout with you before rollout.',
            'us' => 'Billbook was built around Indian GST. For the United States we set the currency to dollars and map the state and local sales tax rates you charge before rollout.',
            'uk' => 'Billbook was built around Indian GST. For the UK we set the currency to pounds, set up your VAT rates and VAT number fields, and agree the invoice layout before rollout.',
            'au' => 'Billbook was built around Indian GST. For Australia we set the currency to AUD, set up 10% GST with ABN fields and agree the tax-invoice layout before rollout.',
            'in' => 'Every bill carries your GSTIN, HSN codes and CGST, SGST or IGST by line, with a UPI QR code for the balance due. GSTR-1 and GSTR-3B summaries come from the same bills. No GSTIN yet? Billbook prints a Bill of Supply without tax.',
            'my' => 'Billbook was built around Indian GST. For Malaysia we set the currency to ringgit, set up your SST rates and agree the invoice fields you need before rollout.',
        ],
        'sections' => [
            ['feature_grid', 'What Billbook does', null, [
                ['icon' => 'las la-barcode', 'title' => 'Counter billing', 'text' => 'Scan or search items, hold a bill and start the next, all from the keyboard.'],
                ['icon' => 'las la-boxes', 'title' => 'Stock that follows the bill', 'text' => 'Sales, purchases, returns and godown transfers all move the same stock count.'],
                ['icon' => 'las la-address-book', 'title' => 'Party ledgers', 'text' => 'Each customer and supplier has a running balance, special prices and a printable statement.'],
                ['icon' => 'las la-file-invoice', 'title' => 'Every document', 'text' => 'Quotations, delivery challans, purchase orders, invoices, and credit and debit notes.'],
                ['icon' => 'las la-print', 'title' => 'Print or PDF', 'text' => 'Receipts for 58 mm and 80 mm thermal printers, and invoice PDFs to send.'],
                ['icon' => 'las la-chart-bar', 'title' => 'Reports', 'text' => 'Sales and purchase registers, overdue bills, item profit, stock summary and day book.'],
            ]],
            ['image_feature', 'Move in without retyping', '<p>Bring your customers, suppliers and items from a CSV file. Billbook previews the import, matches the columns and skips duplicates, so you can start billing with your own list.</p>', null, 'billbook-detail', 'Barcode scanner reading a small box at a shop counter'],
        ],
    ],
    'toolfab' => [
        'base' => ['Toolfab', 'A website platform for heavy manufacturers, first built for TOOLFAB Towers: products, plants, projects and enquiries in one place.', 'las la-industry', 'Manufacturing Website', 'CRM & Marketing', 140],
        'h1'    => 'A website platform for manufacturers in %s.',
        'intro' => 'We built Toolfab for TOOLFAB Towers, a wind-tower and steel fabrication company in Tiruchirapalli. The same base can carry your plants, products and projects.',
        'meta'  => ['Toolfab Manufacturing Website Platform %s | Corediva', 'Toolfab is a website platform by Corediva for manufacturers in %s, with product ranges, plant pages, projects, certifications and enquiry forms.'],
        'local' => [
            'sg' => 'For Singapore manufacturers we adapt the plant, product and certification pages to your range, and route each enquiry to the right engineer on SGT.',
            'ae' => 'For UAE fabricators the pages can be scoped in English and Arabic, with enquiries sent to your sales team by email or WhatsApp.',
            'us' => 'For US manufacturers we lay out capabilities, plants and certifications the way buyers and EPC contractors check them, with one clear route to an enquiry.',
            'uk' => 'For UK fabricators we present capabilities, standards and past projects in the order a buyer checks them, with consent handled on the enquiry form.',
            'au' => 'For Australian fabricators we set out capabilities, plants and projects for buyers who may be several states away and start with your website.',
            'in' => 'TOOLFAB Towers is based in Tiruchirapalli, the same city as our headquarters. We can visit your plant, plan the photography and build from what is on the floor.',
            'my' => 'For Malaysian manufacturers the pages can be scoped in English and Bahasa Malaysia, with enquiries routed to your sales team on Malaysian time.',
        ],
        'sections' => [
            ['feature_grid', 'What is in the platform', null, [
                ['icon' => 'las la-layer-group', 'title' => 'Product ranges', 'text' => 'A page for each product family with its details and photographs.'],
                ['icon' => 'las la-industry', 'title' => 'Plant pages', 'text' => 'What each site makes, its capabilities and where it is.'],
                ['icon' => 'las la-project-diagram', 'title' => 'Projects and clients', 'text' => 'Past work by sector, with client logos and milestones.'],
                ['icon' => 'las la-certificate', 'title' => 'Quality and certifications', 'text' => 'Certificates and quality steps set out for buyers to check.'],
                ['icon' => 'las la-film', 'title' => 'Film and scroll motion', 'text' => 'Video and scroll-led sequences that show how the product is made.'],
                ['icon' => 'las la-envelope-open-text', 'title' => 'Enquiries and careers', 'text' => 'A form for project enquiries and a careers page for hiring.'],
            ]],
            ['image_feature', 'Built around the shop floor', '<p>Buyers of fabricated steel judge the process as much as the product. Toolfab leads with cutting, rolling, welding and finishing, then connects them to the ranges you sell.</p>', null, 'toolfab-detail', 'Gas cutting a steel section with sparks in a fabrication shop'],
        ],
    ],
];

foreach ($rows as $slug => $r) {
    [$title, $short, $icon, $category, $group, $sort] = $r['base'];
    db_exec(
        'INSERT INTO products (slug, title, short_description, icon, category, group_label, is_featured, sort_order, is_active) VALUES (?,?,?,?,?,?,0,?,1)
         ON DUPLICATE KEY UPDATE title=VALUES(title), short_description=VALUES(short_description), icon=VALUES(icon), category=VALUES(category),
            group_label=VALUES(group_label), sort_order=VALUES(sort_order)',
        [$slug, $title, $short, $icon, $category, $group, $sort]
    );
    $pid = (int) db_value('SELECT id FROM products WHERE slug = ?', [$slug]);

    foreach (get_countries() as $c) {
        $cid = (int) $c['id'];
        $in  = country_in_sentence($c);
        db_exec(
            'INSERT INTO product_content (product_id, country_id, h1, intro, local_proof, meta_title, meta_description, is_published) VALUES (?,?,?,?,?,?,?,1)
             ON DUPLICATE KEY UPDATE h1=VALUES(h1), intro=VALUES(intro), local_proof=VALUES(local_proof), meta_title=VALUES(meta_title), meta_description=VALUES(meta_description)',
            [$pid, $cid, sprintf($r['h1'], $in), '<p>' . $r['intro'] . '</p>', '<p>' . $r['local'][$c['code']] . '</p>',
             sprintf($r['meta'][0], ['ae' => 'UAE', 'us' => 'USA', 'uk' => 'UK'][$c['code']] ?? $c['name']), sprintf($r['meta'][1], $in)]
        );
        if (db_value('SELECT COUNT(*) FROM product_page_sections WHERE product_id = ? AND country_id = ?', [$pid, $cid])) {
            continue;
        }
        foreach ($r['sections'] as $i => $s) {
            db_exec(
                'INSERT INTO product_page_sections (product_id, country_id, section_type, heading, body, items, media_url, media_alt, image_position, sort_order, is_published) VALUES (?,?,?,?,?,?,?,?,"right",?,1)',
                [$pid, $cid, $s[0], $s[1], $s[2], $s[3] ? json_encode($s[3], JSON_UNESCAPED_UNICODE) : null,
                 isset($s[4]) ? '/assets/imgs/products/' . $s[4] . '-3840.webp' : null, $s[5] ?? null, ($i + 1) * 10]
            );
        }
    }
    assert((int) db_value('SELECT COUNT(*) FROM product_content WHERE product_id = ?', [$pid]) === 7);
    assert((int) db_value('SELECT COUNT(*) FROM product_page_sections WHERE product_id = ?', [$pid]) >= 14);
    echo "$slug: 7 markets\n";
}
