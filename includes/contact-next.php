<?php
/**
 * Contact pages: what happens after someone writes, and quicker routes for
 * people who came for something else. Expects $country in scope.
 */

declare(strict_types=1);

$hours = setting('response_time_hours', '4');
$base  = '/' . $country['code'];
render_product_sections([[
    'section_type' => 'worked_example',
    'heading'      => 'What happens after you press send',
    'subheading'   => 'You deal with the people who would do the work, from the first reply.',
    'items'        => json_encode([
        ['title' => 'We read it', 'text' => 'An engineer reads your message, so you do not explain it twice.', 'rows' => [['First reply', "Within $hours hours"], ['On', 'Business days'], ['Read by', 'An engineer']]],
        ['title' => 'We ask what is missing', 'text' => 'Usually a few short questions by email, WhatsApp or a call. You choose.', 'rows' => [['Questions', 'A few'], ['Where', 'You choose'], ['Cost', 'Free']]],
        ['title' => 'You get a written scope', 'text' => 'It lists what we would build, what we would leave out and the price.', 'rows' => [['Work included', 'Listed'], ['Price in', $country['currency']], ['Pressure to sign', 'None']]],
        ['title' => 'You decide', 'text' => 'Say yes and we agree a start date. Say no and you keep the scope.', 'rows' => [['Start date', 'Agreed'], ['The scope', 'Yours to keep'], ['Next step', 'Up to you']]],
    ]),
    'body' => '',
]], [], $country);
render_fit_section('Get a useful answer sooner', [
    ['text' => 'What you want to fix, in your own words'],
    ['text' => 'The software or website you use today'],
    ['text' => 'How many people will use it'],
    ['text' => 'Any date you have to meet, and a budget range if you have one'],
    ['text' => 'You want to see ready-made software first', 'url' => $base . '/products/', 'link' => 'See our products'],
    ['text' => 'You are still working out which service you need', 'url' => $base . '/services/', 'link' => 'Compare services'],
    ['text' => 'You want to see what we have built', 'url' => '/our-works/', 'link' => 'See our works'],
], 'Tell us', 'Look around first');
