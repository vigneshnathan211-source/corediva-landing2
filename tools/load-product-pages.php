<?php
/**
 * Page sections and questions for the product pages that only had a hero and
 * one local paragraph. Safe to re-run: it replaces its own sections and
 * questions. Connect ERP for the UAE has its own loader (load-erp-uae.php).
 *   php tools/load-product-pages.php
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') { exit; }

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

// k scales the example prices to the local currency. tax: name, rate and item used in the invoice example.
$markets = [
    'ae' => ['cur' => 'AED ', 'k' => 4,  'city' => 'Dubai',        'city2' => 'Sharjah',    'msg' => 'WhatsApp',      'wage' => 25,  'ot' => 1.25, 'hours' => 176, 'period' => 'month',     'tax' => [['VAT, 5%', 5]],                      'job' => 'IT support, 2 days', 'foreign' => 'USD'],
    'us' => ['cur' => '$',    'k' => 1,  'city' => 'Austin',       'city2' => 'Dallas',     'msg' => 'SMS and email', 'wage' => 22,  'ot' => 1.5,  'hours' => 80,  'period' => 'two weeks', 'tax' => [['Texas sales tax, 8.25%', 8.25]],    'job' => 'Office chairs, 2',   'foreign' => 'EUR'],
    'uk' => ['cur' => '£',    'k' => 1,  'city' => 'Manchester',   'city2' => 'Leeds',      'msg' => 'WhatsApp',      'wage' => 16,  'ot' => 1.5,  'hours' => 160, 'period' => 'month',     'tax' => [['VAT, 20%', 20]],                    'job' => 'IT support, 2 days', 'foreign' => 'EUR'],
    'au' => ['cur' => 'A$',   'k' => 2,  'city' => 'Brisbane',     'city2' => 'Melbourne',  'msg' => 'WhatsApp',      'wage' => 34,  'ot' => 1.5,  'hours' => 76,  'period' => 'fortnight', 'tax' => [['GST, 10%', 10]],                    'job' => 'IT support, 2 days', 'foreign' => 'USD'],
    'in' => ['cur' => '₹',    'k' => 50, 'city' => 'Chennai',      'city2' => 'Coimbatore', 'msg' => 'WhatsApp',      'wage' => 150, 'ot' => 2,    'hours' => 208, 'period' => 'month',     'tax' => [['CGST, 9%', 9], ['SGST, 9%', 9]],    'job' => 'IT support, 2 days', 'foreign' => 'USD'],
    'my' => ['cur' => 'RM ',  'k' => 4,  'city' => 'Kuala Lumpur', 'city2' => 'Penang',     'msg' => 'WhatsApp',      'wage' => 16,  'ot' => 1.5,  'hours' => 176, 'period' => 'month',     'tax' => [['Service tax, 8%', 8]],              'job' => 'IT support, 2 days', 'foreign' => 'SGD'],
];

/** Money in the market's currency, with Indian digit grouping for rupees. */
$money = static function (array $m, float $n): string {
    if ($m['cur'] !== '₹') { return $m['cur'] . number_format($n, 2); }
    [$int, $dec] = explode('.', number_format($n, 2, '.', ''));
    return '₹' . preg_replace('/(\d)(?=(\d\d)+\d$)/', '$1,', $int) . '.' . $dec;
};
assert($money($markets['in'], 525000) === '₹5,25,000.00' && $money($markets['in'], 1500) === '₹1,500.00');

$card = static fn (string $title, string $text, array $rows): array => compact('title', 'text', 'rows');

