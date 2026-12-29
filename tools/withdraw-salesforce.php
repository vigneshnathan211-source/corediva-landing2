<?php
/**
 * Switches the Salesforce service off and takes it out of the "we implement"
 * copy. The service's text stays in the database, hidden; to bring it back set
 * services.is_active = 1 and restore the page files from git. Safe to re-run.
 *   php tools/withdraw-salesforce.php
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') { exit; }

require_once __DIR__ . '/../includes/db.php';

db_exec('UPDATE services SET is_active = 0 WHERE slug = ?', ['salesforce']);
foreach (['hero_slides' => 'subheading', 'faqs' => 'answer'] as $table => $column) {
    db_exec("UPDATE $table SET $column = REPLACE($column, 'SAP, Salesforce, Zoho', 'SAP, Zoho')");
}

$left = (int) db_value("SELECT (SELECT COUNT(*) FROM services WHERE slug = 'salesforce' AND is_active = 1)
    + (SELECT COUNT(*) FROM hero_slides WHERE subheading LIKE '%Salesforce%')
    + (SELECT COUNT(*) FROM faqs WHERE answer LIKE '%SAP, Salesforce%')");
echo $left === 0 ? "Salesforce is off.\n" : "$left mentions left.\n";
exit($left === 0 ? 0 : 1);
