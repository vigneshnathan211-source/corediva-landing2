<?php
/**
 * Writes separate copy for the five main services in India, the UAE and the
 * UK, so the three pages stop sharing the same text. Section types, order and
 * photos stay as they are; headings, text and questions are replaced.
 *
 * Re-running overwrites these 15 pages, so edit them here or stop running it
 * once the copy is maintained in the admin panel.
 *   php tools/load-local-service-copy.php
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') { exit; }

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

/*
 * Each entry: h1, intro, local, grid [heading, subheading, 3 x [title, text]],
 * feature [heading, text], steps [heading, 3 x [title, text]],
 * included [heading, 5 lines], cta [heading, text], faq 4 x [question, answer].
 */
$copy = [

'web-development' => [
    'in' => [
        'h1'    => 'Website development in India, from a team you can visit in Trichy.',
        'intro' => 'Company websites, online stores and customer portals, built in Tiruchirapalli and priced in rupees before work starts.',
        'local' => 'Most Indian visitors arrive on a phone, often on mobile data, so we test on a mid-range Android before a desktop. Forms and buttons lead to WhatsApp or a call, because that is how many buyers here prefer to ask. If you are in or near Trichy or Coimbatore, we can meet you and photograph your premises.',
        'grid'  => ['What Indian businesses ask us to build', 'Three common starting points.', [
            ['Company website', 'Your services, plants, clients and certificates, laid out so a purchase manager can shortlist you.'],
            ['Online store', 'UPI, cards and cash on delivery, with GST shown by item and orders sent to your billing software.'],
            ['Dealer or customer portal', 'Dealers check stock, place orders and download invoices without calling your office.'],
        ]],
        'feature' => ['GST handled in the store, not after it', 'Each product carries its HSN code and tax rate. The store works out CGST and SGST or IGST from the delivery state, and the invoice matches what your accountant files.'],
        'steps' => ['From first call to launch', [
            ['Scope and price', 'We list the pages, the languages and the systems to connect, then send a fixed price in rupees.'],
            ['Build in the open', 'You get a private link from the first week and can comment on real pages.'],
            ['Launch and hand over', 'We move your domain and email safely, and train one person to edit the site.'],
        ]],
        'included' => ['Every website includes', [
            'Pages in English and, if you need them, Tamil, Hindi or another language you supply',
            'Click-to-WhatsApp and click-to-call on every page',
            'An admin panel your office can use without a developer',
            'SSL, daily backups and a .in or .com domain in your name',
            'Search titles, sitemap and Google Business Profile link',
        ]],
        'cta' => ['Tell us what your current site gets wrong', 'Send the address and two sites you like. We reply within 4 hours on business days.'],
        'faq' => [
            ['How much does a website cost in India?', 'It depends on the number of pages, languages, payment options and connected systems. We list these with you and give one fixed price in rupees, plus GST, before you commit.'],
            ['Can customers pay by UPI?', 'Yes. We connect a payment gateway that offers UPI, cards and net banking. The gateway account is in your company name, so the money goes straight to you.'],
            ['Do I own the website?', 'Yes. The domain, hosting account and content are in your name, and the code is handed over at the end of the project.'],
            ['Does my site need a privacy notice under the DPDP Act?', 'If you collect names or phone numbers, plan for it now. The main duties under the DPDP Rules apply from May 2027. We add a clear notice and a consent step to your forms.'],
        ],
    ],
    'ae' => [
        'grid'  => ['Built for how the UAE buys', 'Pick the one closest to your business.', [
            ['Company site in two languages', 'English and Arabic pages with their own addresses, so Google can show the right one.'],
            ['Store in dirhams', 'Prices with 5% VAT, card payments, and delivery options by emirate.'],
            ['Property, clinic or service booking', 'Visitors choose a branch, a time and a language, and your team gets the request on WhatsApp.'],
        ]],
        'feature' => ['Arabic that reads like Arabic', 'Right-to-left pages are designed on their own, not flipped at the end. Menus, forms and numbers are checked by someone who reads the language before the site goes live.'],
        'steps' => ['How we work with a UAE client', [
            ['One call, then a written scope', 'We agree pages, languages and who writes the Arabic, then quote in AED.'],
            ['Weekly reviews on Gulf time', 'You see progress every week by video call, during your working hours.'],
            ['Go live with a fallback', 'The old site stays ready until the new one has run cleanly for a few days.'],
        ]],
        'included' => ['What you receive', [
            'Matching English and Arabic layouts, if you choose both',
            'WhatsApp enquiry buttons that record which page the visitor was on',
            'VAT-ready totals and a TRN field where you sell online',
            'Consent for analytics and advertising tags',
            'A handover session and written notes for your staff',
        ]],
        'cta' => ['Planning a new site or a second language?', 'Tell us your emirate, your languages and your deadline. We reply within 4 hours on business days.'],
        'faq' => [
            ['Do I need an Arabic version of my website?', 'It depends on who you sell to. Government buyers and many families expect Arabic. A company selling software to international firms may start with English. We help you decide from the enquiries you already receive.'],
            ['Can you add Arabic to my existing English site?', 'Often, yes. We first check whether the design can run right to left. If it cannot, rebuilding the main templates is usually cleaner than patching each page.'],
            ['Can we meet in person?', 'We have a company representative in the UAE, and the engineers work from India. Most reviews happen by video call on Gulf Standard Time.'],
            ['Will you register a .ae domain for us?', 'We guide you through it and set it up. The domain is registered to your company, so you always control it.'],
        ],
    ],
    'uk' => [
        'h1'    => 'Websites for UK businesses that load fast and get the legal details right.',
        'intro' => 'Company sites, shops and booking systems, quoted in pounds at a fixed price.',
        'local' => 'A UK site has more to get right than its design: company details in the footer, cookie consent that works, and pages that people can use with a keyboard or a screen reader. We put these in the scope at the start. You work with the engineer who builds the site, and we hold calls in your working day.',
        'grid'  => ['Sites we build for UK companies', 'Each one starts with what a visitor needs to do.', [
            ['Service company site', 'Clear services, areas covered and prices where you publish them, with a short enquiry form.'],
            ['Online shop', 'VAT-inclusive prices, Royal Mail or courier rates, and returns that follow consumer rules.'],
            ['Booking and client area', 'Customers book, pay a deposit and see their history, and staff stop answering the same calls.'],
        ]],
        'feature' => ['Accessible from the first design', 'Good contrast, visible labels, keyboard access and text that can be enlarged are design decisions, not fixes for later. We check the main journeys against WCAG 2.2 AA before launch.'],
        'steps' => ['What happens, and when you decide', [
            ['Agree the scope', 'You get a list of pages, features and exclusions with one price in pounds.'],
            ['Review real pages', 'We build the hardest page first, so you judge the design on something real.'],
            ['Check and launch', 'We test speed, forms, consent and accessibility, then publish at a quiet time for your business.'],
        ]],
        'included' => ['In the price', [
            'Registered company details, privacy notice and cookie controls in place',
            'WCAG 2.2 AA checks on the main journeys',
            'Redirects from your old pages, so you keep your search rankings',
            'Editing tools and a recorded training session',
            'Hosting set up in your own account, with backups',
        ]],
        'cta' => ['Send us your current site', 'We will tell you the three things we would fix first. We reply within 4 hours on business days.'],
        'faq' => [
            ['What must a UK company website show?', 'A limited company must show its registered name, number, registered office and place of registration. Most sites also need a privacy notice and cookie consent. We build these in.'],
            ['Will a new site lose my Google rankings?', 'It should not, if the move is planned. We map each old address to its new page, keep the content that ranks, and check Search Console after launch.'],
            ['Is your team in the UK?', 'We have a company representative in the UK. The engineers work from India and overlap with most of the UK working day.'],
            ['Can you take over a site another agency built?', 'Yes. We review the code and hosting first, then tell you whether to keep it, repair it or rebuild it.'],
        ],
    ],
],

'erp-crm' => [
    'in' => [
        'h1'    => 'ERP and CRM software for Indian businesses, with GST built in.',
        'intro' => 'Billing, stock, purchase, accounts and sales follow-up on one record, shaped around how your team already works.',
        'local' => 'Many firms we talk to run Tally for accounts, Excel for stock and WhatsApp for orders. We do not ask you to drop all three at once. The ERP can take over orders and stock first and pass vouchers to Tally, so your accountant keeps working while the rest moves across.',
        'grid'  => ['Where Indian companies start', 'Begin with one and add the rest later.', [
            ['Order to invoice', 'Quotation, sales order, delivery challan and GST invoice, without typing the items again.'],
            ['Stock across godowns', 'Transfers, batches and reorder levels, with one count that every branch can see.'],
            ['Sales follow-up', 'Enquiries from IndiaMART, your website and calls land in one list with an owner and a next date.'],
        ]],
        'feature' => ['E-invoice and e-way bill from the same screen', 'If your turnover has crossed ₹5 crore, B2B invoices need an IRN. The system sends the invoice to the portal when you save it, prints the QR code and lists anything the portal rejects.'],
        'steps' => ['How we move you off spreadsheets', [
            ['Follow one real order', 'We sit with the people who do the work and trace an order from enquiry to payment.'],
            ['Run both for a month', 'Old and new run side by side until the stock and balances agree.'],
            ['Switch branch by branch', 'One location goes first, and its team helps train the next.'],
        ]],
        'included' => ['Included in the build', [
            'HSN and SAC codes, with the CGST, SGST and IGST split',
            'Import of parties, items and opening balances from Excel or Tally',
            'Roles, so a storekeeper does not see margins',
            'Daily sales, stock and outstanding reports on your phone',
            'Training at your site in or near Trichy and Coimbatore, online elsewhere',
        ]],
        'cta' => ['Show us one order from start to finish', 'Send us the forms or sheets you use. We will tell you what to automate first.'],
        'faq' => [
            ['Can the ERP work with Tally?', 'Yes. Your accountant can keep Tally while the ERP handles orders and stock. We pass sales and purchase vouchers across and check that the totals match.'],
            ['Do I need e-invoicing?', 'You do if your turnover has crossed ₹5 crore in any year since 2017-18. From ₹10 crore, each invoice must also reach the portal within 30 days.'],
            ['Is a small shop better off with something simpler?', 'Usually, yes. Billbook, our own GST billing product, covers the counter, stock and ledgers and is free to try for 15 days.'],
            ['How do you price an ERP?', 'By the modules, the number of records to move and the systems to connect. You get a fixed price for each stage, so you can stop after any of them.'],
        ],
    ],
    'ae' => [
        'grid'  => ['For traders, contractors and distributors', 'The parts UAE companies usually need first.', [
            ['Import and landed cost', 'Purchase in one currency, sell in another, and add freight and customs to the true cost of each item.'],
            ['Branches and warehouses', 'Mainland and free zone companies kept apart, with one view for the owner.'],
            ['Project and contract billing', 'Progress claims, retention and variations tracked against each contract.'],
        ]],
        'feature' => ['Ready for e-invoicing in 2027', 'Businesses with revenue of AED 50 million or more start on 1 January 2027, and the rest on 1 July 2027. We prepare your customer records, tax fields and invoice data, then connect the system to the accredited provider you choose.'],
        'steps' => ['Our route to go-live', [
            ['Map companies and tax', 'We list each licence, TRN, branch and currency before we design anything.'],
            ['Set up and load data', 'Suppliers, items and balances are cleaned, then loaded into a test copy for you to check.'],
            ['Close one month together', 'We stay with your accountant through the first month end and VAT return.'],
        ]],
        'included' => ['What the system covers', [
            'AED ledger with purchases and sales in other currencies',
            'Tax invoices with TRN and VAT by line',
            'Separate books for each licence, with a combined report',
            'Post-dated cheque tracking with reminders',
            'Approvals by amount for purchases and discounts',
        ]],
        'cta' => ['Is your invoicing ready for 2027?', 'Tell us what you invoice from today. We will list what has to change and by when.'],
        'faq' => [
            ['When does UAE e-invoicing start for my company?', 'On 1 January 2027 if your revenue is AED 50 million or more, and on 1 July 2027 if it is lower. Confirm your date with the Ministry of Finance or your tax adviser.'],
            ['Are you an accredited e-invoicing provider?', 'No. We prepare your ERP and connect it to an accredited service provider that you appoint.'],
            ['Can one system run several trade licences?', 'Yes. Each company keeps its own books, TRN and invoice numbers, and you can see the group together.'],
            ['Can staff use it in Arabic?', 'Customer documents can be printed in English and Arabic. We agree which screens need Arabic during scoping.'],
        ],
    ],
    'uk' => [
        'h1'    => 'ERP and CRM for UK firms that have outgrown spreadsheets and Xero add-ons.',
        'intro' => 'Quotes, jobs, stock and customer records in one system, connected to the accounts package your bookkeeper uses.',
        'local' => 'We rarely suggest replacing Xero, Sage or QuickBooks. They do accounts well and already file VAT. What is usually missing is everything before the invoice: quotes, jobs, stock and follow-up. We build that part and send finished invoices to your accounts, so your accountant sees no change.',
        'grid'  => ['The gaps we fill', 'What sits between an enquiry and your accounts.', [
            ['Quotes and jobs', 'A quote becomes a job, the job collects time and materials, and the invoice writes itself.'],
            ['Stock and purchasing', 'See what is on the shelf, what is on order and what each job has used.'],
            ['Customer history', 'Calls, emails, quotes and complaints in one place, so anyone can pick up the phone.'],
        ]],
        'feature' => ['A digital link all the way to HMRC', 'Making Tax Digital expects figures to pass between systems without retyping. We send each invoice and its VAT code straight to your accounts software, and that software files the return.'],
        'steps' => ['How the project runs', [
            ['Count the retyping', 'We list every place the same detail is entered twice. That list becomes the scope.'],
            ['Build the busiest part first', 'One team starts using it early, and you see whether it saves time.'],
            ['Move the history', 'Customers, open quotes and stock move over a weekend, with a way back if needed.'],
        ]],
        'included' => ['Every build comes with', [
            'A two-way link to Xero, Sage or QuickBooks, where their interface allows it',
            'VAT rates, reverse charge and CIS fields if you need them',
            'Access by role, with a log of who changed what',
            'Data retention settings to support UK GDPR',
            'A full export of your data whenever you ask',
        ]],
        'cta' => ['Where do you type the same thing twice?', 'Tell us, and we will say whether it needs software or just a setting you have not found.'],
        'faq' => [
            ['Do I have to leave Xero or Sage?', 'No. We usually keep your accounts package and connect to it. Your bookkeeper carries on as before.'],
            ['Is the system ready for Making Tax Digital?', 'It keeps digital records and passes them to your accounts software without retyping. That software sends the VAT return to HMRC.'],
            ['Where is our data stored?', 'In a hosting region we agree with you, including the UK. We put the location and who can access it in the contract.'],
            ['What if we stop working with you?', 'You keep the code and a full copy of the data. We write handover notes, so another developer can take over.'],
        ],
    ],
],

'ai-solutions' => [
    'in' => [
        'h1'    => 'WhatsApp chatbots and AI for Indian sales and support teams.',
        'intro' => 'Answer common questions at once, collect the details that matter, and pass serious buyers to your team.',
        'local' => 'Indian customers write the way they speak, in English, Hindi, Tamil or a mix of them, often as a voice note. We collect real messages from your business and test the bot on those before anyone else sees it. If it is not sure, it says so and calls a person.',
        'grid'  => ['Jobs a bot does well here', 'Start with one of these.', [
            ['Price and stock questions', 'It answers from your live price list, so nobody sends last month\'s PDF.'],
            ['Lead sorting', 'It asks for the city, quantity and timeline, then sends the lead to the right salesperson.'],
            ['Order and payment updates', 'It gives delivery status and balance due, and shares a UPI payment link.'],
        ]],
        'feature' => ['It knows when to stop', 'You decide what the bot may answer. Discounts, complaints and anything it does not recognise go to a person, along with the whole conversation, so the customer never has to start again.'],
        'steps' => ['How we set up your bot', [
            ['Read your real chats', 'We take a month of messages and group the questions. The top twenty usually cover most of the work.'],
            ['Test with your staff', 'Your team tries to break it for a week, and we fix what they find.'],
            ['Open it slowly', 'It starts after office hours, then moves to daytime once you trust it.'],
        ]],
        'included' => ['You get', [
            'WhatsApp Business Platform setup in your company name',
            'Replies in the languages your customers use',
            'A shared inbox, so staff can take over a chat',
            'Leads saved to your CRM or a Google Sheet',
            'A weekly list of questions the bot could not answer',
        ]],
        'cta' => ['Send us ten questions customers ask every day', 'We will tell you which ones a bot can handle, and which it should not.'],
        'faq' => [
            ['Can the bot reply in Tamil or Hindi?', 'Yes, and in mixed messages such as Tamil written in English letters. We test it on your own chats before launch.'],
            ['Do I need a new WhatsApp number?', 'You can use a new number or move your existing business number. Meta sets the rules for moving a number, and we explain them before you choose.'],
            ['What does WhatsApp charge?', 'Meta charges for some message types, and the rates change. We show the current rates in your quote. They are listed separately from our own fee.'],
            ['Is customer data used to train AI?', 'We use providers and settings that do not train on your chats. You decide how long conversations are kept.'],
        ],
    ],
    'ae' => [
        'grid'  => ['What it can take off your team', 'Common first uses in the UAE.', [
            ['Property and rental enquiries', 'It asks about area, budget and move-in date, then books a viewing with an agent.'],
            ['Clinic and salon bookings', 'It offers free times, confirms the branch and sends a reminder.'],
            ['Trade enquiries', 'It takes the part number and quantity, and prepares a quote for your team to approve.'],
        ]],
        'feature' => ['One bot, two languages, one record', 'A customer can start in Arabic and finish in English. The bot replies in the language of each message, and your CRM keeps a single conversation that your team can read.'],
        'steps' => ['Setting up an assistant', [
            ['Choose one busy question', 'We start with the one that costs your team the most time.'],
            ['Write both languages', 'Arabic answers are written and checked by a person, not only translated.'],
            ['Watch the first month', 'We read the handovers with you every week and correct the answers.'],
        ]],
        'included' => ['The setup includes', [
            'English and Arabic replies checked by a reader of each',
            'Working hours for each branch, with weekend rules',
            'Handover to a person on WhatsApp or by phone',
            'Conversation history in your CRM',
            'Consent wording and a deletion schedule you approve',
        ]],
        'cta' => ['How many enquiries arrive after closing time?', 'Tell us, and we will show you what an assistant could do with them.'],
        'faq' => [
            ['Does the chatbot understand Gulf Arabic?', 'It handles common dialect and mixed messages well, but not perfectly. We test it with real messages from your customers, and it passes unclear ones to a person.'],
            ['Can it send property or product photos?', 'Yes. It can send photos, a location pin and a PDF brochure through WhatsApp.'],
            ['Can customers still reach a person?', 'Always. They can ask for one at any time, and you set who receives the chat at each hour.'],
            ['How do you handle personal data?', 'We plan consent, storage and deletion around the UAE Personal Data Protection Law. Companies in DIFC and ADGM follow their own rules, so tell us if you are based there.'],
        ],
    ],
    'uk' => [
        'h1'    => 'AI assistants for UK teams, with a person in charge of every decision that matters.',
        'intro' => 'Website and email assistants that answer routine questions, draft replies and tidy up admin.',
        'local' => 'UK buyers often start with email or a web form, not WhatsApp, so that is usually where we begin. We record what data the assistant sees, why, and for how long, in a form you can use for your data protection impact assessment. If a decision affects someone\'s job, credit or care, a person makes it.',
        'grid'  => ['Sensible first projects', 'Small, measurable and easy to switch off.', [
            ['Draft replies to email', 'It reads the message, finds the answer in your own documents and drafts a reply for staff to send.'],
            ['Website questions', 'It answers from your published pages and shows which page the answer came from.'],
            ['Paperwork', 'It pulls dates, totals and names from PDFs into your system, and flags what it is unsure of.'],
        ]],
        'feature' => ['Answers you can check', 'The assistant works from documents you approve and links to the source. If the answer is not there, it says so. You can read every conversation and correct it.'],
        'steps' => ['A careful way to start', [
            ['Pick a task and a number', 'For example, how long a reply takes today. We measure it before we build anything.'],
            ['Pilot with one team', 'Four weeks of real work, with every answer reviewed by a person.'],
            ['Decide on evidence', 'You see the time saved and the mistakes made, then choose to widen it or stop.'],
        ]],
        'included' => ['What we hand over', [
            'A record of data used, purpose and retention',
            'Notes to support your data protection impact assessment',
            'Clear wording that tells people they are talking to an AI',
            'A log of each answer and its source',
            'An off switch your staff can use',
        ]],
        'cta' => ['Have a task you think AI could do?', 'Describe it in two lines. If a simpler fix would work, we will say so.'],
        'faq' => [
            ['Do we have to tell people they are talking to AI?', 'We always do, at the start of the conversation. It is fair to your customers and it supports your transparency duties under UK GDPR.'],
            ['Do we need a data protection impact assessment?', 'Often, yes, when new technology handles personal data. We provide the technical details, and your data protection lead signs it off.'],
            ['Will it make things up?', 'It can make mistakes, as any AI can. We limit it to your approved documents, show the source, and keep a person in the loop for anything that matters.'],
            ['Can it work inside Microsoft 365?', 'Yes. We can connect it to Outlook, Teams and SharePoint while keeping your existing access rights.'],
        ],
    ],
],

'digital-marketing' => [
    'in' => [
        'h1'    => 'SEO and Google Ads for Indian businesses, measured in calls and enquiries.',
        'intro' => 'We work on the searches your buyers make in your city, and report what each one brought in.',
        'local' => 'Search is local here. Someone in Coimbatore looking for a fabricator wants one nearby, not in Delhi. We build pages for the cities you serve, keep your Google Business Profile active and track calls and WhatsApp messages as well as forms, because most Indian enquiries never touch a form.',
        'grid'  => ['Where the work goes', 'Set by what your buyers search for.', [
            ['City and service pages', 'A useful page for each place you truly serve, not a copy with the city name changed.'],
            ['Google Business Profile', 'Photos, categories, reviews and answers, kept current every month.'],
            ['Ads with a limit', 'A daily budget in rupees, with searches from students and job seekers filtered out.'],
        ]],
        'feature' => ['Know which rupee worked', 'Calls, WhatsApp chats and forms are linked to the search or ad that started them. Your monthly report leads with enquiries and cost for each enquiry, and rankings come after that.'],
        'steps' => ['The first 90 days', [
            ['Month one: repair', 'We fix speed, broken pages, titles and tracking.'],
            ['Month two: publish', 'We write the pages your buyers search for and cannot find on your site.'],
            ['Month three: push', 'We put the budget behind what brought enquiries and stop the rest.'],
        ]],
        'included' => ['Each month you get', [
            'New or improved pages, written by a person',
            'Google Business Profile updates and review replies for you to approve',
            'Call and WhatsApp tracking',
            'A one-page report in plain English',
            'A short call to agree next month\'s work',
        ]],
        'cta' => ['Which search should you be found for?', 'Send us three. We will check where you stand and what it would take.'],
        'faq' => [
            ['How long does SEO take in India?', 'Local searches often start to move in two to four months. Competitive national terms take longer. Nobody can guarantee a position on Google, and we do not.'],
            ['Should I run ads or SEO first?', 'If you need enquiries this month, start with ads. Run SEO alongside, so you depend on ads less each quarter.'],
            ['Do you manage Instagram and Facebook?', 'Yes, where your buyers use them. For industrial products we often suggest LinkedIn, IndiaMART and search first.'],
            ['Who owns the ad account?', 'You do. We work inside your Google and Meta accounts, and you keep them and their history if you leave.'],
        ],
    ],
    'ae' => [
        'grid'  => ['Marketing for a mixed market', 'Different people, different searches.', [
            ['Search in two languages', 'Arabic and English keywords researched separately, each with its own page.'],
            ['Google Ads by emirate', 'Budgets split by location, so Abu Dhabi enquiries do not pay for Dubai clicks.'],
            ['Maps and reviews', 'A complete profile for each branch, with reviews requested at the right moment.'],
        ]],
        'feature' => ['Plan for the calendar here', 'Ramadan, summer travel and the exhibition season all change what people search for. We plan pages and budgets ahead of those weeks, instead of reacting once they have started.'],
        'steps' => ['How we begin', [
            ['Check what you own', 'Domain, analytics, ad accounts and profiles, and who holds the passwords.'],
            ['Choose ten searches', 'We agree the ones worth money to you, in each language.'],
            ['Report every month', 'Enquiries first, then cost, then rankings, on a call in your working week.'],
        ]],
        'included' => ['Your monthly plan covers', [
            'Pages or articles in the languages you choose',
            'Ad management with spend shown separately from our fee',
            'Google profile updates for each branch',
            'Tracking for calls, forms and WhatsApp',
            'A yearly plan built around local seasons and trade shows',
        ]],
        'cta' => ['Tell us where your enquiries come from today', 'We will show you which searches you are missing, in Arabic and in English.'],
        'faq' => [
            ['Is SEO worth it in Dubai if ads are so expensive?', 'That is a good reason to do it. High click prices make each unpaid visit more valuable. It takes months, so most clients run both at first.'],
            ['Do you write Arabic content?', 'Yes. A person who reads Arabic checks every page. We research Arabic searches on their own, because people rarely search with a direct translation.'],
            ['Do online ads need a permit in the UAE?', 'Some activities, such as healthcare, need approval before you advertise, and rules for social media promotion have tightened. Check with the authority for your sector. We build approval time into the plan.'],
            ['Can you follow leads from ads into our CRM?', 'Yes. Each lead carries its campaign and language, so you can see which ones became customers.'],
        ],
    ],
    'uk' => [
        'h1'    => 'SEO for UK companies that want enquiries, not a ranking report.',
        'intro' => 'Technical fixes, useful pages and honest reporting from the people who also build the websites.',
        'local' => 'Many UK service searches are for a town or county, and the results are full of directories. We look for the questions those directories answer badly and answer them properly on your site. Analytics runs only with consent, so we also use Search Console and enquiry records, which do not depend on cookies.',
        'grid'  => ['What we work on', 'In the order that usually pays back.', [
            ['Technical repair', 'Speed, duplicate pages, broken links and pages Google cannot read.'],
            ['Pages worth finding', 'Clear answers on price, process and area covered, written with your own staff.'],
            ['Local reputation', 'Your Google profile, consistent details in directories, and a fair way to ask for reviews.'],
        ]],
        'feature' => ['Written with the people who do the work', 'We interview your engineer, surveyor or adviser for half an hour and turn it into a page. It is quicker than a content brief and harder for a competitor to copy, and AI search tools can quote it as a clear answer.'],
        'steps' => ['How a campaign develops', [
            ['Audit in plain English', 'A short list of problems, sorted by what they cost you.'],
            ['Fix, then write', 'The technical work comes first, so new pages are not wasted.'],
            ['Review each quarter', 'We compare enquiries with the quarter before and agree what to stop.'],
        ]],
        'included' => ['Part of every plan', [
            'Technical fixes made by us, not a list sent to your developer',
            'New pages agreed with you before we write them',
            'Search Console and enquiry reporting that works without cookies',
            'Google Business Profile management',
            'A written scope, so you know what is and is not included',
        ]],
        'cta' => ['Want a second opinion on your SEO?', 'Send your site and your last report. We will tell you what we would keep.'],
        'faq' => [
            ['How much should a small UK firm spend on SEO?', 'Start from what a new customer is worth to you. If one is worth a few hundred pounds, a small local plan may be enough. We will say so if SEO is the wrong place for your budget.'],
            ['Can we run Google Analytics without a cookie banner?', 'Not in its usual form, because it sets cookies that are not essential. We load it after consent, or use a tool that works without cookies.'],
            ['Do you buy links?', 'No. Bought links break Google\'s rules, and you carry the risk. We earn them through suppliers, trade bodies, local press and useful pages.'],
            ['Will AI answers replace search traffic?', 'Some simple questions are already answered on the results page. We focus on questions where people still want a supplier, and we structure pages so AI tools can cite you.'],
        ],
    ],
],

'managed-it-services' => [
    'in' => [
        'h1'    => 'Managed IT services in India, with engineers who can come to your office.',
        'intro' => 'Support, monitoring and backups for offices and factories, on one annual contract in rupees.',
        'local' => 'Power cuts, shared broadband and one overworked office computer cause more downtime here than hackers do. We check the UPS, the second internet line and the backup before we talk about new servers. Around Trichy and Coimbatore we visit in person. Elsewhere we work remotely, with a local technician when hardware needs hands.',
        'grid'  => ['What we look after', 'For offices from five computers upwards.', [
            ['Computers and printers', 'Setup, updates, licences and the daily small problems.'],
            ['Tally and ERP servers', 'Backups tested every month, and safe remote access for your accountant.'],
            ['Network and CCTV', 'Wi-Fi, firewall, cameras and a backup line that takes over by itself.'],
        ]],
        'feature' => ['A backup is only real once it has been restored', 'Each month we restore a file or a company database from your backup and record the result. If it fails, you hear it from us and not on the day you need it.'],
        'steps' => ['How a contract starts', [
            ['Visit and list', 'We record every device, licence, password owner and warranty date.'],
            ['Fix the risks first', 'Missing backups, expired antivirus and shared passwords come before anything new.'],
            ['Settle into a routine', 'One number to call, monthly checks and a yearly budget with no surprises.'],
        ]],
        'included' => ['The annual contract covers', [
            'Phone, WhatsApp and remote support on Indian working hours',
            'Site visits around Trichy and Coimbatore',
            'Monthly restore test with a written result',
            'Antivirus, updates and licence renewals tracked',
            'A list of your equipment that you keep',
        ]],
        'cta' => ['When did you last test a backup?', 'If the answer is never, start there. Tell us what you run and we will check it.'],
        'faq' => [
            ['What does an annual maintenance contract cost?', 'We price by the number of computers, servers and sites after a short survey. You get one yearly figure in rupees, plus GST, with exclusions written down.'],
            ['Do you support offices outside Tamil Nadu?', 'Yes, remotely. For hardware we arrange a technician near you and guide the work remotely.'],
            ['Can you support Tally on a server or in the cloud?', 'Yes. We set it up for several users, back it up every day and give your accountant secure access. Tally licences stay in your name.'],
            ['What do we do if we are hacked?', 'Call us and disconnect the affected computer. CERT-In rules require many incidents to be reported within six hours, so we help you keep the records you need.'],
        ],
    ],
    'ae' => [
        'grid'  => ['Support for growing UAE offices', 'Head office, branches and people on the road.', [
            ['New staff, ready on day one', 'Laptop, email, access and phone set up before they arrive.'],
            ['Branch offices', 'Each branch on the same security and the same support line.'],
            ['Vendors handled', 'We deal with telecom, printer and software suppliers for you.'],
        ]],
        'feature' => ['People leave, access should too', 'Staff turnover is a real security risk. When someone leaves, we close email, files, WhatsApp Business and remote access on the same day, and keep their work for the next person.'],
        'steps' => ['Changing over to us', [
            ['Collect the keys', 'Domain, Microsoft, firewall and hosting accounts are moved into your company\'s name.'],
            ['Two weeks of overlap', 'We work beside your current provider, so nothing is dropped.'],
            ['Monthly report', 'Tickets, causes and what we suggest changing, on one page.'],
        ]],
        'included' => ['Your plan includes', [
            'Remote support on Gulf Standard Time, Monday to Friday',
            'Joining and leaving checklists for every employee',
            'Microsoft 365 administration and licence clean-up',
            'Backup of email and files, not only servers',
            'A hardware partner for on-site work when it is needed',
        ]],
        'cta' => ['Changing provider, or have none?', 'Tell us how many people and branches you have. We reply within 4 hours on business days.'],
        'faq' => [
            ['Do you send engineers to our office in Dubai?', 'Most problems are solved remotely. For cabling or hardware we arrange a local technician and guide the work.'],
            ['Can you support us at weekends?', 'Standard cover is Monday to Friday. Weekend cover for shops, clinics and restaurants can be added to the contract.'],
            ['Our last IT company will not give us the passwords. Can you help?', 'Usually. Your company can recover domain, Microsoft and hosting accounts by proving ownership. We prepare the requests and you sign them.'],
            ['Do you cover computers in a free zone and on the mainland?', 'Yes. One contract can cover both, with separate invoices if each licence needs its own.'],
        ],
    ],
    'uk' => [
        'h1'    => 'IT support for small UK businesses, and help getting ready for Cyber Essentials.',
        'intro' => 'A named engineer, sensible security and one monthly price per person.',
        'local' => 'More UK customers and insurers now ask for proof of basic security, and Cyber Essentials is the usual answer. We bring your computers, accounts and updates up to that standard and keep them there, so the yearly certificate is a formality. An accredited body does the assessment itself.',
        'grid'  => ['What we run for you', 'Remote first, for teams of about 5 to 100.', [
            ['Everyday support', 'Passwords, email, laptops and the printer, with a real reply from someone who knows your setup.'],
            ['Microsoft 365', 'Accounts, sharing, Teams and backups, with old licences removed.'],
            ['Security basics', 'Updates, multi-factor sign-in and device encryption on every machine, including the ones at home.'],
        ]],
        'feature' => ['Ready before the questionnaire arrives', 'When a customer sends a security form, you should not need a week to answer it. We keep a current record of your devices, updates and access rules, so most answers are already written.'],
        'steps' => ['The first two months', [
            ['Week one: find out', 'We list devices, accounts and who has admin rights. There are always more than expected.'],
            ['Weeks two to six: tidy', 'We remove old accounts, turn on multi-factor sign-in and fix updates.'],
            ['After that: steady', 'Support, monitoring and a review each quarter, with costs agreed in advance.'],
        ]],
        'included' => ['For each person, each month', [
            'Support in hours that overlap your working day, by phone, email or Teams',
            'Updates and security monitoring for their devices',
            'Microsoft 365 account and backup management',
            'Preparation for Cyber Essentials each year',
            'Help with phishing, including short staff training',
        ]],
        'cta' => ['Asked for Cyber Essentials by a customer?', 'Tell us the deadline and how many people you have. We will say honestly whether it can be done in time.'],
        'faq' => [
            ['Can you certify us for Cyber Essentials?', 'No, an accredited certification body does that. We do the preparation, fix the gaps and help you complete the questionnaire.'],
            ['Do you support people working from home?', 'Yes. Laptops are managed wherever they are, and the same rules apply at home and in the office.'],
            ['What happens after a data breach?', 'We contain it, keep the evidence and help you assess it. Some breaches must be reported to the ICO within 72 hours, so call us straight away.'],
            ['Are you tied to one supplier?', 'No. We tell you what we would buy and why, and you can buy it wherever you like.'],
        ],
    ],
],
];

