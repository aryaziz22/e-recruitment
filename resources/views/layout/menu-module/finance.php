<?php

return [
    'text' => 'Finance Accounting',
    'icon' => 'ki-outline ki-cheque',
    'sub' => [
        [
            'text' => 'Master Data',
            'sub' => [
                [
                    'text' => 'Period',
                    'url' =>  'fa/masterdata/period',
                    'visible' => 'period.index',
                ],
                [
                    'text' => 'CoA',
                    'url' => 'fa/masterdata/coa',
                    'visible' => 'coa.index',
                ],
                [
                    'text' => 'Bank Account',
                    'url' => 'fa/masterdata/bank-account',
                    'visible' => 'bank-account.index',
                ],
                [
                    'text' => 'Currency',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Cost Center',
                    'url' => 'fa/masterdata/cost-center',
                    'visible' => 'cost-center.index',
                ],
                [
                    'text' => 'Profit Center',
                    'url' => 'fa/masterdata/profit-center',
                    'visible' => 'profit-center.index',
                ],
                [
                    'text' => 'Tax',
                    'url' => 'fa/masterdata/tax',
                    'visible' => 'tax.index',
                ],
            ],
        ],
        [
            'text' => 'Setting',
            'sub' => [
                [
                    'text' => 'Account',
                    'url' =>  'fa/setting/account',
                    'visible' => 'setting-account.index',
                ],
                [
                    'text' => 'Consolidation CoA',
                    'url' => 'fa/setting/consolidation-account',
                    'visible' => 'consolidation-account.index',
                ],
                [
                    'text' => 'Cashflow',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Profit Loss',
                    'url' => '',
                    'visible' => '',
                ],
            ],
        ],
        [
            'text' => 'Transaction',
            'sub' => [
                [
                    'text' => 'Sales Order',
                    'url' => 'fa/transaction/sales-order',
                    'visible' => 'sales-order.index',
                ],
                [
                    'text' => 'Payment Request',
                    'url' => 'fa/transaction/payment-request',
                    'visible' => 'payment-request.index',
                ],
                [
                    'text' => 'Payment',
                    'url' => 'fa/transaction/payment',
                    'visible' => 'payment.index',
                ],
                [
                    'text' => 'Billing',
                    'url' => 'fa/transaction/billing',
                    'visible' => 'billing.index',
                ],
                [
                    'text' => 'Incoming Payment',
                    'url' => 'fa/transaction/incoming-payment',
                    'visible' => 'incoming-payment.index',
                ],
                [
                    'text' => 'General Ledger',
                    'url' => 'fa/transaction/general-ledger',
                    'visible' => 'general-ledger.index',
                ],
                [
                    'text' => 'Petty Cash',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Tax Invoice',
                    'url' => '',
                    'visible' => '',
                ],
            ],
        ],
        [
            'text' => 'Report',
            'sub' => [
                [
                    'text' => 'Balance Sheet',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Trial Balance',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Profit and Loss',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Cashflow',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Cash Opname',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Revenue',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Expense',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Account Payable Aging',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Account Receivable Aging',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'General Ledger',
                    'url' => '',
                    'visible' => '',
                ],
                [
                    'text' => 'Tax Report',
                    'url' => '',
                    'visible' => '',
                ],
            ],
        ],
    ]
];