// Links in a "fit" list: 'p:slug' is a product and 's:slug' a service in the same country.
$pages = [

'instant-appointments' => [
    'features' => ['What customers and staff can do', [
        ['las la-calendar-check', 'Book without calling', 'Customers see the slots that are really free and pick one, at any hour.'],
        ['las la-bell', 'Get a reminder', 'A message goes out before the visit, so fewer people forget and fewer slots stay empty.'],
        ['las la-sync', 'See changes at once', 'A booked slot disappears from the page straight away, so two people cannot take it.'],
        ['las la-user-md', 'Keep one calendar', 'Staff open one calendar and see who is coming, when and for what.'],
        ['las la-globe', 'Link it from anywhere', 'Put the booking page on your website, or send the link in a message.'],
        ['las la-hourglass-half', 'Protect your time', 'Your opening hours decide which slots appear, so nobody books a time you are closed.'],
    ]],
    'example' => ['A late booking, start to finish', 'A customer in {city} books after closing time. Nobody at your desk has to do anything.', fn ($m, $f) => [
        $card('The customer looks', 'They open your booking page on Monday evening and see this week’s free slots.', [['Opened at', 'Mon 10:40 pm'], ['Your desk', 'Closed'], ['Free slots', '3']]),
        $card('They pick a time', 'One tap holds the slot. It stops showing for everyone else.', [['Service', 'Consultation'], ['Slot', 'Thu 4:00 pm'], ['Free slots', '2']]),
        $card('The reminder goes out', 'The message is sent for you the day before.', [['Sent by', $m['msg']], ['Sent', 'Wed 4:00 pm'], ['Staff time', 'None']]),
        $card('They arrive', 'Your team sees the visit on the calendar when they start the day.', [['On the calendar', '4:00 pm'], ['Phone calls', '0'], ['Status', 'Confirmed']]),
    ], 'An example to show the steps. Your services, hours and messages are set up with you.'],
    'fit' => [['You take bookings by phone or message today', 'Customers ask for times when you are closed', 'People miss visits because they forget', 'You run a clinic, salon, studio or service desk'],
        [['You plan staff shifts, vehicles or rooms', 'p:scheduler', 'See Scheduler'], ['You want WhatsApp to answer first and then book', 'p:whatsapp-automation', 'See WhatsApp automation'], ['You need booking inside your own mobile app', 's:mobile-app-development', 'See app development']]],
    'steps' => ['How we set it up', [['List your services', 'Tell us what people book, how long it takes and who does it.'], ['Set hours and messages', 'We add your opening hours, breaks and reminder wording, and you read them before customers do.'], ['Test, then share the link', 'Your team makes a few trial bookings. Then the link goes on your website and profiles.']]],
    'faq' => [
        ['Can two people book the same slot?', 'No. A slot leaves the page as soon as someone takes it.'],
        ['Can we still take bookings by phone?', 'Yes. Staff add them to the same calendar, so the website shows the right free slots.'],
        ['Do customers need to install an app?', 'No. The booking page opens in the phone’s browser.'],
    ],
    'local' => [
        'ae' => ['Can the calendar follow Ramadan hours?', 'Yes. Give us the shorter hours and dates, and only those slots appear while they apply.'],
        'us' => ['What happens when a customer is in another time zone?', 'The booking is stored in your time zone and shown to the customer in theirs, so both of you see the right hour.'],
        'uk' => ['What happens when the clocks change?', 'Bookings follow UK time, so a 10 am visit stays at 10 am when the clocks move between GMT and BST.'],
        'au' => ['We have branches in different states. Does that work?', 'Yes. Each branch keeps its own local time, which matters when some states change their clocks and Queensland does not.'],
        'in' => ['Can reminders go out in Tamil or Hindi?', 'Yes, you choose the wording. WhatsApp approves business message templates first, so we prepare them in the languages you need.'],
        'my' => ['Can we close for state holidays?', 'Yes. Holidays differ between states, so we block the dates that apply to each branch.'],
    ],
],

'invoice' => [
    'features' => ['What {name} does', [
        ['las la-file-alt', 'Quotes', 'Send a quote, and turn it into an invoice when the customer agrees. You type the items once.'],
        ['las la-percentage', 'Tax by line', 'Tax is worked out on each line and added up at the bottom, so the total is easy to check.'],
        ['las la-redo-alt', 'Recurring billing', 'Set a monthly or yearly invoice once for customers who pay you the same amount each time.'],
        ['las la-hand-holding-usd', 'Payment tracking', 'Record full or part payments and see what each customer still owes.'],
        ['las la-list-ol', 'Clean numbering', 'Invoices run in order, which keeps your records easy to follow at year end.'],
        ['las la-download', 'Records you can export', 'Take your invoice data out for your accountant when they ask for it.'],
    ]],
    'example' => ['One job, from quote to paid', 'Follow the figures for a small job in {city}.', function ($m, $f) use ($card) {
        $net = 800.0 * $m['k']; $tax = 0.0; $rows = [['Before tax', $f($net)]];
        foreach ($m['tax'] as [$label, $rate]) { $t = round($net * $rate / 100, 2); $tax += $t; $rows[] = [$label, $f($t)]; }
        $total = $net + $tax; $rows[] = ['Total', $f($total)]; $half = round($total / 2, 2);
        return [
            $card('Send the quote', 'The customer sees the price before any work starts.', [['Item', $m['job']], ['Price each', $f($net / 2)], ['Quote', $f($net)]]),
            $card('Turn it into an invoice', 'The items carry over and tax is added.', $rows),
            $card('Take a part payment', 'They pay half now. The balance updates.', [['Invoice', $f($total)], ['Paid', $f($half)], ['Still owed', $f($total - $half)]]),
            $card('Close it', 'The second payment clears the balance, and you can see it at a glance.', [['Paid in total', $f($total)], ['Still owed', $f(0)], ['Status', 'Paid']]),
        ];
    }, 'Example figures only. Tax depends on what you sell, where you sell it and your registration, so check yours with your accountant.'],
    'fit' => [['You send invoices from Word, Excel or a paper book', 'You want to see who owes you without asking around', 'Some customers pay the same amount every month', 'You sell services, or goods without complex stock'],
        [['You run a shop counter and count stock', 'p:billbook', 'See Billbook'], ['You buy, store and sell goods across sites', 'p:connect-erp', 'See Connect ERP'], ['You need to match online payments to invoices', 'p:payauth', 'See Payauth']]],
    'steps' => ['How you start', [['Share a past invoice', 'We match your details, logo, tax fields and numbering to it.'], ['Load your customers', 'We bring in your customer list and regular items so you do not retype them.'], ['Send a real invoice', 'You send the first one with us on hand, then carry on by yourself.']]],
    'faq' => [
        ['Can I keep my current invoice numbers?', 'Yes. Tell us the last number you used and the next invoice follows it.'],
        ['Can I record a part payment?', 'Yes. The invoice shows what was paid and what is still owed.'],
        ['Does it replace my accountant?', 'No. It keeps your invoices and tax lines tidy. Your accountant uses those records to file.'],
    ],
    'local' => [
        'ae' => ['Will it be ready for UAE e-invoicing?', 'Records are structured with it in mind. You will send e-invoices through an accredited provider that you choose, and we connect to it. Corediva is not an accredited provider.'],
        'us' => ['Does it work out sales tax for every state?', 'Each invoice shows state and local sales tax on its own line, using the rates set up for the places where you are registered to collect. Your tax adviser confirms where that is.'],
        'uk' => ['Is it ready for Making Tax Digital?', 'It keeps digital records of your sales with VAT by line. Ask us how those records reach the software you or your accountant use to submit.'],
        'au' => ['Does the invoice meet ATO rules for a tax invoice?', 'It has fields for your ABN, the date, each item and the GST amount. For sales of A$1,000 or more it can also show the buyer’s identity or ABN.'],
        'in' => ['Does it choose between CGST, SGST and IGST?', 'Yes. A sale within your state shows CGST and SGST, and a sale to another state shows IGST, based on the place of supply you enter.'],
        'my' => ['Does it work with LHDN e-Invoicing?', 'Records are kept in a format that lines up with e-Invoicing. Tell us your turnover and we agree when and how your invoices are submitted.'],
    ],
],

'scheduler' => [
    'features' => ['What you can plan', [
        ['las la-users-cog', 'Shifts', 'Build the week from a pattern, then change only the days that differ.'],
        ['las la-truck', 'Vehicles, rooms and tools', 'Book them on the same calendar as the people who use them.'],
        ['las la-exclamation-triangle', 'Clash warnings', 'If a person or a van is already booked, you see the clash before you save.'],
        ['las la-calendar', 'Calendar sync', 'Shifts appear in the calendar your team already checks.'],
        ['las la-exchange-alt', 'Swaps and gaps', 'When someone is away, see who is free and move the shift.'],
        ['las la-map-marked-alt', 'More than one site', 'Plan every branch in one place, or open just one.'],
    ]],
    'example' => ['A clash, caught before Monday', 'Two jobs in {city} both need the same van.', fn ($m, $f) => [
        $card('Plan the week', 'You copy last week’s pattern and add two new jobs.', [['Staff', '12'], ['Vans', '3'], ['New jobs', '2']]),
        $card('See the clash', 'The second job overlaps the first, so it is flagged as you add it.', [['Van 2, job A', '9:00 to 11:30'], ['Van 2, job B', '11:00 to 1:00'], ['Overlap', '30 minutes']]),
        $card('Move one job', 'Van 3 is free, so you switch job B to it.', [['Job B', 'Van 3'], ['Time', '11:00 to 1:00'], ['Clashes', '0']]),
        $card('Everyone sees it', 'The change shows in each person’s own calendar.', [['Calendars updated', '2'], ['Messages to send', '0'], ['Status', 'Published']]),
    ], 'An example to show how a clash is handled. Your team, vehicles and hours will differ.'],
    'fit' => [['The rota lives in a spreadsheet or a group chat', 'People, vans or rooms get booked twice', 'You run shifts, or jobs at several addresses', 'Managers plan the same week again and again'],
        [['Customers should book their own slots', 'p:instant-appointments', 'See Instant Appointments'], ['You also need clock-ins and pay', 'p:attendance-payroll', 'See Attendance and Payroll'], ['Your teams work on building sites', 'p:site-attendance', 'See Site Attendance']]],
    'steps' => ['How you move from the spreadsheet', [['Send us the current rota', 'We learn your shift pattern, sites, vehicles and who can do what.'], ['Build one real week', 'We set it up and you check it against the rota you already use.'], ['Switch over', 'Managers plan the next week in Scheduler, and staff check their own calendars.']]],
    'faq' => [
        ['Can staff see only their own shifts?', 'Yes. Managers see the whole plan, and each person sees what they need for their own work.'],
        ['Can we plan equipment as well as people?', 'Yes. Vehicles, rooms and tools can be booked like staff, with the same clash check.'],
        ['Does it calculate pay?', 'No. Scheduler plans the time. Attendance and Payroll Manager records the hours worked and turns them into pay.'],
    ],
    'local' => [
        'ae' => ['Can shifts change for Ramadan?', 'Yes. We save a Ramadan pattern beside your normal one, so you switch for those weeks and switch back after Eid.'],
        'us' => ['Our team works in three time zones. What do people see?', 'Each person sees shifts in their own local time, while managers can view the plan in head office time.'],
        'uk' => ['Can it show Scottish and Northern Irish bank holidays?', 'Yes. Bank holidays differ across the UK, so each site uses the list for its own nation.'],
        'au' => ['Can each state have its own public holidays?', 'Yes. Holidays are set by site, so a Melbourne closure does not block your Brisbane team.'],
        'in' => ['Can we run three shifts a day?', 'Yes. Set morning, evening and night shifts with their own times, and rotate teams between them.'],
        'my' => ['Our Johor and Kuala Lumpur teams have different holidays. Is that a problem?', 'No. Working days and holidays are set for each site, so both teams sit on one plan.'],
    ],
],

'e-marketing' => [
    'features' => ['From list to result', [
        ['las la-filter', 'Send to the right group', 'Split contacts by place, interest or past purchase, so each message fits the reader.'],
        ['las la-envelope-open-text', 'Campaigns', 'Write the message once, preview it on a phone and a desktop, then set the time.'],
        ['las la-stream', 'Follow-up series', 'Send a planned run of messages after someone signs up or buys.'],
        ['las la-chart-line', 'Clear results', 'See who opened and clicked, and which message did better.'],
        ['las la-user-slash', 'Unsubscribes', 'People who leave the list are left out of the next send.'],
        ['las la-clock', 'Local send times', 'Messages go out during your customers’ working day.'],
    ]],
    'example' => ['One campaign and what it tells you', 'A shop in {city} writes to past customers.', fn ($m, $f) => [
        $card('Pick the group', 'Only people who bought in the last year and agreed to hear from you.', [['Full list', '4,000'], ['Bought this year', '1,200'], ['Chosen', '1,200']]),
        $card('Set the time', 'The message is ready on Friday and goes out on Tuesday morning.', [['Written', 'Fri'], ['Sends', 'Tue 10:00 am'], ['Time zone', $m['city']]]),
        $card('Read the result', 'You see what happened by the afternoon.', [['Delivered', '1,160'], ['Opened', '406 (35%)'], ['Clicked', '58 (5%)']]),
        $card('Follow up', 'The people who clicked get a second message two days later.', [['Sent to', '58 people'], ['When', 'Thu 10:00 am'], ['Extra work', 'None']]),
    ], 'Example figures only. Real results depend on your list, your offer and how often you write.'],
    'fit' => [['You have a customer list but rarely write to it', 'You send one message to everyone', 'You cannot tell which campaigns bring sales', 'You want follow-ups to go out by themselves'],
        [['You need more visitors from Google first', 's:digital-marketing', 'See digital marketing'], ['You want to track each lead to a sale', 'p:crm-leads', 'See CRM Leads'], ['You want to answer chats automatically', 'p:whatsapp-automation', 'See WhatsApp automation']]],
    'steps' => ['How the first campaign goes out', [['Check the list', 'We load your contacts, remove duplicates and keep the people who agreed to be contacted.'], ['Prepare your sending address', 'We set up the records that help your email reach the inbox and not the spam folder.'], ['Send to a small group', 'You check the result, fix the wording if needed, then send to the rest.']]],
    'faq' => [
        ['Can we use our existing contact list?', 'Yes, for people who agreed to hear from you. We do not send to bought lists.'],
        ['Will emails land in the inbox?', 'Nobody can promise that for every email. Correct sending records, a clean list and useful messages give you the best chance.'],
        ['Who writes the messages?', 'You can write them yourself, or our marketing team can write them for you.'],
    ],
    'local' => [
        'ae' => ['Can we send in Arabic and English?', 'Yes. Tag each contact with a language and send two versions. Arabic text runs right to left in the design.'],
        'us' => ['What do US rules ask for?', 'Marketing emails need a postal address and a working way to opt out, and marketing texts need consent first. Ask your lawyer about your own case.'],
        'uk' => ['What do UK rules ask for?', 'In most cases you need consent to email individuals, with an easy way to opt out. The ICO explains the exception for existing customers.'],
        'au' => ['What does the Spam Act ask for?', 'Consent, your business name and contact details, and an unsubscribe that works. The ACMA explains each point on its website.'],
        'in' => ['Can we send bulk SMS in India?', 'Yes, once your business, sender name and message templates are registered with an operator’s DLT portal. We help you prepare the details.'],
        'my' => ['Can we send in Bahasa Malaysia and English?', 'Yes. Tag each contact with a language and send two versions of the same campaign.'],
    ],
],

'crm-leads' => [
    'features' => ['What happens to each enquiry', [
        ['las la-inbox', 'It lands in one place', 'Website forms, messages and ad enquiries join the same list.'],
        ['las la-user-tag', 'It gets an owner', 'Someone is responsible from the first minute, so no enquiry waits for a volunteer.'],
        ['las la-star-half-alt', 'It gets a score', 'Your own rules mark the enquiries most worth calling first.'],
        ['las la-columns', 'It moves by stage', 'New, contacted, quoted, won or lost: everyone can see where a deal stands.'],
        ['las la-bell', 'It gets followed up', 'The next step has a date, and the owner is reminded when it is due.'],
        ['las la-chart-bar', 'It teaches you something', 'See which channels bring real customers and where deals stop.'],
    ]],
    'example' => ['One evening, three enquiries', 'A company in {city} opens its pipeline the next morning.', fn ($m, $f) => [
        $card('They arrive', 'Nobody was at a desk, and all three were saved.', [['Website form', '1'], ['Message', '1'], ['Ad', '1']]),
        $card('They are sorted', 'Your rules put the ready buyer first.', [['Needs it this month', 'High'], ['Comparing prices', 'Medium'], ['Student project', 'Low']]),
        $card('Someone owns it', 'The top lead goes to one person with a time to call.', [['Owner', 'Sales, ' . $m['city']], ['Next step', 'Call'], ['Due', '9:30 am']]),
        $card('You see the value', 'The quote is on the pipeline, so the month’s figure is up to date.', [['Quoted', $f(3000 * $m['k'])], ['Stage', 'Quoted'], ['Follow up', 'In 3 days']]),
    ], 'An example to show the steps. Your stages, scores and owners are set up with you.'],
    'fit' => [['Leads sit in inboxes, chats and notebooks', 'Two people call the same customer, or nobody does', 'You pay for ads and cannot tell which ones sell', 'Your sales steps are fairly simple'],
        [['You want a full CRM shaped around your process', 's:erp-crm', 'See ERP and CRM solutions'], ['Your team already uses Zoho', 's:zoho', 'See Zoho setup'], ['Most enquiries come through WhatsApp', 'p:whatsapp-automation', 'See WhatsApp automation']]],
    'steps' => ['How we set it up', [['Map how you sell', 'We write down your stages, who handles what and what makes a good lead.'], ['Connect your channels', 'We link your website forms and other sources, then send test enquiries through each one.'], ['Load open deals', 'Your current leads go in with an owner and a next step, so the team starts with real work.']]],
    'faq' => [
        ['Can it take leads from our current website?', 'Yes. We connect your existing forms, so you do not need a new website.'],
        ['Can salespeople see each other’s leads?', 'You decide. Managers can see everything while each salesperson sees their own.'],
        ['Can we bring in our old contacts?', 'Yes. Send a spreadsheet. We check it for duplicates before it goes in.'],
    ],
    'local' => [
        'ae' => ['Can leads go to an Arabic speaker first?', 'Yes. Leads can be assigned by language, emirate or product line, so the right person replies.'],
        'us' => ['We sell across the country. Who gets which lead?', 'Set territories by state or time zone, and each new lead goes to the person who covers it.'],
        'uk' => ['How does this fit with UK GDPR?', 'Keep the details you need, note where they came from, and delete them when you no longer need them. We help you set those rules, and your adviser confirms them.'],
        'au' => ['Can it handle leads from Perth and Sydney?', 'Yes. Follow-up times use the owner’s local time, so a Perth lead is not called at 6 am.'],
        'in' => ['Can it take leads from marketplaces such as IndiaMART?', 'Often, yes. It depends on the access your plan gives you. Tell us which sites you use and we check before quoting.'],
        'my' => ['Can we split leads by state?', 'Yes. Assign them by state, language or product, so your Penang team gets Penang enquiries.'],
    ],
],

'connect-erp' => [
    'features' => ['What Connect ERP covers', [
        ['las la-warehouse', 'Inventory', 'See what each location holds. A purchase adds to the count and a sale takes from it.'],
        ['las la-shipping-fast', 'Purchasing', 'Raise orders, receive goods and keep delivery costs with the items they belong to.'],
        ['las la-calculator', 'Finance', 'Sales, purchases and payments post to one set of accounts, in your own currency.'],
        ['las la-id-card', 'HR', 'Keep employee records and leave in the same system.'],
        ['las la-plug', 'Links to other tools', 'Connect your online shop, bank files or existing accounts software where it makes sense.'],
        ['las la-layer-group', 'Start small', 'Begin with the modules you need and add others when the first ones are working.'],
    ]],
    'example' => ['One purchase, followed to profit', 'A distributor in {city} buys stock and sells some of it.', fn ($m, $f) => [
        $card('Buy the stock', 'You order 500 units from a supplier.', [['Units', '500'], ['Price each', $f(20 * $m['k'])], ['Supplier bill', $f(10000 * $m['k'])]]),
        $card('Add delivery', 'The delivery cost joins the price, so each unit carries its true cost.', [['Delivery', $f(500 * $m['k'])], ['Total cost', $f(10500 * $m['k'])], ['Cost of one unit', $f(21 * $m['k'])]]),
        $card('Sell some', 'You sell 100 units to one customer on credit.', [['Sale before tax', $f(3000 * $m['k'])], ['Cost of units', $f(2100 * $m['k'])], ['Gross profit', $f(900 * $m['k'])]]),
        $card('See where you stand', 'Nobody has to add up three spreadsheets.', [['Units left', '400'], ['Stock value', $f(8400 * $m['k'])], ['Customer owes', $f(3000 * $m['k'])]]),
    ], 'Example figures only, before tax. Your accountant confirms how tax and stock value apply to you.'],
    'fit' => [['Stock, orders and accounts live in separate files', 'You cannot say what an item really cost you', 'You run more than one location', 'Ready-made modules cover most of your work'],
        [['You need software built around an unusual process', 's:erp-crm', 'See custom ERP and CRM'], ['Your group already runs SAP', 's:sap', 'See SAP services'], ['You only send a few invoices a month', 'p:invoice', 'See our invoicing software']]],
    'steps' => ['How you move over', [['List what you run today', 'Tell us your locations, users and the files or software you want to replace.'], ['Check your own data', 'We load your items, customers, suppliers and opening balances into a test copy for your team to check.'], ['Go live and close a month', 'Your staff start using it, and we stay close through the first month end.']]],
    'faq' => [
        ['How long does it take?', 'It depends on how many modules you start with and how clean your data is. We give you dates after we have seen both.'],
        ['Can we keep our current accounts software?', 'Often, yes. We check whether it has a safe way to connect, then agree which system holds which record.'],
        ['How is it different from a custom ERP?', 'Connect ERP starts from ready-made modules. A custom ERP is designed around your process from the beginning and takes longer.'],
    ],
    'local' => [
        'us' => ['How does it handle sales tax in several states?', 'A state-by-state tax table is loaded, and we switch on the states where you are registered. Local rates and exempt customers are checked with you before go-live.'],
        'uk' => ['Does it support Making Tax Digital?', 'Finance is set up in pounds with VAT recorded digitally by line. We agree with your accountant how returns are submitted.'],
        'au' => ['Does it help with our BAS?', 'GST on sales and purchases is recorded by line, so your BAS figures come from the same records. Your registered agent still checks and lodges it.'],
        'in' => ['Does it handle GST for branches in different states?', 'Yes. Each branch can carry its own GSTIN, and sales are recorded as CGST and SGST or as IGST.'],
        'my' => ['Does it handle SST and e-Invoicing?', 'SST is recorded by line and records are kept ready for LHDN e-Invoicing. We agree the submission method with you during setup.'],
    ],
],

'hrm' => [
    'features' => ['What the HR team gets', [
        ['las la-folder-open', 'Employee files', 'Contracts, contacts and documents in one place, open only to the people who should see them.'],
        ['las la-umbrella-beach', 'Leave', 'Staff ask, managers approve, and the balance updates by itself.'],
        ['las la-clipboard-list', 'Onboarding', 'Every new starter gets the same checklist, so nothing is forgotten on day one.'],
        ['las la-comments', 'Reviews', 'Plan review dates, keep the notes and see what was agreed last time.'],
        ['las la-calendar-day', 'Who is away', 'Managers see planned leave before they say yes to more.'],
        ['las la-bell', 'Dates that matter', 'Get a reminder before a document or probation period runs out.'],
    ]],
    'example' => ['A new starter’s first months', 'Follow one person who joins your {city} office.', fn ($m, $f) => [
        $card('Before day one', 'The checklist tells each team what to prepare.', [['Tasks', '8'], ['Done', '8'], ['Ready', 'Yes']]),
        $card('Ask for leave', 'They ask for a week off from their phone.', [['Yearly leave', '20 days'], ['Asked for', '5 days'], ['Left if approved', '15 days']]),
        $card('Get an answer', 'The manager checks who else is away and approves.', [['Others away', '1'], ['Decision', 'Approved'], ['Balance', '15 days']]),
        $card('Have the review', 'The date was set when they joined, so it is not forgotten.', [['Review', 'Month 3'], ['Notes', 'Saved'], ['Next review', 'Month 12']]),
    ], 'An example only. Leave days, checklists and review dates follow your own policy and local law.'],
    'fit' => [['Staff files are spread over folders and email', 'Leave is tracked in a spreadsheet', 'New starters wait for a laptop or a login', 'You have outgrown doing HR from memory'],
        [['You need clock-ins, payroll and payslips', 'p:attendance-payroll', 'See Attendance and Payroll'], ['Your people work on building sites', 'p:site-attendance', 'See Site Attendance'], ['You want HR, stock and finance together', 'p:connect-erp', 'See Connect ERP']]],
    'steps' => ['How we set it up', [['Agree your rules', 'We write down leave types, approval steps and who can see what.'], ['Load your people', 'We import staff records and current leave balances, and you check them.'], ['Invite the team', 'Staff log in, check their own details and use it for their next leave request.']]],
    'faq' => [
        ['Who can see an employee’s file?', 'You decide by role. Staff see their own details, managers see their team and HR sees everyone.'],
        ['Does it run payroll?', 'HRM keeps the records payroll needs. If you want pay calculated and payslips made, add Attendance and Payroll Manager.'],
        ['Can we start with leave only?', 'Yes. Many teams start with leave, then add files, onboarding and reviews.'],
    ],
    'local' => [
        'ae' => ['Can it warn us before a visa or Emirates ID expires?', 'Yes. Each employee’s visa, Emirates ID and labour card dates are stored with their file, and reminders go out before they lapse.'],
        'us' => ['We have staff in several states. Does that work?', 'Yes. Federal holidays come first, and each state team can have its own holidays and leave rules on top.'],
        'uk' => ['Does it handle bank holidays and part-time leave?', 'Yes. You choose whether bank holidays count towards the yearly allowance, and part-time staff get their share.'],
        'au' => ['Can it track annual, personal and long service leave?', 'Yes. Each leave type has its own balance. Long service rules differ by state, so we set those with you.'],
        'in' => ['Can it track casual, sick and earned leave?', 'Yes. Each type has its own balance and carry-forward rule, and staff files have fields for PF and ESI numbers.'],
        'my' => ['Can leave grow with years of service?', 'Yes. Set the days for each length of service, and an employee’s allowance changes when they reach it.'],
    ],
],

'whatsapp-automation' => [
    'features' => ['What it does with each message', [
        ['las la-reply', 'Answers at once', 'Every new message gets a greeting, even at night or on a busy morning.'],
        ['las la-question-circle', 'Asks the basics', 'A few short questions find out what the person needs.'],
        ['las la-random', 'Sends it to the right team', 'Sales, support and accounts each get their own conversations.'],
        ['las la-user-friends', 'Hands over to a person', 'Your staff take over in the same chat, with the answers already there.'],
        ['las la-link', 'Saves the lead', 'The contact and the answers go into your CRM, so nobody copies them by hand.'],
        ['las la-moon', 'Works after hours', 'People are told when a person will reply, so they know what to expect.'],
    ]],
    'example' => ['A message at a quarter to ten', 'Someone in {city} asks about your service after you close.', fn ($m, $f) => [
        $card('It arrives', 'The office is closed. The reply goes out anyway.', [['Received', '9:42 pm'], ['Office', 'Closed'], ['First reply', 'Automatic']]),
        $card('It asks', 'Three short questions, answered with a tap or a few words.', [['Needs', 'A quote'], ['Where', $m['city2']], ['When', 'This month']]),
        $card('It decides', 'The answers send the chat to sales, and the lead is saved.', [['Team', 'Sales'], ['Lead saved', 'Yes'], ['Promise made', 'Reply at 9 am']]),
        $card('A person takes over', 'Your salesperson opens the chat and already knows the story.', [['Opened', '9:05 am'], ['Asked again', 'Nothing'], ['Next step', 'Send the quote']]),
    ], 'An example to show the steps. Your questions, teams and hours are written with you.'],
    'fit' => [['Customers already message you every day', 'You lose enquiries at night or at weekends', 'Staff type the same answers again and again', 'Several people share one business number'],
        [['You want AI to answer from your own documents', 's:ai-solutions', 'See AI solutions'], ['You mainly want to send campaigns', 'p:e-marketing', 'See E-Marketing'], ['You want to automate work behind the scenes', 's:automation', 'See automation']]],
    'steps' => ['How it goes live', [['Collect the real questions', 'We read the messages you get most and agree the answers with you.'], ['Connect your number', 'We set up the WhatsApp Business connection and get your message templates approved.'], ['Test with your team', 'Your staff try to confuse it. We fix what they find, then turn it on for customers.']]],
    'faq' => [
        ['Can a customer reach a real person?', 'Yes. They can ask at any point, and the chat goes to your team or is held for opening time.'],
        ['Can we keep our current number?', 'Usually, yes. Moving a number to the WhatsApp Business Platform has a few conditions, so we check yours first.'],
        ['Does WhatsApp charge for messages?', 'WhatsApp charges for some business messages, and rates differ by country and message type. We show you the current rates before you start.'],
    ],
    'local' => [
        'ae' => ['Can it reply in Arabic and English?', 'Yes. It can ask for a language first, or reply in the language of the first message.'],
        'us' => ['Our customers text more than they use WhatsApp. Does it still help?', 'Yes. We can set up SMS and web chat with the same questions and routing, and use WhatsApp only where your customers do.'],
        'uk' => ['Is it allowed under UK GDPR?', 'Yes, when you tell people how you use their details and keep only what you need. We write the first message so that it is clear.'],
        'au' => ['Can it cover weekends across Australia?', 'Yes. It knows your opening hours in each time zone, so a Perth customer gets the right reply time.'],
        'in' => ['Can it reply in Tamil, Hindi and English?', 'Yes. We write the questions in each language you need and let the customer choose.'],
        'my' => ['Can it reply in Malay, English and Chinese?', 'Yes. The first message can offer the choice, and the rest of the chat follows it.'],
    ],
],

'web-integrations' => [
    'features' => ['What we connect', [
        ['las la-credit-card', 'Payments', 'Take payment on your site and see it marked as paid in your own records.'],
        ['las la-address-book', 'CRM', 'Form entries become contacts and leads without anyone copying them.'],
        ['las la-calculator', 'Accounts', 'Orders create invoices in the accounts software you already use.'],
        ['las la-truck', 'Delivery', 'Send the address to your courier and bring the tracking number back.'],
        ['las la-calendar-alt', 'Bookings', 'Put website bookings on the calendar your staff check.'],
        ['las la-tools', 'Your own systems', 'If your software has an API, we can usually link to it.'],
    ]],
    'example' => ['One order, typed once', 'A customer in {city} buys from your website.', fn ($m, $f) => [
        $card('They pay', 'The payment provider confirms the money before the order moves on.', [['Order', $f(120 * $m['k'])], ['Payment', 'Confirmed'], ['Typed by', 'Customer']]),
        $card('Your records update', 'The customer and the invoice are created for you.', [['CRM contact', 'Added'], ['Invoice', $f(120 * $m['k'])], ['Typed by', 'Nobody']]),
        $card('The parcel is booked', 'The courier gets the same address the customer entered.', [['Send to', $m['city']], ['Tracking', 'Received'], ['Typed by', 'Nobody']]),
        $card('If something fails', 'The order waits, and a named person is told.', [['Courier down', 'Tried again'], ['Alert sent to', 'Your team'], ['Orders lost', '0']]),
    ], 'An example of the kind of flow we build. What is possible depends on the systems you use.'],
    'fit' => [['Staff copy orders or enquiries between screens', 'Mistakes appear when details are typed twice', 'Your website works, but stands alone', 'The tools you use have an API'],
        [['You need a new website first', 's:web-development', 'See web development'], ['You want to automate work inside the office', 's:automation', 'See automation'], ['You want one system in place of many', 'p:connect-erp', 'See Connect ERP']]],
    'steps' => ['How we build a connection', [['Follow one real order', 'We watch where the details go today and who types them.'], ['Check each system', 'We confirm that it can connect safely, and tell you early if one cannot.'], ['Test with real cases', 'We try good orders, refunds and failures before customers use it.']]],
    'faq' => [
        ['What if one of the systems is down?', 'The record waits and is tried again. If it still fails, someone on your team gets an alert.'],
        ['Do we need to change our website?', 'Usually not. Most connections are added to the site you have.'],
        ['What happens when a tool changes its API?', 'The connection may need an update. A support plan covers that work.'],
    ],
    'local' => [
        'ae' => ['Which UAE payment gateways can you connect?', 'Any gateway that offers an API to merchants. Tell us which one your bank or provider gave you and we check it before quoting.'],
        'us' => ['Can you connect Stripe, QuickBooks and UPS?', 'Tools like these have public APIs, so we can usually link them. We check your plan and access first.'],
        'uk' => ['Can you connect Xero, Sage and Royal Mail?', 'Tools like these offer ways to connect, though access can depend on your plan. We check yours before quoting.'],
        'au' => ['Can you connect Xero, MYOB and Australia Post?', 'Tools like these offer ways to connect, though access can depend on your plan. We check yours before quoting.'],
        'in' => ['Can you connect Razorpay, Tally and Shiprocket?', 'Tools like these offer ways to connect. Tally usually runs on a computer in your office, so we plan that link separately.'],
        'my' => ['Can you connect FPX payments and local couriers?', 'Yes, through a payment provider that supports FPX and couriers that offer an API. We check your accounts first.'],
    ],
],

'attendance-payroll' => [
    'features' => ['From clock-in to payslip', [
        ['las la-fingerprint', 'Clock-ins', 'Record arrivals and departures, with support for biometric devices.'],
        ['las la-business-time', 'Overtime', 'Extra hours are counted by your rules and approved by a manager.'],
        ['las la-plane-departure', 'Leave', 'Paid and unpaid leave change the pay without a separate list.'],
        ['las la-calculator', 'Pay calculation', 'Hours, allowances and deductions add up for each person.'],
        ['las la-file-invoice', 'Payslips', 'Everyone gets a clear payslip that shows how the figure was reached.'],
        ['las la-search', 'Checks before payday', 'See missing clock-ins early, while there is still time to fix them.'],
    ]],
    'example' => ['One pay period for one person', 'Follow the hours for a worker in {city}, paid by the hour.', function ($m, $f) use ($card) {
        $base = $m['hours'] * $m['wage']; $ot = 6 * $m['wage'] * $m['ot'];
        return [
            $card('Count the hours', 'Clock-ins for the ' . $m['period'] . ' are added up.', [['Days', (string) ($m['hours'] / ($m['hours'] === 76 ? 7.6 : 8))], ['Normal hours', (string) $m['hours']], ['Missing clock-ins', '0']]),
            $card('Approve the extra', 'A manager checks six hours of overtime.', [['Overtime', '6 hours'], ['Rate used', $m['ot'] . ' × normal'], ['Approved', 'Yes']]),
            $card('Work out the pay', 'Both parts add up to gross pay, before deductions.', [['Normal pay', $f($base)], ['Overtime pay', $f($ot)], ['Gross pay', $f($base + $ot)]]),
            $card('Send the payslip', 'Deductions follow the rules you set, and the worker can see each line.', [['Deductions', 'Itemised'], ['Hours shown', 'Yes'], ['Payslip', 'Ready']]),
        ];
    }, 'Example figures only. Pay rates, overtime and deductions depend on the contract and local law, so check yours with your payroll adviser.'],
    'fit' => [['Someone adds up timesheets by hand each payday', 'Overtime is argued about after people are paid', 'Leave and pay are kept in different files', 'You already use, or want, fingerprint devices'],
        [['Your teams work on building sites', 'p:site-attendance', 'See Site Attendance'], ['You only need staff files, leave and reviews', 'p:hrm', 'See Corediva HRM'], ['You want to plan shifts first', 'p:scheduler', 'See Scheduler']]],
    'steps' => ['How we switch you over', [['Write down your pay rules', 'Shifts, overtime, allowances and deductions, checked by whoever runs payroll today.'], ['Connect the clock-ins', 'We link your device or set up another way to clock in.'], ['Run both for one payday', 'Compare our result with your current method and fix differences before you switch.']]],
    'faq' => [
        ['Will it work with our fingerprint device?', 'Many devices can share their records. Send us the make and model and we check it first.'],
        ['What if someone forgets to clock in?', 'The gap is shown before payday. A manager corrects it, and the record keeps the change.'],
        ['Who is responsible for the tax figures?', 'You are the employer, so your payroll adviser should check the rules during setup and when the law changes.'],
    ],
    'local' => [
        'ae' => ['Can it prepare our WPS file?', 'Salary data can be prepared for the Wage Protection System. We agree the file layout with your bank or exchange house during setup.'],
        'us' => ['Does it handle biweekly pay and overtime?', 'Yes. Pay can run biweekly or semi-monthly, and overtime follows the weekly rule you set. Some states also have daily overtime, so tell us where your people work.'],
        'uk' => ['Does it send RTI reports to HMRC?', 'Ask us before you decide. We confirm with you and your accountant which software sends RTI, so nothing is reported twice.'],
        'au' => ['Can it follow our award?', 'We set your overtime, weekend and allowance rates by classification. Awards change, so your adviser should check the rates each July.'],
        'in' => ['Does it handle PF, ESI and professional tax?', 'These can be set as deductions with the rates that apply to you. Professional tax differs by state, so we set it for each location.'],
        'my' => ['Does it handle EPF, SOCSO, EIS and PCB?', 'These can be set as deductions with the rates that apply to each worker. Your payroll adviser checks them before the first run.'],
    ],
],

'payauth' => [
    'features' => ['What Payauth looks after', [
        ['las la-route', 'Choosing the gateway', 'Send each payment to the provider that suits its currency or country.'],
        ['las la-shield-alt', 'Approving payments', 'Check a payment against your own rules before it goes through.'],
        ['las la-check-double', 'Matching to invoices', 'A payment finds its invoice, so staff do not search the bank statement.'],
        ['las la-coins', 'Several currencies', 'Customers pay in theirs, and your records stay in yours.'],
        ['las la-history', 'A clear trail', 'See when a payment was asked for, approved and settled.'],
        ['las la-undo', 'Payments that fail', 'See which ones failed and why, so someone can act the same day.'],
    ]],
    'example' => ['One payment, from request to matched', 'A company in {city} is paid by a customer abroad.', fn ($m, $f) => [
        $card('Ask for payment', 'The customer gets a link for the exact invoice amount.', [['Invoice', 'No. 1042'], ['Amount', $f(1500 * $m['k'])], ['Status', 'Sent']]),
        $card('Choose the route', 'The customer’s currency decides which provider is used.', [['Customer pays in', $m['foreign']], ['Route', 'International'], ['Your rules', 'Passed']]),
        $card('Get the answer', 'The provider approves the payment and the time is recorded.', [['Result', 'Approved'], ['Reference', 'Saved'], ['Status', 'Paid']]),
        $card('Match the invoice', 'The payment is set against the invoice for you.', [['Invoice', $f(1500 * $m['k'])], ['Matched', $f(1500 * $m['k'])], ['Still open', $f(0)]]),
    ], 'An example only, before provider fees and exchange differences. Your payment providers set both.'],
    'fit' => [['You use more than one payment provider', 'You sell in several currencies', 'Someone matches payments to invoices by hand', 'You want your own rules before a payment goes through'],
        [['You only need to send invoices', 'p:invoice', 'See our invoicing software'], ['You need one simple checkout on a website', 'p:web-integrations', 'See web integrations'], ['You need a full online shop', 's:web-development', 'See web development']]],
    'steps' => ['How we set it up', [['List your providers', 'Tell us which gateways, banks and currencies you use now.'], ['Agree the rules', 'We write down which payments go where and which ones need approval.'], ['Test before real money', 'We use each provider’s test mode, including failed payments and refunds, and then go live.']]],
    'faq' => [
        ['Does Payauth hold our money?', 'No. Your payment providers and bank move and hold the money. Payauth manages the requests, approvals and records.'],
        ['Do we still need a merchant account?', 'Yes. You keep your own agreement with each payment provider.'],
        ['How are card details handled?', 'We plan the checkout so that card details go to your payment provider and are not stored in Payauth.'],
    ],
    'local' => [
        'ae' => ['Can we sell abroad and report in dirhams?', 'Yes. Payments are routed by currency and recorded against one AED ledger. Your accountant confirms the exchange rate to use.'],
        'us' => ['Can we accept ACH as well as cards?', 'Yes, if your payment provider offers it. ACH takes longer to clear, so the invoice shows as pending until it does.'],
        'uk' => ['Can we take bank payments as well as cards?', 'Yes, if your provider offers them. Each payment is matched to its invoice in the same way.'],
        'au' => ['Can we take PayID and cards?', 'Yes, if your provider or bank offers both. Payments are matched to the invoice whichever way they arrive.'],
        'in' => ['Can we accept UPI and cards?', 'Yes, through a payment provider that supports both. The UPI reference is saved with the invoice.'],
        'my' => ['Can we accept DuitNow and e-wallets?', 'Yes, DuitNow and Touch ’n Go eWallet are supported through your provider, beside cards.'],
    ],
],

'school-erp' => [
    'features' => ['What the school office can run', [
        ['las la-user-graduate', 'Admissions', 'Keep each application, document and decision together, from enquiry to first day.'],
        ['las la-wallet', 'Fees', 'Set instalments, record payments and see which families still owe.'],
        ['las la-table', 'Timetables', 'Plan classes, teachers and rooms without double bookings.'],
        ['las la-clipboard-check', 'Attendance', 'Teachers mark the class once, and the office sees it straight away.'],
        ['las la-sms', 'Parent messages', 'Tell parents about absence, fees and events from the same system.'],
        ['las la-chart-area', 'Reports', 'See attendance and fee collection by class, without a spreadsheet for each one.'],
    ]],
    'example' => ['One pupil, one school year', 'Follow a new pupil at a school in {city}.', fn ($m, $f) => [
        $card('Join', 'The application, documents and class place are in one record.', [['Documents', '4 of 4'], ['Class', 'Year 3'], ['Decision', 'Accepted']]),
        $card('Pay in parts', 'The yearly fee is split into three.', [['Yearly fee', $f(3000 * $m['k'])], ['Instalments', '3'], ['Each one', $f(1000 * $m['k'])]]),
        $card('Miss a day', 'The teacher marks the class, and the parent hears the same morning.', [['Marked', '8:40 am'], ['Parent told', '8:45 am'], ['Reply', 'Unwell']]),
        $card('Check the term', 'The office sees the family’s position without searching.', [['Paid so far', $f(1000 * $m['k'])], ['Still to pay', $f(2000 * $m['k'])], ['Overdue', $f(0)]]),
    ], 'Example figures only. Your classes, fees and messages are set up with you.'],
    'fit' => [['Admissions are on paper or in email', 'Fee records and class lists do not match', 'Parents call the office for small things', 'Every class keeps its own spreadsheet'],
        [['You want a website for the school', 's:web-development', 'See web development'], ['Staff need Microsoft 365 or Google accounts', 's:microsoft-365', 'See Microsoft 365 and Workspace'], ['Parents should book meeting times', 'p:instant-appointments', 'See Instant Appointments']]],
    'steps' => ['How a school moves over', [['Agree the school year', 'Terms, classes, fee plans and who can see what.'], ['Load pupils and balances', 'We import your lists, and the office checks a few classes against its own records.'], ['Start with one part', 'Most schools begin with fees or attendance, then add the rest between terms.']]],
    'faq' => [
        ['Who can see a pupil’s record?', 'You decide by role. Teachers see their classes, the office sees what it needs and parents see their own child.'],
        ['Can we start in the middle of the year?', 'Yes. We load current classes and what each family still owes. A term break is the easiest time.'],
        ['Can one group run several schools?', 'Yes. Each campus keeps its own classes and fees, and the group office can see them all.'],
    ],
    'local' => [
        'ae' => ['Can it follow both Indian and British curriculum years?', 'Yes. The year can start in April or September, and each campus can use its own calendar.'],
        'us' => ['How does this fit with FERPA?', 'Access is set by role, so staff see only the records they need. Your school decides its own policy, and we set the system to match it.'],
        'uk' => ['Does it replace our MIS for the school census?', 'Talk to us first. State schools need software that can produce the census return, so we check that need before we suggest a change. Independent schools and tutoring centres are a simpler fit.'],
        'au' => ['Does it follow four terms and different state dates?', 'Yes. Term dates are set for each campus, so schools in different states can share one system.'],
        'in' => ['Can we collect fees by UPI?', 'Yes, through a payment provider that supports UPI. The receipt is recorded against the pupil’s fee plan.'],
        'my' => ['Can parents get messages in Bahasa Malaysia?', 'Yes. We write each message in the languages you use, and you approve the wording first.'],
    ],
],
];