$cids = [];
foreach (['in', 'ae', 'uk'] as $code) {
    $cids[$code] = (int) get_country($code)['id'];
}

db()->beginTransaction();
foreach ($copy as $slug => $byCountry) {
    $sid = (int) db_value('SELECT id FROM services WHERE slug = ?', [$slug]);
    foreach ($byCountry as $code => $c) {
        $cid = $cids[$code];
        // The UAE pages already had their own headline and opening.
        if (isset($c['h1'])) {
            db_exec(
                'UPDATE service_content SET h1 = ?, intro = ?, local_proof = ? WHERE service_id = ? AND country_id = ? AND region_id = 0',
                [$c['h1'], '<p>' . $c['intro'] . '</p>', '<p>' . $c['local'] . '</p>', $sid, $cid]
            );
        }

        $pairs = static fn (array $rows): array => array_map(static fn (array $r): array => ['title' => $r[0], 'text' => $r[1]], $rows);
        $json  = static fn (array $v): string => json_encode($v, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $where = ' WHERE service_id = ? AND country_id = ? AND region_id = 0 AND section_type = ?';

        // Keep the icons already chosen for the three cards.
        $old  = json_decode((string) db_value('SELECT items FROM service_page_sections' . $where . ' LIMIT 1', [$sid, $cid, 'feature_grid']), true) ?: [];
        $grid = $pairs($c['grid'][2]);
        foreach ($grid as $i => &$card) {
            $card['icon'] = $old[$i]['icon'] ?? 'las la-check-circle';
        }
        unset($card);

        db_exec('UPDATE service_page_sections SET heading = ?, subheading = ?, items = ?' . $where, [$c['grid'][0], $c['grid'][1], $json($grid), $sid, $cid, 'feature_grid']);
        db_exec('UPDATE service_page_sections SET heading = ?, body = ?' . $where, [$c['feature'][0], '<p>' . $c['feature'][1] . '</p>', $sid, $cid, 'image_feature']);
        db_exec('UPDATE service_page_sections SET heading = ?, items = ?' . $where, [$c['steps'][0], $json($pairs($c['steps'][1])), $sid, $cid, 'process_steps']);
        db_exec('UPDATE service_page_sections SET heading = ?, items = ?' . $where, [$c['included'][0], $json($c['included'][1]), $sid, $cid, 'deliverables']);
        db_exec('UPDATE service_page_sections SET heading = ?, body = ?' . $where, [$c['cta'][0], '<p>' . $c['cta'][1] . '</p>', $sid, $cid, 'cta_banner']);

        db_exec('DELETE FROM faqs WHERE page_type = "service" AND reference_id = ? AND country_id = ?', [$sid, $cid]);
        foreach ($c['faq'] as $i => [$q, $a]) {
            db_exec('INSERT INTO faqs (page_type, reference_id, country_id, question, answer, sort_order, is_active) VALUES ("service", ?, ?, ?, ?, ?, 1)', [$sid, $cid, $q, $a, ($i + 1) * 10]);
        }

        $types = array_column(db_all('SELECT section_type FROM service_page_sections WHERE service_id = ? AND country_id = ? AND region_id = 0', [$sid, $cid]), 'section_type');
        assert(!array_diff(['feature_grid', 'image_feature', 'process_steps', 'deliverables', 'cta_banner', 'faq'], $types), "$slug/$code is missing a section");
    }
    echo "$slug: ", implode(', ', array_keys($byCountry)), "\n";
}
db()->commit();
