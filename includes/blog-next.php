<?php
/** Blog index: what the guides are for, and where to go for the work itself. Expects $country in scope. */

declare(strict_types=1);

$servicePage = static fn (string $slug): string => '/' . $country['code'] . '/services/' . $slug . '-' . $country['slug_suffix'] . '/';
render_fit_section('What our guides are for', [
    ['text' => 'Dates, rules and costs in plain words'],
    ['text' => 'What a project involves, before you ask anyone for a price'],
    ['text' => 'Steps you can take yourself first'],
    ['text' => 'Written for owners and managers, so no technical background is needed'],
    ['text' => 'You need stock, orders and accounts in one system', 'url' => $servicePage('erp-crm'), 'link' => 'ERP and CRM'],
    ['text' => 'You need a new website, or a better one', 'url' => $servicePage('web-development'), 'link' => 'Web development'],
    ['text' => 'You want repeated work to run by itself', 'url' => $servicePage('automation'), 'link' => 'Automation'],
    ['text' => 'Your question is not covered here', 'url' => '/' . $country['code'] . '/contact/', 'link' => 'Ask an engineer'],
], 'Each guide gives you', 'When you want it done for you');
