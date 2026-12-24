<?php
/**
 * Full-size photography for the products that have it, keyed by slug.
 * Files: assets/imgs/products/{slug}-3840.webp and -1600.webp (srcset pair).
 * Photos are Unsplash-licensed scenes of where the product is used. They are
 * not screenshots, so alt text describes the scene and never the software.
 */

declare(strict_types=1);

const PRODUCT_MEDIA = [
    'billbook' => [
        'heading' => 'The bill is done before the queue grows.',
        'text'    => 'Scan or search, take the payment and print. Stock and the customer ledger update from the same bill.',
        'alt'     => 'Staff serving customers at a grocery counter with rice prices on boards above',
    ],
    'toolfab' => [
        'heading' => 'Heavy engineering, shown at full scale.',
        'text'    => 'Buyers of steel towers want to see the plant, the process and the people before they send a drawing.',
        'alt'     => 'Crane standing beside a wind tower section during erection at dusk',
    ],
];
