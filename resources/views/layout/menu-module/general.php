<?php

return [
    'text' => 'General',
    'icon' => 'ki-outline ki-setting-2',
    'sub' => [
        [
            'text' => 'Master Data',
            'sub' => [
                [
                    'text' => 'Module',
                    'url' => 'general/md/module',
                    'visible' => 'module.index',
                ],
                [
                    'text' => 'Document Type',
                    'url' => 'general/md/document-type',
                    'visible' => 'document-type.index',
                ],
                [
                    'text' => 'Partner Type',
                    'url' => 'general/md/partner-type',
                    'visible' => 'partner-type.index',
                ],
                [
                    'text' => 'Employee',
                    'url' => 'general/md/employee',
                    'visible' => 'employee.index',
                ],
            ]
        ],
        [
            'text' => 'Settings',
            'sub' => [
                [
                    'text' => 'User',
                    'url' => 'general/setting/user',
                    'visible' => 'user.index',
                ],
                [
                    'text' => 'Role',
                    'url' => 'general/setting/role',
                    'visible' => 'role.index',
                ],
                // [
                //     'text' => 'Company',
                //     'url' => 'general/setting/company',
                //     'visible' => 'company.index',
                // ],
                [
                    'text' => 'Branch',
                    'url' => 'general/setting/branch',
                    'visible' => 'branch.index',
                ],
                [
                    'text' => 'Workflow Config',
                    'url' => 'general/setting/workflow-config',
                    'visible' => 'workflow-config.index',
                ],
                [
                    'text' => 'Running Number',
                    'url' => 'general/setting/running-number',
                    'visible' => 'running-number.index',
                ],
                [
                    'text' => 'Partner',
                    'url' => 'general/setting/partner',
                    'visible' => 'partner.index',
                ],
            ]
        ]
    ]
];
