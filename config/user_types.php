<?php

return [
    // Guest (không login)
    'default' => [
        'label'        => 'Guest',
        'icon'         => 'bi bi-person-fill text-secondary',
        'views'        => 100,
        'wait'         => 15,
        'captcha'      => true,
        'can_buy_packs' => false,
        'max_request' => 10,
    ],

    // 2: Login Users
    2 => [
        'label'        => 'Login Users',
        'icon'         => 'bi bi-person-check-fill text-success',
        'views'        => 200,
        'wait'         => 15,
        'captcha'      => true,
        'can_buy_packs' => false,
        'max_request' => 10,
    ],

    // 3: Verified Email
    3 => [
        'label'        => 'Verified Email',
        'icon'         => 'bi bi-envelope-check-fill text-info',
        'views'        => 300,
        'wait'         => 0,
        'captcha'      => true,
        'can_buy_packs' => false,
        'max_request' => 10,
    ],

    // 4: Pro Users
    4 => [
        'label'        => 'Pro Users',
        'icon'         => 'bi bi-star-fill text-warning',
        'views'        => 400,
        'wait'         => 0,
        'captcha'      => false,
        'can_buy_packs' => true,   // Pro được mua gói lớn
        'max_request' => 10,
    ],

    // 5: Loyalty
    5 => [
        'label'        => 'Loyalty',
        'icon'         => 'bi bi-gem text-primary',
        'views'        => 500,
        'wait'         => 0,
        'captcha'      => false,
        'can_buy_packs' => true,
        'max_request' => 10,
    ],
];
