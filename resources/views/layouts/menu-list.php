<?php

return json_decode(json_encode([
    [
        'text' => 'Dashboard',
        'icon' => 'ki-filled ki-home-3',
        'url' => ''
    ],
    require(resource_path() . '/views/layouts/menu-module/general.php'),
    require(resource_path() . '/views/layouts/menu-module/finance.php'),
    require(resource_path() . '/views/layouts/menu-module/mm.php'),
]));
