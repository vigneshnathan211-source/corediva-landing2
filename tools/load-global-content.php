<?php
/**
 * Content loader: UAE copy, Singapore's local copy, the gaps left in the US rollout, the global
 * home page FAQs, and a fix for Singapore wording cloned into other markets.
 *
 * UAE angle: 5% VAT and FTA records, the national e-invoicing programme,
 * the PDPL, Arabic/RTL, Gulf Standard Time. Like the other loaders it claims
 * no certification or accreditation.
 *
 * Safe to re-run. Run after the other loaders:
 *   php tools/load-global-content.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

const AE = 2;
const US = 3;

// slug => [h1, intro, local_proof, compliance_note, meta_title, meta_description]
$services = [
    'web-development' => ['Websites for UAE businesses that turn visits into WhatsApp conversations.', 'Corporate websites, online stores and customer portals, designed and built by the engineer who scoped them.', 'UAE buyers often move from a website straight to WhatsApp, so click-to-chat, enquiry routing and mobile speed come first. Sites can be scoped in English and Arabic, with proper right-to-left layouts instead of a mirrored template.', 'Online stores show prices in AED with 5% VAT itemised and TRN fields on every tax invoice.', 'Web Development UAE | Corediva Tech Solutions', 'Websites, online stores and portals for UAE businesses, in English and Arabic, with AED pricing, VAT-ready checkout and WhatsApp enquiries built in.'],
    'erp-crm' => ['ERP and CRM for UAE companies running trade, stock and VAT in one place.', 'Custom ERP and CRM platforms shaped around how your finance, sales and warehouse teams already work.', 'Trading and distribution companies often hold stock in one emirate and invoice in another. We model branches, warehouses and multi-currency purchasing so the AED ledger still closes cleanly.', 'Finance modules keep VAT by line, TRN records and tax-invoice data structured for the Federal Tax Authority and the national e-invoicing programme.', 'ERP & CRM Solutions UAE | Corediva Tech Solutions', 'Custom ERP and CRM systems for UAE businesses: multi-branch stock, multi-currency purchasing and VAT records in one platform, supported on Gulf time.'],
    'ai-solutions' => ['AI chatbots that answer UAE customers in the language they write in.', 'WhatsApp and web chatbots that greet, qualify and route every enquiry, synced to your CRM.', 'A bot can be scoped to reply in English and Arabic, and hands over to a person when the conversation needs one. Evening and weekend enquiries still get an immediate answer.', 'Consent capture, retention rules and access limits are planned around the UAE Personal Data Protection Law.', 'AI Chatbots & Automation UAE | Corediva Tech Solutions', 'WhatsApp and web AI chatbots for UAE businesses, in English and Arabic, that qualify leads and sync every conversation to your CRM.'],
    'microsoft-365' => ['Microsoft 365 for UAE teams, set up properly the first time.', 'Mailboxes, Teams, SharePoint and admin policies configured to match how your company is organised.', 'Mailbox cutovers are planned for the Saturday and Sunday weekend, so staff open working email on Monday. Free-zone and mainland entities can share one tenant with separate domains.', 'Retention, sharing and access policies are agreed with you and documented at handover.', 'Microsoft 365 Setup UAE | Corediva Tech Solutions', 'Microsoft 365 setup and migration for UAE businesses: weekend cutovers, multi-entity tenants, and documented security and retention policies.'],
    'sap' => ['SAP for UAE operations, configured for AED and VAT from the first workshop.', 'SAP implementation, migration and support, with modules fitted to your process.', 'Groups with several UAE entities need intercompany postings and consolidated reporting. We settle that structure in the first workshop, before any data moves.', 'Tax codes, TRN handling and e-invoicing data fields are part of the base finance configuration.', 'SAP Implementation UAE | Corediva Tech Solutions', 'SAP implementation, migration and support for UAE companies, with multi-entity structure, AED ledgers and VAT configuration planned from day one.'],
    'salesforce' => ['Salesforce that UAE sales teams keep open all day.', 'Salesforce setup, customisation and integration around the pipeline you already run.', 'Deals here often live in personal WhatsApp chats. We connect those conversations to the opportunity record, so a deal stays with the company when a salesperson moves on.', 'Contact fields, consent flags and access levels are planned around the UAE Personal Data Protection Law.', 'Salesforce Setup UAE | Corediva Tech Solutions', 'Salesforce setup and customisation for UAE sales teams, with WhatsApp conversations linked to deals and reporting in AED.'],
    'zoho' => ['Zoho for UAE businesses, connected as one system.', 'CRM, Books, Desk and People configured together, so the suite behaves like one product.', 'Zoho Books is set up with your TRN, AED base currency and the VAT treatments your sales use, including zero-rated exports and designated zones where they apply.', 'VAT return data comes from the same records your team invoices from, with nothing re-entered.', 'Zoho Setup UAE | Corediva Tech Solutions', 'Zoho CRM, Books, Desk and People set up and connected for UAE businesses, with TRN, AED and VAT treatments configured in Zoho Books.'],
    'digital-marketing' => ['SEO for the way people search in the Emirates.', 'Technical SEO, content and Google Ads, reported by the enquiries they bring in.', 'Searches differ between Dubai, Abu Dhabi and Sharjah, and between English and Arabic. We research each separately and build pages for the places you actually serve.', 'Analytics and advertising tags load only after the visitor agrees to them.', 'SEO & Digital Marketing UAE | Corediva Tech Solutions', 'SEO, content and Google Ads for UAE businesses, planned by emirate and language, and reported by enquiries instead of traffic.'],
    'graphic-design' => ['Brand design that works in English and Arabic.', 'Identity, marketing material and interface design from the team that builds your website.', 'Bilingual brands need type that balances in both scripts. We design the Arabic and English versions side by side, not one after the other.', 'Font and stock-image licences are listed and handed over with the final files.', 'Graphic Design UAE | Corediva Tech Solutions', 'Brand identity, marketing material and interface design for UAE businesses, with English and Arabic versions designed side by side.'],
    'video-editing' => ['Video for UAE campaigns, cut for each platform.', 'Promotional, product and social video, edited from your raw footage.', 'We can plan captions in English and Arabic, and deliver vertical, square and wide versions together so a campaign starts everywhere at once.', 'Music and footage licences are cleared for your intended use before delivery.', 'Video Editing UAE | Corediva Tech Solutions', 'Promotional, product and social video editing for UAE businesses, with English and Arabic captions and a version for every platform.'],
    'corporate-events' => ['The technology behind your UAE event.', 'Registration, check-in, AV coordination and on-the-day support for launches, seminars and conferences.', 'Venues, exhibitions and visiting speakers mean many moving parts. One contact owns the schedule and stays reachable on Gulf time throughout the event.', 'Attendee data is collected with consent and deleted on a date agreed with you.', 'Corporate Event Support UAE | Corediva Tech Solutions', 'Registration, check-in, AV coordination and technical support for corporate events, launches and seminars across the UAE.'],
    'managed-it-services' => ['Managed IT for UAE offices, on Gulf hours.', 'Monitoring, maintenance and user support for the systems your business depends on.', 'Remote support runs Monday to Friday on Gulf Standard Time. The engineer who picks up a ticket already knows your environment.', 'Access to your systems is logged and limited to the engineers working on them.', 'Managed IT Services UAE | Corediva Tech Solutions', 'Remote IT support, monitoring and maintenance contracts for UAE offices, on Gulf Standard Time, from engineers who know your systems.'],
    'cybersecurity' => ['Security work that starts with what you actually run.', 'Assessments, hardening and monitoring for your websites, ERP and cloud accounts.', 'You get a short, prioritised list: what is exposed, what to fix first and how long each fix takes. We can carry out the fixes or brief your own team.', 'Our assessments follow OWASP-aligned testing practice. They are not a formal audit or a substitute for a regulator-approved assessor.', 'Cybersecurity Services UAE | Corediva Tech Solutions', 'Security assessments, hardening and monitoring for UAE businesses, with a prioritised fix list written in plain language.'],
    'mobile-app-development' => ['Mobile apps for UAE customers, from first screen to store approval.', 'Native iOS and Android apps and cross-platform Flutter apps.', 'Apps can be built with full Arabic right-to-left screens, AED pricing and local card gateways, and tested on the phones your customers carry.', "Data collection is documented for each store's privacy disclosures and planned around the UAE Personal Data Protection Law.", 'Mobile App Development UAE | Corediva Tech Solutions', 'iOS, Android and Flutter app development for UAE businesses, with Arabic layouts, AED payments and support through app store approval.'],
    'cloud-solutions' => ['Cloud hosting close to your UAE customers.', 'Cloud design, migration and day-to-day operation on AWS and Microsoft Azure.', 'Both AWS and Azure run data-centre regions in the UAE, so workloads can stay in the country when speed or policy calls for it.', 'Where data is stored, who can reach it and how long backups are kept are agreed in writing during scoping.', 'Cloud Solutions UAE | Corediva Tech Solutions', 'AWS and Azure cloud design, migration and management for UAE businesses, with the option to host in UAE data-centre regions.'],
    'automation' => ['Automation for the approvals and follow-ups that slow UAE teams down.', 'Workflows that connect your CRM, accounts, email and WhatsApp.', 'Purchase approvals, quotation follow-ups and document-expiry reminders are common starting points. Each one runs on the UAE working week and public holidays.', 'Automations that touch invoices keep VAT and TRN data intact from one system to the next.', 'Business Automation UAE | Corediva Tech Solutions', 'Workflow automation for UAE businesses: approvals, quotation follow-ups and reminders connected across CRM, accounts and WhatsApp.'],
];

// slug => [title override, h1, intro, local_proof, meta_title, meta_description]
$products = [
    'instant-appointments' => [null, 'Appointment booking for UAE clinics, salons and service teams.', 'Customers see open slots, book in a few taps and get a reminder before they arrive.', 'Calendars follow Gulf Standard Time and the UAE weekend, and reminders go out on WhatsApp, where customers will see them.', 'Appointment Booking Software UAE | Corediva', 'Online appointment booking with WhatsApp reminders for UAE clinics, salons and service businesses.'],
    'invoice' => ['Invoice UAE', 'VAT invoicing for UAE businesses, in dirhams.', 'Create quotes and tax invoices, take recurring payments and see who has paid.', 'Every tax invoice carries your TRN, 5% VAT by line and AED totals. Records are structured with the national e-invoicing programme in mind.', 'VAT Invoicing Software UAE | Corediva', 'Invoicing software for UAE businesses with TRN fields, 5% VAT by line, AED totals and payment tracking.'],
    'scheduler' => [null, 'Staff and resource scheduling for UAE teams.', 'Plan shifts, vehicles, rooms and equipment on one calendar, with clashes flagged before they happen.', 'Shift patterns can follow Ramadan hours, public holidays and split shifts without rebuilding the roster.', 'Staff Scheduling Software UAE | Corediva', 'Shift and resource scheduling for UAE teams, with support for Ramadan hours, public holidays and split shifts.'],
    'e-marketing' => [null, 'Email and SMS campaigns for UAE audiences.', 'Segment your list, schedule campaigns and see what was opened and clicked.', 'Send times follow the Monday to Friday week, and each contact can be tagged by language so English and Arabic campaigns stay separate.', 'Email & SMS Marketing Software UAE | Corediva', 'Email and SMS campaign software for UAE businesses, with language segments, scheduling and reporting.'],
    'crm-leads' => [null, 'A lead pipeline that catches every UAE enquiry.', 'Website forms, WhatsApp messages and ad leads arrive in one pipeline with an owner and a next step.', 'Leads can be assigned by emirate, language or product line, so the right salesperson replies first.', 'Lead Management CRM UAE | Corediva', 'Lead capture and pipeline CRM for UAE sales teams, with WhatsApp, web and ad enquiries routed by emirate or language.'],
    'connect-erp' => [null, 'An ERP core for UAE trading and distribution companies.', 'Inventory, purchasing, finance and HR in one modular system.', 'Buy in dollars, sell in dirhams and track stock across warehouses, with VAT recorded on both sides.', 'ERP Software UAE | Corediva', 'Modular ERP for UAE trading and distribution: multi-warehouse stock, multi-currency purchasing and VAT-ready finance.'],
    'hrm' => [null, 'HR records for UAE teams, without the spreadsheet.', 'Employee files, leave, reviews and onboarding in one system.', 'Track visa, Emirates ID and labour-card expiry dates next to leave balances, with reminders before anything lapses.', 'HR Management Software UAE | Corediva', 'HR software for UAE companies: employee records, leave, onboarding and reminders for visa and document expiry.'],
    'whatsapp-automation' => [null, 'WhatsApp automation for UAE sales and support.', 'Greet, qualify and route every message the moment it arrives.', 'Replies can be set up in English and Arabic, with a clear handover to a person during Gulf working hours.', 'WhatsApp Automation UAE | Corediva', 'WhatsApp Business automation for UAE companies, with English and Arabic replies, lead qualification and CRM routing.'],
    'web-integrations' => [null, 'Connect your UAE website to the tools behind it.', 'Forms, checkout and bookings passed straight into your CRM, accounts and delivery systems.', 'Local payment gateways, courier services and accounting tools are connected through their own APIs and tested with your real orders.', 'Website Integrations UAE | Corediva', 'Website integrations for UAE businesses: payment gateways, couriers, CRM and accounting tools connected to your site.'],
    'attendance-payroll' => [null, 'Attendance and payroll built for UAE pay cycles.', 'Clock-ins, leave and overtime flow into payroll and payslips.', 'Salary data can be prepared for Wage Protection System (WPS) submission, with overtime and end-of-service figures calculated from the same records.', 'Attendance & Payroll Software UAE | Corediva', 'Attendance and payroll software for UAE companies, with overtime, end-of-service calculations and data prepared for WPS.'],
    'payauth' => [null, 'Payment authorisation across regions, reconciled in dirhams.', 'One layer to manage gateways, approvals and settlement records.', 'Businesses selling from the UAE into other markets can route each payment by currency and still reconcile to one AED ledger.', 'Payment Orchestration UAE | Corediva', 'Payment authorisation and gateway orchestration for UAE businesses that sell in more than one currency.'],
    'school-erp' => [null, 'School administration for UAE campuses.', 'Admissions, fees, timetables, attendance and parent communication in one system.', 'Academic calendars can follow an April or September start, fees are billed in AED instalments, and parents get updates on WhatsApp.', 'School Management Software UAE | Corediva', 'School management software for UAE campuses: admissions, AED fee instalments, timetables, attendance and parent updates.'],
];

$serviceIds = array_column(db_all('SELECT id, slug FROM services'), 'id', 'slug');
$productIds = array_column(db_all('SELECT id, slug FROM products'), 'id', 'slug');
$p = static fn (string $text): string => '<p>' . $text . '</p>';

foreach ($services as $slug => [$h1, $intro, $local, $compliance, $metaTitle, $metaDesc]) {
    db_exec(
        'INSERT INTO service_content (service_id, country_id, region_id, h1, intro, local_proof, compliance_note, cta_text, meta_title, meta_description, is_published)
         VALUES (?,?,0,?,?,?,?,"Request a Quote",?,?,1)
         ON DUPLICATE KEY UPDATE h1=VALUES(h1), intro=VALUES(intro), local_proof=VALUES(local_proof),
            compliance_note=VALUES(compliance_note), meta_title=VALUES(meta_title), meta_description=VALUES(meta_description)',
        [$serviceIds[$slug], AE, $h1, $p($intro), $p($local), $p($compliance), $metaTitle, $metaDesc]
    );
}
$upsertProducts = static function (array $rows, int $cid) use ($productIds, $p): void {
    foreach ($rows as $slug => [$title, $h1, $intro, $local, $metaTitle, $metaDesc]) {
        db_exec(
            'INSERT INTO product_content (product_id, country_id, title, h1, intro, local_proof, meta_title, meta_description, is_published)
             VALUES (?,?,?,?,?,?,?,?,1)
             ON DUPLICATE KEY UPDATE title=VALUES(title), h1=VALUES(h1), intro=VALUES(intro), local_proof=VALUES(local_proof),
                meta_title=VALUES(meta_title), meta_description=VALUES(meta_description)',
            [$productIds[$slug], $cid, $title, $h1, $p($intro), $p($local), $metaTitle, $metaDesc]
        );
    }
};
$upsertProducts($products, AE);

// ---- Singapore: base copy exists, the local part was never written ----
// slug => [local_proof, compliance_note]
$sgServices = [
    'web-development' => ['Singapore visitors check you on a phone first, then message on WhatsApp. We build for that path: fast mobile pages, click-to-chat and enquiries that land in your CRM.', 'Online stores show prices in SGD with GST itemised, and can take PayNow through your payment gateway.'],
    'erp-crm' => ['Singapore SMEs often outgrow accounting software before they need a large ERP. We start with the modules that hurt most and add the rest on the same data.', 'Finance modules keep GST by line and structure invoice records so they can feed InvoiceNow, the national Peppol network.'],
    'ai-solutions' => ['Most first messages arrive on WhatsApp, often after office hours. The bot answers at once, asks the qualifying questions and has a summary ready for your team in the morning.', 'Consent, retention and access rules are planned around the PDPA.'],
    'microsoft-365' => ['Mailbox moves are scheduled outside Singapore office hours, and staff sign in the next morning with their email history in place.', 'Sharing, retention and access policies are agreed with you and documented at handover.'],
    'sap' => ['Regional groups often run finance from Singapore for several countries. We plan entities, currencies and intercompany postings before any data moves.', 'GST codes and reporting are part of the base finance configuration.'],
    'salesforce' => ['We connect WhatsApp and web enquiries to the opportunity record, so managers see the whole conversation and not only the last note.', 'Consent flags and access levels are planned around the PDPA.'],
    'zoho' => ['Zoho Books is set up with SGD as the base currency and the GST treatments your sales use, then linked to CRM and Desk.', 'GST return data comes from the same records your team invoices from.'],
    'digital-marketing' => ['Singapore is a small market with expensive clicks. We put budget on searches that show buying intent and report the cost of each enquiry.', 'Analytics and advertising tags load only after the visitor agrees to them.'],
    'graphic-design' => ['Reviews happen on SGT, and files arrive sized for the places you will use them: website, WhatsApp, print and trade-show panels.', 'Font and stock-image licences are listed and handed over with the final files.'],
    'video-editing' => ['Send footage at the end of your day and review the cut on SGT. Vertical, square and wide versions are delivered together.', 'Music and footage licences are cleared for your intended use before delivery.'],
    'corporate-events' => ['We plan registration, check-in and AV with your Singapore venue, with one contact who stays reachable through the event.', 'Attendee data is collected with consent under the PDPA and deleted on a date agreed with you.'],
    'managed-it-services' => ['Remote support runs on Singapore hours. The engineer who picks up a ticket already knows your environment.', 'Access to your systems is logged and limited to the engineers working on them.'],
    'cybersecurity' => ['You get a short, prioritised list: what is exposed, what to fix first and how long each fix takes.', 'Our assessments follow OWASP-aligned testing practice. They are not a formal audit or a certification.'],
    'mobile-app-development' => ['Apps are tested on the phones your customers carry, with SGD pricing and local payment gateways working from the first build.', "Data collection is documented for each store's privacy disclosures and planned around the PDPA."],
    'cloud-solutions' => ['AWS and Azure both run data-centre regions in Singapore, so workloads can sit close to your users.', 'Where data is stored, who can reach it and how long backups are kept are agreed in writing during scoping.'],
    'automation' => ['Quotation follow-ups, purchase approvals and stock alerts are common starting points for Singapore SMEs. Each one replaces a task someone does by hand today.', 'Automations that touch invoices keep GST data intact from one system to the next.'],
];
foreach ($sgServices as $slug => [$local, $compliance]) {
    db_exec('UPDATE service_content SET local_proof = ?, compliance_note = ? WHERE service_id = ? AND country_id = 1 AND region_id = 0', [$p($local), $p($compliance), $serviceIds[$slug]]);
}

// slug => [title override, h1, intro, local_proof, meta_title, meta_description]
$sgProducts = [
    'instant-appointments' => [null, 'Appointment booking for Singapore clinics, studios and service teams.', 'Customers see open slots, book in a few taps and get a reminder before they arrive.', 'Reminders go out on WhatsApp, and calendars already know Singapore public holidays, so nobody books a closed day.', 'Appointment Booking Software Singapore | Corediva', 'Online appointment booking with WhatsApp reminders for Singapore clinics, studios and service businesses.'],
    'invoice' => ['Invoice Singapore', 'GST invoicing software for Singapore businesses.', 'Create quotes and invoices, take recurring payments and see who has paid.', 'Invoices show your GST registration number and GST by line in SGD. Records are structured so they can feed InvoiceNow.', 'GST Invoicing Software Singapore | Corediva', 'Invoicing software for Singapore businesses with GST by line, SGD totals, recurring billing and payment tracking.'],
    'scheduler' => [null, 'Staff and resource scheduling for Singapore teams.', 'Plan shifts, rooms, vehicles and equipment on one calendar, with clashes flagged before they happen.', 'Part-timers, split shifts and public-holiday cover sit on one roster that staff can check from their phones.', 'Staff Scheduling Software Singapore | Corediva', 'Shift and resource scheduling software for Singapore teams, with split shifts, public holidays and clash detection.'],
    'e-marketing' => [null, 'Email and SMS campaigns for Singapore customers.', 'Segment your list, schedule campaigns and see what was opened and clicked.', 'Consent and unsubscribe status are stored on each contact, which helps you respect the PDPA and the Do Not Call registry.', 'Email & SMS Marketing Software Singapore | Corediva', 'Email and SMS campaign software for Singapore businesses, with consent tracking, segments and reporting.'],
    'crm-leads' => [null, 'A lead pipeline that catches every Singapore enquiry.', 'Website forms, WhatsApp messages and ad leads arrive in one pipeline with an owner and a next step.', 'Each new lead gets an owner and a reply timer, so a message sent at lunch is not found at closing time.', 'Lead Management CRM Singapore | Corediva', 'Lead capture and pipeline CRM for Singapore SMEs, bringing WhatsApp, web and ad enquiries into one place.'],
    'connect-erp' => [null, 'An ERP core for growing Singapore SMEs.', 'Inventory, purchasing, finance and HR in one modular system.', 'Start with stock and invoicing, then add purchasing and HR when you need them, with GST handled throughout.', 'ERP Software for SMEs Singapore | Corediva', 'Modular ERP software for Singapore SMEs: inventory, purchasing, GST-ready finance and HR on one set of data.'],
    'hrm' => [null, 'HR records for Singapore teams, without the spreadsheet.', 'Employee files, leave, reviews and onboarding in one system.', 'Track work-pass expiry dates next to leave balances, with reminders before anything lapses.', 'HR Management Software Singapore | Corediva', 'HR software for Singapore companies: employee records, leave, onboarding and work-pass expiry reminders.'],
    'whatsapp-automation' => [null, 'WhatsApp automation for Singapore sales and support.', 'Greet, qualify and route every message the moment it arrives.', 'Customers get an immediate answer at any hour, and your team sees a qualified summary with a clear handover point.', 'WhatsApp Automation Singapore | Corediva', 'WhatsApp Business automation for Singapore SMEs: instant replies, lead qualification and routing into your CRM.'],
    'web-integrations' => [null, 'Connect your Singapore website to the tools behind it.', 'Forms, checkout and bookings passed straight into your CRM, accounts and delivery systems.', 'PayNow-capable gateways, couriers and accounting tools are connected through their own APIs and tested with your real orders.', 'Website Integrations Singapore | Corediva', 'Website integrations for Singapore businesses: payment gateways, couriers, CRM and accounting tools connected to your site.'],
    'attendance-payroll' => [null, 'Attendance and payroll for Singapore pay cycles.', 'Clock-ins, leave and overtime flow into payroll and payslips.', 'CPF contributions and itemised payslips are calculated from the same attendance records, so month-end starts with clean data.', 'Attendance & Payroll Software Singapore | Corediva', 'Attendance and payroll software for Singapore companies, with overtime, CPF calculations and itemised payslips.'],
    'payauth' => [null, 'Payment authorisation across regions, reconciled in SGD.', 'One layer to manage gateways, approvals and settlement records.', 'Businesses selling from Singapore into the region can route each payment by currency and still reconcile to one ledger.', 'Payment Orchestration Singapore | Corediva', 'Payment authorisation and gateway orchestration for Singapore businesses that sell across the region.'],
    'school-erp' => [null, 'School administration for Singapore centres and schools.', 'Admissions, fees, timetables, attendance and parent communication in one system.', 'Suited to private schools, tuition centres and enrichment programmes that run term billing in SGD and update parents on WhatsApp.', 'School Management Software Singapore | Corediva', 'School management software for Singapore schools and tuition centres: admissions, fees, timetables and parent updates.'],
];
$upsertProducts($sgProducts, 1);

// ---- Page sections and service FAQs: AE and US never got theirs ----
$secCols = 'service_id, region_id, section_type, heading, subheading, body, items, media_url, media_alt, image_position, cta_label, cta_url, sort_order, is_published';
foreach ([AE, US] as $cid) {
    if (!db_value('SELECT COUNT(*) FROM service_page_sections WHERE country_id = ? AND region_id = 0', [$cid])) {
        db_exec("INSERT INTO service_page_sections (country_id, $secCols) SELECT ?, $secCols FROM service_page_sections WHERE country_id = 1 AND region_id = 0", [$cid]);
    }
    if (!db_value("SELECT COUNT(*) FROM faqs WHERE page_type = 'service' AND country_id = ?", [$cid])) {
        db_exec("INSERT INTO faqs (page_type, reference_id, country_id, question, answer, sort_order, is_active)
                 SELECT page_type, reference_id, ?, question, answer, sort_order, is_active FROM faqs WHERE page_type = 'service' AND country_id = 1", [$cid]);
    }
}

// ---- Singapore wording cloned into other markets ----
$law = [2 => ['the UAE', 'the UAE Personal Data Protection Law'], 3 => ['US', 'applicable US state privacy laws'], 4 => ['UK', 'UK GDPR'],
        5 => ['Australian', 'the Privacy Act 1988'], 6 => ['Indian', 'the DPDP Act, 2023'], 7 => ['Malaysian', 'the Personal Data Protection Act 2010']];
foreach ($law as $cid => [$adj, $act]) {
    $customers = $cid === AE ? 'UAE customers' : $adj . ' customers';
    db_exec("UPDATE service_page_sections SET items = REPLACE(REPLACE(items, 'Singapore customers', ?), 'PDPA-aligned data handling with clear retention and consent capture', ?)
             WHERE country_id = ? AND (items LIKE '%Singapore customers%' OR items LIKE '%PDPA-aligned%')",
        [$customers, 'Data handling planned around ' . $act . ', with clear retention and consent capture', $cid]);
    if (in_array($cid, [AE, US], true)) {
        db_exec("UPDATE faqs SET question = 'How is chatbot and lead data handled?', answer = ? WHERE page_type = 'service' AND country_id = ? AND question LIKE '%PDPA%'",
            ['Consent capture, retention periods and access limits are agreed during scoping and planned around ' . $act . '. You decide how long conversations are kept and who can read them.', $cid]);
    }
}

// ---- Home heroes and FAQs ----
$insertFaqs = static function (string $type, ?int $cid, array $rows): void {
    db_exec('DELETE FROM faqs WHERE page_type = ? AND country_id <=> ?', [$type, $cid]);
    foreach ($rows as $i => [$q, $a]) {
        db_exec('INSERT INTO faqs (page_type, country_id, question, answer, sort_order, is_active) VALUES (?,?,?,?,?,1)', [$type, $cid, $q, $a, 60 + $i * 10]);
    }
};
$insertFaqs('home', AE, [
    ['Do your systems handle UAE VAT and e-invoicing?', 'Yes. Invoices carry your TRN and 5% VAT by line, and records are structured for the Federal Tax Authority and the national e-invoicing programme. Submission itself goes through the accredited provider you appoint.'],
    ['Can you build in Arabic as well as English?', 'Yes. Websites, apps, chatbots and documents can be scoped in both languages, including right-to-left layouts. You supply or approve the final Arabic wording.'],
    ['Do you have someone in the UAE?', 'Yes, a company representative in the UAE coordinates locally. The engineering team delivers from Tiruchirapalli, India, and works to Gulf Standard Time for UAE projects.'],
]);
$insertFaqs('home', US, [
    ['How do your systems handle US sales tax?', 'Sales tax is itemised by line with separate state and local rates, because there is no single national rate. Rates can come from a table you maintain or from a tax service you already use.'],
    ['Do you have an office in the United States?', 'No. US projects are delivered remotely from Tiruchirapalli, India, with meetings scheduled to overlap US time zones.'],
    ['Do you work with businesses in Texas?', 'Yes. We have a dedicated Texas page covering web development, ERP and CRM, AI, cybersecurity and cloud for businesses in Austin, Dallas and Houston.'],
]);
$insertFaqs('global', null, [
    ['Which countries does Corediva work in?', 'Corediva serves businesses in Singapore, the United Arab Emirates, the United States, the United Kingdom, Australia, India and Malaysia. Headquarters are in Tiruchirapalli, India, with company representatives in Coimbatore, the UK and the UAE. Other countries are served remotely.'],
    ['What does Corediva build?', 'Custom ERP and CRM systems, WhatsApp and web AI chatbots, websites, mobile apps, workflow automation and cloud infrastructure. We also implement SAP, Salesforce, Zoho and Microsoft 365, and provide managed IT, cybersecurity and digital marketing.'],
    ['Does the work change from country to country?', 'Yes. The engineering is shared, but tax fields, currency, data-protection planning, payment methods and support hours are set for each country. For example, UK builds are structured for Making Tax Digital and Malaysian builds for LHDN e-Invoicing.'],
    ['How does a project start?', 'You describe the problem by form, email or WhatsApp. We reply within 4 hours on business days, hold a discovery call, then send a written scope with milestones and a price before any work begins.'],
    ['Do you support systems after launch?', 'Yes. Annual Maintenance Contracts cover monitoring, updates, security patches and support for systems we build, and for systems you already run.'],
]);

$heroes = [
    AE => ['VAT-Ready Invoicing', 'TRN and VAT by line in every system', 'Trusted IT & AI Partner for UAE Businesses', 'ERP, AI and Web Systems, Built for How the UAE Trades.', 'Built for How the UAE Trades', 'We build WhatsApp chatbots in English and Arabic, ERP and CRM systems, and VAT-ready invoicing for UAE businesses. A local representative coordinates, and our engineers work to Gulf time.'],
    US => ['Sales Tax by State', 'State and local rates itemised by line', 'IT & AI Partner for US Businesses', 'ERP, AI and Web Systems That Keep Up With Every State.', 'Keep Up With Every State', 'We build AI chatbots, ERP and CRM systems, and invoicing that itemises state and local sales tax for US businesses, with meetings that overlap Eastern through Pacific time.'],
];
foreach ($heroes as $cid => [$fTitle, $fSub, $badge, $heading, $highlight, $sub]) {
    if (db_value('SELECT COUNT(*) FROM hero_slides WHERE country_id = ?', [$cid])) {
        continue;
    }
    db_exec('INSERT INTO hero_feature_rows (country_id, title, subtitle, icon, sort_order, is_active) VALUES (?,?,?,"las la-file-invoice",55,1)', [$cid, $fTitle, $fSub]);
    db_exec(
        'INSERT INTO hero_slides (country_id, page_slug, badge, heading, heading_highlight, subheading, image, image_alt, cta1_text, cta1_url, cta2_text, cta2_url, feature_row_id, sort_order, is_active)
         VALUES (?,"home",?,?,?,?,"","","Book a Free Consultation","https://wa.me/918903855325","See Our Services","#services",?,5,1)',
        [$cid, $badge, $heading, $highlight, $sub, (int) db()->lastInsertId()]
    );
}

// ---- Client logo present on corediva365.com but missing from the seed ----
if (!db_value("SELECT COUNT(*) FROM partners WHERE name = 'Toolfab Towers'")) {
    db_exec("INSERT INTO partners (name, logo, logo_alt, description, category, sort_order, is_active)
             VALUES ('Toolfab Towers', 'imgs/clients/toolfab-towers.webp', 'Toolfab Towers logo', 'Trusted enterprise client', 'client', 70, 1)");
}

// Self-check: every live page has its own copy, and no other market still says "Singapore".
foreach (get_countries() as $c) {
    $id = (int) $c['id'];
    assert((int) db_value('SELECT COUNT(*) FROM service_content WHERE country_id = ? AND region_id = 0', [$id]) === 16);
    assert((int) db_value('SELECT COUNT(*) FROM service_page_sections WHERE country_id = ? AND region_id = 0', [$id]) === 96);
    if ($c['code'] !== 'sg') {
        assert((int) db_value("SELECT COUNT(*) FROM service_page_sections WHERE country_id = ? AND items REGEXP 'Singapore|PDPA'", [$id]) === 0);
    }
    assert((int) db_value('SELECT COUNT(*) FROM product_content WHERE country_id = ? AND local_proof IS NOT NULL', [$id]) >= 12);
    echo "{$c['code']}: products with copy " . db_value('SELECT COUNT(*) FROM product_content WHERE country_id = ? AND local_proof IS NOT NULL', [$id])
        . ', services with local copy ' . db_value('SELECT COUNT(*) FROM service_content WHERE country_id = ? AND local_proof IS NOT NULL AND region_id = 0', [$id]) . "\n";
}
echo "Done.\n";
