<?php

return json_decode(json_encode([
    [
        'text' => 'Dashboard',
        'icon' => 'ki-outline ki-home-3',
        'url' => '/'
    ],
    require(resource_path() . '/views/layout/menu-module/general.php'),
    require(resource_path() . '/views/layout/menu-module/finance.php'),
    require(resource_path() . '/views/layout/menu-module/mm.php'),
]));
