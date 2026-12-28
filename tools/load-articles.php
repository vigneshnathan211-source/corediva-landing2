<?php
/**
 * Loads the buyer guides, two each for India, the UAE and the UK. Re-running
 * rewrites these six posts, so edit them here, not in the admin panel.
 * Each guide belongs to one country: its rules only apply there.
 *   php tools/load-articles.php
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') { exit; }

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$posts = [
['in', 'erp-cost-india', 'ERP', 'How much does an ERP cost in India?', 'What moves the price of an ERP, what quotes often leave out, and how to compare two quotes fairly.',
 'ERP Cost in India: What You Pay For | Corediva', 'What decides ERP cost in India: users, modules, data migration, GST setup and support. See what quotes leave out and how to compare them fairly.', <<<'H'
<p>There is no single price, because an ERP for a 10-person trading firm and one for a factory with four godowns are different jobs. What you can do is learn the five things that move the price, then make every vendor quote on the same list.</p>
<h2>The five things that move the price</h2>
<table><thead><tr><th>What</th><th>Why it matters</th></tr></thead><tbody>
<tr><td>Modules</td><td>Billing and stock alone cost far less than adding production, payroll and a customer portal.</td></tr>
<tr><td>Users</td><td>Some products charge for each user every month. Custom software usually does not.</td></tr>
<tr><td>Data migration</td><td>Moving clean item and party lists is quick. Fixing years of duplicate names is not.</td></tr>
<tr><td>Connections</td><td>Tally, e-invoice and e-way bill portals, payment gateways and machines each add work.</td></tr>
<tr><td>Changes to fit you</td><td>Every step that differs from the standard flow has to be built and tested.</td></tr>
</tbody></table>
<h2>Subscription or one-time build?</h2>
<p>A subscription costs less to start and more over time, and you follow the product's way of working. A custom build costs more at the start, and then mostly support. To compare them, add up five years of each: licence or build, setup, training, support and hosting.</p>
<h2>What quotes often leave out</h2>
<ul><li>GST at 18% on software and services, which a GST-registered business can usually claim back.</li><li>Cleaning and importing your old data.</li><li>Training for each branch, not only head office.</li><li>Hosting and backups after the first year.</li><li>The hourly rate for changes after go-live.</li></ul>
<h2>How to compare two quotes</h2>
<ol><li>Write one page describing how an order becomes a delivery, an invoice and a payment in your business.</li><li>List the reports you use every week.</li><li>Send the same page to each vendor and ask for a price against each line.</li><li>Ask to see your own process in a demo, using ten of your own items.</li><li>Ask who owns the data and how you get it out if you leave.</li></ol>
<h2>Start smaller than you planned</h2>
<p>Begin with the part that costs you the most time today, often billing and stock. Add the next module once people trust the first. You spend less before you know it works, and training is easier.</p>
<p>If billing and stock is all you need, you may not need an ERP yet. <a href="/in/products/billbook-india/">Billbook</a> covers both and is free to try for 15 days. For a larger system, see <a href="/in/services/erp-crm-india/">how we build ERP and CRM in India</a>. Send us your one page and we will quote against it.</p>
H],
['in', 'gst-e-invoice-rules-india', 'GST', 'GST e-invoicing in India: who needs it and how to get ready', 'The ₹5 crore limit, the 30-day rule for larger businesses, and what your billing software has to do.',
 'GST E-Invoice Rules India: ₹5 Crore Limit | Corediva', 'Who must issue GST e-invoices in India, how the 30-day upload rule works from ₹10 crore, and a checklist for getting your billing software ready.', <<<'H'
<p>If your turnover has crossed ₹5 crore in any financial year since 2017-18, you need to issue e-invoices for your B2B sales. The limit is counted across every GSTIN under the same PAN, not branch by branch.</p>
<h2>What an e-invoice is</h2>
<p>It is not a PDF. Your software sends the invoice details to an Invoice Registration Portal. The portal checks them and returns an Invoice Reference Number (IRN) and a signed QR code, and you print the QR code on the invoice. Without the IRN, it does not count as a valid invoice for GST, and your buyer can lose the input tax credit.</p>
<h2>The two limits</h2>
<table><thead><tr><th>Turnover</th><th>What applies</th></tr></thead><tbody>
<tr><td>Above ₹5 crore</td><td>E-invoices for B2B sales and exports, since 1 August 2023.</td></tr>
<tr><td>₹10 crore and above</td><td>The same, and each invoice must reach the portal within 30 days of its date, since 1 April 2025. After that, the portal rejects it.</td></tr>
</tbody></table>
<p>Sales to consumers are not covered. Some businesses, such as banks and goods transport agencies, are exempt. Ask your accountant if you are not sure.</p>
<h2>Checklist for your billing software</h2>
<ol><li>GSTINs are checked when you add a customer, not when you send the invoice.</li><li>Every item has the right HSN or SAC code.</li><li>The invoice goes to the portal when you save it, not in a batch at month end.</li><li>The QR code and IRN print on the invoice.</li><li>Rejected invoices show up in a list that somebody checks every day.</li><li>Credit and debit notes go through the same route.</li></ol>
<h2>If you are just below the limit</h2>
<p>Fix your master data now. Wrong GSTINs and missing HSN codes cause most rejections, and it is easier to correct 200 customers in a quiet month than on the day you cross ₹5 crore.</p>
<h2>Where we can help</h2>
<p>We connect billing and ERP systems to the e-invoice portal, or build the invoicing step into the software you already use. See <a href="/in/services/erp-crm-india/">ERP and CRM in India</a> or <a href="/in/contact/">tell us which software you run</a>.</p>
<p><small>Checked in December 2026. Limits change, so confirm on the GST portal or with your accountant before you act.</small></p>
H],
['ae', 'uae-e-invoicing-2027', 'E-invoicing', 'UAE e-invoicing in 2027: dates, and what to do now', 'Large businesses start on 1 January 2027 and everyone else on 1 July. Here is how to prepare your invoicing.',
 'UAE E-Invoicing 2027: Dates and Checklist | Corediva', 'UAE e-invoicing starts on 1 January 2027 for revenue of AED 50 million or more and 1 July 2027 for others. See the dates and a practical checklist.', <<<'H'
<p>From 2027, a PDF sent by email will no longer be enough for most business-to-business invoices in the UAE. Invoices will travel as structured data through an accredited service provider, which also reports them to the Federal Tax Authority.</p>
<h2>The dates</h2>
<table><thead><tr><th>Who</th><th>Appoint a provider by</th><th>Go live</th></tr></thead><tbody>
<tr><td>Revenue of AED 50 million or more</td><td>30 October 2026 (extended from 31 July)</td><td>1 January 2027</td></tr>
<tr><td>Revenue below AED 50 million</td><td>31 March 2027</td><td>1 July 2027</td></tr>
<tr><td>Government entities</td><td>31 March 2027</td><td>1 October 2027</td></tr>
</tbody></table>
<p>The Ministry of Finance set the schedule in <a href="https://mof.gov.ae/wp-content/uploads/2025/09/Ministerial-Decision-No.-244-of-2025-on-the-Implementation-of-the-Electronic-Invoicing-System.pdf" target="_blank" rel="noopener">Ministerial Decision 244 of 2025</a>. <a href="https://kpmg.com/us/en/taxnewsflash/news/2026/07/tnf-uae-phased-implementation-of-e-invoicing-beginning-january-1-2027.html" target="_blank" rel="noopener">KPMG reported</a> the later October date for large businesses in July 2026.</p>
<h2>What changes in your office</h2>
<ul><li>Your system creates the invoice as data, not only as a printed page.</li><li>Your provider checks it, delivers it to your customer's provider and reports it.</li><li>Your suppliers' invoices arrive the same way, so purchases change too.</li></ul>
<h2>What to do now</h2>
<ol><li>Work out which date applies to you.</li><li>Clean your customer list: legal name, TRN, address and emirate.</li><li>Check that each item or service has a clear description and the right VAT treatment.</li><li>Ask your software vendor how it will connect to an accredited provider, and by when.</li><li>Choose the provider, then test with a few friendly customers before your go-live date.</li></ol>
<h2>If you invoice from Excel or Word</h2>
<p>This is the group with the most to change, because a document cannot be sent as structured data. Move to invoicing software a few months early. Do it well before your date, so your team learns one new thing at a time.</p>
<h2>Where we fit</h2>
<p>We are a software company, not an accredited service provider. We prepare your ERP or invoicing system to produce the right data and connect it to the provider you choose. See <a href="/ae/services/erp-crm-uae/">ERP and CRM in the UAE</a> or <a href="/ae/contact/">tell us what you invoice from today</a>.</p>
<p><small>Checked in December 2026. Confirm your dates with the Ministry of Finance or your tax adviser before you act.</small></p>
H],
['ae', 'arabic-english-website-uae', 'Websites', 'Arabic and English website for a UAE business: what to get right', 'Layout, translation, search and forms: the parts that go wrong when Arabic is added at the end.',
 'Arabic and English Website Checklist UAE | Corediva', 'Planning a bilingual website in the UAE? What to get right in right-to-left layout, translation, Google search, forms and WhatsApp, with a checklist.', <<<'H'
<p>Most weak Arabic websites were English websites first. The Arabic was added at the end, so the layout breaks, the menu is half translated and Google cannot tell the two versions apart. Plan for both languages from the first sketch and most of that goes away.</p>
<h2>Do you need Arabic?</h2>
<p>If you sell to government, to families, or in emirates outside Dubai, usually yes. If you sell software to international companies in a free zone, English may be enough to start. Look at the language your customers use when they message you on WhatsApp.</p>
<h2>Layout: mirror it, then check it</h2>
<ul><li>Text, menus and forms run from right to left.</li><li>Arrows, sliders and progress steps change direction.</li><li>Logos, phone numbers and card numbers do not.</li><li>Arabic needs a typeface made for it, often a little larger and with more space between lines.</li></ul>
<h2>Translation: translate the search, not the sentence</h2>
<p>People do not search in Arabic with a direct translation of your English keyword. Research the Arabic terms separately, and have a native speaker write the main pages. Machine translation is fine for a first draft, and never for the final page.</p>
<h2>Google: two pages, clearly linked</h2>
<ol><li>Give each language its own address, such as /en/ and /ar/.</li><li>Tell Google they are a pair with hreflang tags.</li><li>Translate the page title and description as well.</li><li>Do not switch language automatically by location. Let the visitor choose, and remember the choice.</li></ol>
<h2>Forms and WhatsApp</h2>
<p>Arabic names must save and print correctly in your CRM and on invoices. Test this early, because older systems often fail here. Send Arabic enquiries to someone who can answer in Arabic, or the page has made a promise the team cannot keep.</p>
<h2>Before you launch</h2>
<ul><li>Read every page in both languages on a phone.</li><li>Submit each form in Arabic and check the email that arrives.</li><li>Check the footer, error messages and cookie notice, which are the usual gaps.</li></ul>
<p>We build bilingual sites with right-to-left layout planned from the start. See <a href="/ae/services/web-development-uae/">web development in the UAE</a>, or look at <a href="/our-works/">websites we have built</a>.</p>
H],
['uk', 'making-tax-digital-software-2027', 'Tax', 'Making Tax Digital for Income Tax: is your software ready for April 2027?', 'Who joins in 2026, 2027 and 2028, what records you need, and when a spreadsheet is still enough.',
 'Making Tax Digital 2027 Software Checklist | Corediva', 'Making Tax Digital for Income Tax reaches £30,000 in April 2027 and £20,000 in 2028. Check when you join, what records you need and what software to use.', <<<'H'
<p>If you are a sole trader or landlord with income over £30,000, Making Tax Digital for Income Tax reaches you on 6 April 2027. You will need digital records and software that can send updates to HMRC each quarter.</p>
<h2>When you join</h2>
<table><thead><tr><th>Income from self-employment and property</th><th>Measured in tax year</th><th>You join on</th></tr></thead><tbody>
<tr><td>Over £50,000</td><td>2024-25</td><td>6 April 2026</td></tr>
<tr><td>Over £30,000</td><td>2025-26</td><td>6 April 2027</td></tr>
<tr><td>Over £20,000</td><td>2026-27</td><td>6 April 2028</td></tr>
</tbody></table>
<p>The figure is income before expenses, and you add both sources together. HMRC has a <a href="https://www.gov.uk/guidance/find-out-if-and-when-you-need-to-use-making-tax-digital-for-income-tax" target="_blank" rel="noopener">page to check whether and when you need to join</a>. Limited companies are not part of this scheme. VAT-registered businesses already follow Making Tax Digital for VAT.</p>
<h2>What you have to do</h2>
<ol><li>Keep a digital record of each sale and expense.</li><li>Send HMRC a summary every quarter.</li><li>Finish with a final declaration after the year ends.</li></ol>
<h2>Can you still use a spreadsheet?</h2>
<p>Yes, if bridging software sends the figures to HMRC for you. The totals must flow by a digital link, which means no retyping or copy and paste between files. It works for simple records. It gets risky when several people edit the file or when you invoice from somewhere else.</p>
<h2>Checklist for this winter</h2>
<ul><li>Add up your 2025-26 income from work and property.</li><li>Separate business and personal bank accounts if you have not already.</li><li>List every place a sale is recorded: till, website, invoices, marketplace.</li><li>Pick software from HMRC's list and run it beside your current method for a month.</li><li>Agree with your accountant who sends the quarterly updates.</li></ul>
<h2>When off-the-shelf software is enough</h2>
<p>For most sole traders it is, and you should buy it. Custom work makes sense when sales come from several systems that do not talk to each other. We connect those to one set of records that your accounting software can read. See <a href="/uk/services/erp-crm-uk/">ERP and CRM in the UK</a> or <a href="/uk/contact/">describe your setup</a>.</p>
<p><small>Checked in December 2026. This is general information, not tax advice.</small></p>
H],
['uk', 'uk-business-website-legal-requirements', 'Websites', 'What a UK business website must show by law', 'Company details, cookies, privacy, accessibility and online selling, in one checklist.',
 'UK Business Website Legal Requirements | Corediva', 'A plain checklist of what a UK business website must show: company details, privacy notice, cookie consent, accessibility and rules for selling online.', <<<'H'
<p>Many UK websites miss at least one thing they are required to show, and most of it takes an afternoon to fix. Here is the list, starting with the quickest.</p>
<h2>1. Company details</h2>
<p>A limited company must show its registered name, company number, registered office address and the part of the UK where it is registered. The footer is the usual place. If you are VAT-registered and sell online, show the VAT number too. A sole trader using a business name should show their own name and an address.</p>
<h2>2. Privacy notice</h2>
<p>If you have a contact form, you collect personal data. Tell people what you collect, why, who sees it, how long you keep it and how to complain to the Information Commissioner's Office. Copying another company's notice is a poor idea, because it will describe their systems and not yours.</p>
<h2>3. Cookies</h2>
<p>Cookies that make the site work do not need consent. Most analytics and all advertising cookies are different: the safe approach is to load them only after the visitor agrees. "Reject" should be as easy to press as "Accept".</p>
<h2>4. Accessibility</h2>
<p>The Equality Act 2010 expects service providers to make reasonable adjustments for disabled people, and that includes websites. Good first checks:</p>
<ul><li>Can you use the whole site with only a keyboard?</li><li>Do images that carry meaning have a text description?</li><li>Is there enough contrast between the text and its background?</li><li>Does every form field have a visible label?</li></ul>
<h2>5. If you sell online</h2>
<ul><li>Show the full price, including VAT and delivery, before the customer pays.</li><li>Say who you are and how to reach you, with an email address.</li><li>Explain the 14-day right to cancel for most consumer purchases.</li><li>Make the final button clear that pressing it means paying.</li><li>Send a confirmation by email.</li></ul>
<h2>6. Marketing emails</h2>
<p>Do not add people to a list because they filled in a contact form. Ask separately, keep a record of the answer, and put an unsubscribe link in every email.</p>
<h2>Make it part of the build</h2>
<p>These cost almost nothing when they are planned and far more when they are added later. We include them in the scope of every site. See <a href="/uk/services/web-development-uk/">web development in the UK</a>, or <a href="/uk/contact/">send us your address</a> and we will tell you what is missing.</p>
<p><small>Checked in December 2026. This is general information, not legal advice.</small></p>
H],
];

foreach ($posts as [$cc, $slug, $cat, $title, $excerpt, $metaTitle, $metaDesc, $body]) {
    $cid = (int) get_country($cc)['id'];
    db_exec(
        'INSERT INTO blog_posts (slug, country_id, category, title, excerpt, body, author, published_at, meta_title, meta_description, is_published) VALUES (?,?,?,?,?,?,?,?,?,?,1)
         ON DUPLICATE KEY UPDATE country_id=VALUES(country_id), category=VALUES(category), title=VALUES(title), excerpt=VALUES(excerpt), body=VALUES(body), meta_title=VALUES(meta_title), meta_description=VALUES(meta_description)',
        [$slug, $cid, $cat, $title, $excerpt, $body, 'Corediva engineering team', '2026-12-28 09:00:00', $metaTitle, $metaDesc]
    );
    // A link to a page that is not on disk would ship a 404.
    preg_match_all('~href="/([a-z-/]+)/"~', $body, $m);
    foreach ($m[1] as $path) {
        assert(is_file(doc_root() . '/' . $path . '.php'), "$slug links to missing /$path/");
    }
    echo "$cc $slug: ", str_word_count(strip_tags($body)), " words\n";
}
