<?php
/**
 * Adds the Site Attendance product in every market, trial questions for the
 * two subscription products, and the Our Works menu entry. Safe to re-run:
 * page sections and questions are only added where there are none.
 *   php tools/load-works-content.php
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') { exit; }

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

db_exec(
    'INSERT INTO products (slug, title, short_description, icon, category, group_label, is_featured, sort_order, is_active) VALUES (?,?,?,?,?,?,0,?,1)
     ON DUPLICATE KEY UPDATE title=VALUES(title), short_description=VALUES(short_description), icon=VALUES(icon), category=VALUES(category), group_label=VALUES(group_label), sort_order=VALUES(sort_order)',
    ['site-attendance', 'Site Attendance', 'Attendance and salary for site teams: phone punch-in with a GPS and face check, timesheets, overtime and labour cost by site.', 'las la-hard-hat', 'Workforce', 'ERP & HR', 135]
);
$pid = (int) db_value('SELECT id FROM products WHERE slug = ?', ['site-attendance']);

$local = [
    'sg' => 'Overtime and public holiday rules are set up for your contracts, and salary is worked out in Singapore dollars.',
    'ae' => 'Set the working week, the summer midday break and overtime rules for each site. Approved salaries can be exported in a layout your bank or exchange house accepts for the Wages Protection System; we agree the file with you during setup.',
    'us' => 'Overtime rules differ by state, so we set them for each site and pay in dollars. Some states, Illinois among them, need written consent before you collect face data. The face check can be switched off for any site, leaving the GPS check.',
    'uk' => 'Face data is special category data under UK GDPR, so workers must have a real alternative. You can switch the face check off for a person or a site and use the GPS check alone. Hours export for your payroll software to handle PAYE.',
    'au' => 'Penalty rates and overtime follow the award you work under, set up for each trade. Hours export in dollars for your payroll software, with time zones handled for sites in different states.',
    'in' => 'Set daily or monthly wages, overtime and allowances for each worker in rupees. PF and ESI rates are entered during setup and checked with your accountant. We can visit sites near Trichy and Coimbatore to set the boundaries with you.',
    'my' => 'Overtime, rest day and public holiday rates are set for each worker in ringgit. EPF, SOCSO and EIS rates are entered during setup and checked with your payroll adviser.',
];
$sections = [
    ['feature_grid', 'What Site Attendance does', [
        ['icon' => 'las la-map-marker-alt', 'title' => 'Punch in at the site', 'text' => 'The phone must be inside the boundary you draw for each site.'],
        ['icon' => 'las la-user-check', 'title' => 'Face check', 'text' => 'The system compares the face with the registered worker, so nobody can punch in for a friend.'],
        ['icon' => 'las la-calendar-check', 'title' => 'Timesheets', 'text' => 'Punches become timesheets. A supervisor checks and approves them.'],
        ['icon' => 'las la-money-check-alt', 'title' => 'Salary', 'text' => 'Days, overtime and allowances become pay, and each worker gets a payslip on their phone.'],
        ['icon' => 'las la-chart-pie', 'title' => 'Cost by site', 'text' => 'Labour, materials and expenses are added up for each site against its budget.'],
        ['icon' => 'las la-file-alt', 'title' => 'Leave and requests', 'text' => 'Workers ask for leave or a correction, and the right person approves it.'],
    ]],
    ['process_steps', 'What setup looks like', [
        ['title' => 'Add your people', 'text' => 'Import workers from a spreadsheet and assign each one to a site.'],
        ['title' => 'Draw your sites', 'text' => 'Mark each site on the map and set its working hours.'],
        ['title' => 'Run one pay period', 'text' => 'Compare the first salary run with your current method before you switch.'],
    ]],
    ['faq', 'Questions about Site Attendance', null],
];
foreach (get_countries() as $c) {
    $cid = (int) $c['id'];
    $in  = country_in_sentence($c);
    $short = ['ae' => 'UAE', 'us' => 'USA', 'uk' => 'UK'][$c['code']] ?? $c['name'];
    db_exec(
        'INSERT INTO product_content (product_id, country_id, h1, intro, local_proof, meta_title, meta_description, is_published) VALUES (?,?,?,?,?,?,?,1)
         ON DUPLICATE KEY UPDATE h1=VALUES(h1), intro=VALUES(intro), local_proof=VALUES(local_proof), meta_title=VALUES(meta_title), meta_description=VALUES(meta_description)',
        [$pid, $cid, "Attendance and salary for site teams in $in.", '<p>Know who is on site, and pay for the hours they worked.</p>', '<p>' . $local[$c['code']] . '</p>',
         "Site Attendance App $short, GPS and Face Check | Corediva", "Phone attendance for construction and site teams in $in with a GPS and face check, timesheets, overtime and salary. Free to try for 15 days."]
    );
    if (!db_value('SELECT COUNT(*) FROM product_page_sections WHERE product_id = ? AND country_id = ?', [$pid, $cid])) {
        foreach ($sections as $i => [$type, $heading, $items]) {
            db_exec(
                'INSERT INTO product_page_sections (product_id, country_id, section_type, heading, items, image_position, sort_order, is_published) VALUES (?,?,?,?,?,"right",?,1)',
                [$pid, $cid, $type, $heading, $items ? json_encode($items, JSON_UNESCAPED_UNICODE) : null, ($i + 1) * 10]
            );
        }
    }
}

// Trial questions, shown in every market.
$trial = [
    ['What happens after the 15 days?', 'You choose. Subscribe and keep working with the same data, or do nothing and the trial account closes. We never charge you automatically, because we do not take a card.'],
    ['When does the free trial start?', 'On the day we send your login, not the day you fill in the form.'],
    ['Can I keep the data I enter during the trial?', 'Yes. If you subscribe, it stays in your account. If you do not, ask us for an export before we delete it, within 30 days of the trial ending.'],
];
$own = [
    'billbook' => [
        ['Does Billbook work without a GSTIN?', 'Yes. Without a GSTIN it prints a Bill of Supply with no tax lines. You can add the GSTIN later.'],
        ['Can I bring in my customers and items?', 'Yes. Upload a CSV file. Billbook shows you a preview, matches the columns and skips duplicates.'],
    ],
    'site-attendance' => [
        ['What if a worker has no smartphone?', 'A supervisor can record that worker, and the record shows who entered it.'],
        ['What if the face check fails?', 'The punch is refused and saved with the reason, so a supervisor can look at it and correct the record.'],
    ],
];
foreach ($own as $slug => $faqs) {
    $id = (int) db_value('SELECT id FROM products WHERE slug = ?', [$slug]);
    if (!$id) { continue; }
    foreach (array_merge($trial, $faqs) as $i => [$q, $a]) {
        if (!db_value('SELECT COUNT(*) FROM faqs WHERE page_type = "product" AND reference_id = ? AND question = ?', [$id, $q])) {
            db_exec('INSERT INTO faqs (page_type, reference_id, country_id, question, answer, sort_order, is_active) VALUES ("product", ?, NULL, ?, ?, ?, 1)', [$id, $q, $a, ($i + 1) * 10]);
        }
    }
    foreach (get_countries() as $c) {
        if (!db_value('SELECT COUNT(*) FROM product_page_sections WHERE product_id = ? AND country_id = ? AND section_type = "faq"', [$id, (int) $c['id']])) {
            db_exec('INSERT INTO product_page_sections (product_id, country_id, section_type, heading, image_position, sort_order, is_published) VALUES (?, ?, "faq", "Questions about ' . ucfirst($slug) . '", "right", 90, 1)', [$id, (int) $c['id']]);
        }
    }
}

// The case studies entry never had content; the works page takes its place,
// in the main bar between Products and Partners.
db_exec('UPDATE nav_items SET label = "Our Works", url = "our-works", parent_id = NULL, sort_order = 55 WHERE url IN ("case-studies", "our-works")');

assert((int) db_value('SELECT COUNT(*) FROM product_content WHERE product_id = ?', [$pid]) === count(get_countries()));
assert((int) db_value('SELECT COUNT(*) FROM nav_items WHERE url = "our-works"') === 1);
echo "Site Attendance, trial questions and menu entry loaded\n";
