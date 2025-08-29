<?php

return [
    'text' => 'Material Management',
    'icon' => 'ki-filled ki-abstract-26',
    'sub' => [
        [
            'text' => 'Master Data',
            'sub' => [
                 [
                    'text' => 'Unit of Measure',
                    'url' => 'mm/masterdata/uom',
                    'visible' => 'uom.index',
                ],
                [
                    'text' => 'Warehouse',
                    'url' => 'mm/masterdata/warehouse',
                    'visible' => 'warehouse.index',
                ],
                [
                    'text' => 'Storage',
                    'url' => 'mm/masterdata/storage',
                    'visible' => 'storage.index',
                ],
                [
                    'text' => 'Material Type',
                    'url' => 'mm/masterdata/material-type',
                    'visible' => 'material-type.index',
                ],
                [
                    'text' => 'Material Item',
                    'url' => 'mm/masterdata/material-item',
                    'visible' => 'material-item.index',
                ],
                [
                    'text' => 'Service',
                    'url' => '',
                    'visible' => '',
                ],
            ],
        ],
        [
            'text' => 'Setting',
            'sub' => [
                [
                    'text' => 'Inventory Valuation',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Margin',
                    'url' => '',
                    'visible' => '',
                ],
            ],
        ],
        [
            'text' => 'Transaction',
            'sub' => [
                [
                    'text' => 'Material Request',
                    'url' => 'mm/transaction/material-request',
                    'visible' => '',
                ],
                [
                    'text' => 'Purchase Requisition',
                    'url' => 'mm/transaction/purchase-requisition',
                    'visible' => '',
                ],
                [
                    'text' => 'Purchase Order',
                    'url' => 'mm/transaction/purchase-order',
                    'visible' => '',
                ],
                [
                    'text' => 'Goods Receipt',
                    'url' => 'mm/transaction/goods-receipt',
                    'visible' => '',
                ],
                [
                    'text' => 'Goods Issue',
                    'url' => 'mm/transaction/goods-issue',
                    'visible' => '',
                ],
                // [
                //     'text' => 'Service Acceptance',
                //     'url' => '',
                //     'visible' => '',
                // ],
                [
                    'text' => 'Inventory Movement',
                    'url' => 'mm/transaction/inventory-movement',
                    'visible' => '',
                ],
                [
                    'text' => 'Material Return',
                    'url' => 'mm/transaction/material-return',
                    'visible' => '',
                ],
                [
                    'text' => 'Stock Opname',
                    'url' => 'mm/transaction/stock-opname',
                    'visible' => '',
                ],
                [
                    'text' => 'Material Dispose',
                    'url' =>  'mm/transaction/material-dispose',
                    'visible' => '',
                ],
            ],
        ],
        [
            'text' => 'Report',
            'sub' => [
                [
                    'text' => 'Stock Card',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Material Request',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Purchase Requisition',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Purchase Order',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Goods Receipt',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Goods Issue',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Service Acceptance',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Inventory Movement',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Material Return',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Material Dispose',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Stock Opname',
                    'url' => '',
                    'visible' => '',
                ],
            ],
        ],
    ]
];