$put = static function (int $pid, int $cid, int $sort, string $type, string $heading, ?string $sub, ?string $body, ?array $items): void {
    db_exec('INSERT INTO product_page_sections (product_id, country_id, section_type, heading, subheading, body, items, sort_order, is_published) VALUES (?,?,?,?,?,?,?,?,1)',
        [$pid, $cid, $type, $heading, $sub, $body, $items === null ? null : json_encode($items, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), $sort]);
};

// Turns 'p:slug' / 's:slug' into this country's page. A wrong slug stops the load.
$link = static function (string $ref, array $c): string {
    [$kind, $slug] = explode(':', $ref);
    $path = $c['code'] . ($kind === 'p' ? '/products/' : '/services/') . $slug . '-' . $c['slug_suffix'];
    if (!is_file(__DIR__ . '/../' . $path . '.php')) { throw new RuntimeException("No page: $path"); }
    return '/' . $path . '/';
};
$fitItems = static fn (array $fit, array $c): array => [
    ...array_map(static fn (string $t): array => ['text' => $t], $fit[0]),
    ...array_map(static fn (array $o): array => ['text' => $o[0], 'url' => $link($o[1], $c), 'link' => $o[2]], $fit[1]),
];

db()->beginTransaction();
$n = 0;
foreach ($markets as $code => $m) {
    $c = db_one('SELECT * FROM countries WHERE code = ?', [$code]);
    $cid = (int) $c['id'];
    $f = static fn (float $v): string => $money($m, $v);
    foreach ($pages as $slug => $p) {
        if (!isset($p['local'][$code])) { continue; } // Connect ERP UAE has its own loader
        $product = db_one('SELECT p.id, COALESCE(NULLIF(pc.title, ""), p.title) AS name FROM products p LEFT JOIN product_content pc ON pc.product_id = p.id AND pc.country_id = ? WHERE p.slug = ?', [$cid, $slug]);
        $pid = (int) $product['id'];
        $t = static fn (string $s): string => strtr($s, ['{city}' => $m['city'], '{name}' => $product['name']]);

        db_exec('DELETE FROM product_page_sections WHERE product_id = ? AND country_id = ?', [$pid, $cid]);
        db_exec('DELETE FROM faqs WHERE page_type = "product" AND reference_id = ? AND country_id = ?', [$pid, $cid]);

        $put($pid, $cid, 10, 'feature_grid', $t($p['features'][0]), null, null,
            array_map(static fn (array $i): array => ['icon' => $i[0], 'title' => $i[1], 'text' => $i[2]], $p['features'][1]));
        [$h, $sub, $cards, $note] = $p['example'];
        $put($pid, $cid, 20, 'worked_example', $h, $t($sub), '<p>' . esc($note) . '</p>', $cards($m, $f));
        $put($pid, $cid, 30, 'fit', 'Is ' . $product['name'] . ' right for you?', null, null, $fitItems($p['fit'], $c));
        $put($pid, $cid, 40, 'process_steps', $p['steps'][0], null, null, array_map(static fn (array $i): array => ['title' => $i[0], 'text' => $i[1]], $p['steps'][1]));
        $put($pid, $cid, 50, 'faq', 'Questions about ' . $product['name'], null, null, null);
        foreach ([$p['local'][$code], ...$p['faq']] as $i => [$q, $a]) {
            db_exec('INSERT INTO faqs (page_type, reference_id, country_id, question, answer, sort_order, is_active) VALUES ("product", ?, ?, ?, ?, ?, 1)', [$pid, $cid, $q, $a, ($i + 1) * 10]);
        }
        $n++;
    }

    // Toolfab already has its features and photo: add the fit guide, steps and questions.
    $pid = (int) db_value('SELECT id FROM products WHERE slug = "toolfab"');
    db_exec('DELETE FROM product_page_sections WHERE product_id = ? AND country_id = ? AND section_type IN ("fit", "process_steps", "faq")', [$pid, $cid]);
    db_exec('DELETE FROM faqs WHERE page_type = "product" AND reference_id = ? AND country_id = ?', [$pid, $cid]);
    $put($pid, $cid, 100, 'fit', 'Is Toolfab right for you?', null, null, $fitItems([
        ['Buyers ask for a list of plants, machines and past projects', 'Your current site shows less than your factory can do', 'You sell large jobs, where the enquiry matters more than a basket', 'You want to add projects yourself after launch'],
        [['You sell standard items online', 's:web-development', 'See web development'], ['You need to run stock, purchasing and accounts', 'p:connect-erp', 'See Connect ERP'], ['You want to follow each enquiry to an order', 'p:crm-leads', 'See CRM Leads']],
    ], $c));
    $put($pid, $cid, 110, 'process_steps', 'How your site comes together', null, null, [
        ['title' => 'Collect the proof', 'text' => 'Plants, capacities, certificates, photos and the projects you are allowed to show.'],
        ['title' => 'Arrange it for buyers', 'text' => 'We put the answers a buyer checks first at the top, with one clear way to ask for a price.'],
        ['title' => 'Launch and hand over', 'text' => 'You check every figure before it goes live. Then we show your team how to add new projects.'],
    ]);
    $put($pid, $cid, 120, 'faq', 'Questions about Toolfab', null, null, null);
    foreach ([
        ['Will our site look the same as TOOLFAB Towers?', 'No. The base is shared, and the design, photos and wording are yours.'],
        ['We do not have good photos. Can we still start?', 'Yes. We begin with the best ones you have and give you a list of the shots to take next.'],
        ['Can we add projects ourselves?', 'Yes. Your team can add a project with its photos and details from the admin pages.'],
        ['Can we list certificates and capacities?', 'Yes, as long as they are current. We ask you to confirm each one before it is published.'],
    ] as $i => [$q, $a]) {
        db_exec('INSERT INTO faqs (page_type, reference_id, country_id, question, answer, sort_order, is_active) VALUES ("product", ?, ?, ?, ?, ?, 1)', [$pid, $cid, $q, $a, ($i + 1) * 10]);
    }
    $n++;
}
assert($n === 6 * 13 - 1);
db()->commit();
echo "$n product pages loaded\n";
