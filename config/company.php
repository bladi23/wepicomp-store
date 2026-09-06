<?php

return [
    'name' => 'WEPI COMP',
    'legal_name' => 'WEPI COMP',
    'ruc' => '2300716038001',
    'slogan' => 'Transformando tu mundo con tecnología innovadora',
    'email' => 'wepicomp@hotmail.com',
    'order_notifications_email' => env('ORDER_NOTIFICATIONS_EMAIL', env('MAIL_FROM_ADDRESS', 'wepicomp@hotmail.com')),
    'phone_display' => '099 100 4204',
    'phone_e164' => '+593991004204',
    'whatsapp' => 'https://wa.me/593991004204',
    'advisor' => 'Bladimir',
    'hours' => [
        'Lunes a sábado' => '09:00 a 18:00',
        'Domingo' => '10:00 a 17:00',
    ],
    'payment_methods' => ['Transferencia', 'Efectivo', 'Tarjetas de crédito'],
    'pricing' => [
        'card_surcharge_percent' => 17,
    ],
    'shipping' => [
        'carrier' => 'Tramaco Express',
        'standard' => 15,
        'with_monitor' => 20,
        'free_globally' => (bool) env('WEPI_FREE_SHIPPING', false),
        'free_codes' => ['ENVIOGRATIS'],
    ],
    'demo_bank_accounts' => [
        ['bank' => 'Banco Pichincha', 'type' => 'Cuenta corriente', 'number' => 'DEMO-2100000001'],
        ['bank' => 'Banco Guayaquil', 'type' => 'Cuenta corriente', 'number' => 'DEMO-2200000002'],
    ],
    'bank_holder' => 'WEPI COMP SAS',
    'socials' => [
        'Instagram' => 'https://www.instagram.com/wepicomp/',
        'Facebook' => 'https://www.facebook.com/194496247085770',
        'TikTok' => 'https://www.tiktok.com/@wepicomp?is_from_webapp=1&sender_device=pc',
    ],
    'branches' => [
        [
            'name' => 'Matriz',
            'title' => 'Av. Esmeraldas',
            'address' => 'Frente al Banco Pichincha, sector del Indio Colorado.',
            'map_url' => 'https://maps.app.goo.gl/xPEFTvxEGkpicAXh8',
        ],
        [
            'name' => 'Sucursal 1',
            'title' => 'Av. Quito',
            'address' => 'Sector Cinco Esquinas.',
            'map_url' => 'https://www.google.com/maps/place/WEPI+COMP/@-0.2544204,-79.1699112,17z/data=!3m1!4b1!4m6!3m5!1s0x91d5470020672825:0xb3a90aed55a4a8eb!8m2!3d-0.2544204!4d-79.1673363!16s%2Fg%2F11vy13hv9b?entry=tts&g_ep=EgoyMDI2MDkwMS4wIPu8ASoASAFQAw%3D%3D&skid=904e0017-170c-4b0f-a615-f0424ac9c610',
        ],
        [
            'name' => 'Sucursal 2',
            'title' => 'Av. Chone, km 2½',
            'address' => 'Cerca de Bombolí Shopping.',
            'map_url' => 'https://maps.app.goo.gl/8GwXYW3JeFqPvwj87',
        ],
    ],
];
