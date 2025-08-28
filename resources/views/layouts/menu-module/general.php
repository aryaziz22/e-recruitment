<?php

return [
    'text' => 'General',
    'icon' => 'ki-filled ki-setting-2',
    'sub' => [
        [
            'text' => 'Settings',
            'sub' => [
                [
                    'text' => 'User',
                    'url' => 'general/setting/user',
                    'visible' => 'user.index',
                ],
                // [
                //     'text' => 'Role',
                //     'url' => '/',
                //     'visible' => '',
                // ],
                // [
                //     'text' => 'Company',
                //     'url' => 'general/setting/company',
                //     'visible' => 'company.index',
                // ],
                [
                    'text' => 'Branch',
                    'url' => 'general/setting/branch',
                    'visible' => '',
                ],
                // [
                //     'text' => 'Workflow Config',
                //     'url' => '/',
                //     'visible' => '',
                // ],
                // [
                //     'text' => 'Running Number',
                //     'url' => '/',
                //     'visible' => '',
                // ],
                [
                    'text' => 'Partner',
                    'url' => 'general/setting/partner',
                    'visible' => '',
                ],
            ]
        ]
    ]
];
