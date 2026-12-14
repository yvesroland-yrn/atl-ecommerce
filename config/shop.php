<?php

return [
    'name' => env('SHOP_NAME', 'ATL Electronics'),
    'tagline' => env('SHOP_TAGLINE', 'Climatisation, électroménager & projets'),
    'shipping_fee' => (int) env('SHOP_SHIPPING_FEE', 1000),
    'phone' => env('SHOP_PHONE', '+225 07 00 00 00 00'),
    'whatsapp' => env('SHOP_WHATSAPP', '2250700000000'),
    'email' => env('SHOP_EMAIL', 'contact@atl.ci'),
    'whatsapp' => env('SHOP_WHATSAPP'), // ex. 2250700000000 (format international, sans +)
    'address' => env('SHOP_ADDRESS', 'Abidjan, Côte d\'Ivoire'),
    'hours' => env('SHOP_HOURS', 'Lundi – samedi, 8 h – 19 h'),
];
