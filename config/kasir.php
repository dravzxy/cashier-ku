<?php

return [
    'app_name' => 'Rajen-Store',
    'store_name' => 'Rajen-Store',
    'store_address' => 'Jl. Merdeka No. 1',
    'store_phone' => '(021) 1234-5678',
    
    'currency' => 'IDR',
    'currency_symbol' => 'Rp',
    
    'payment_methods' => [
        'tunai' => 'Tunai',
        'debit' => 'Debit',
        'qris' => 'QRIS',
        'transfer_bank' => 'Transfer Bank',
    ],

    'discount' => [
        'member' => true,
        'min_purchase_for_discount' => 100000,
    ],

    'stock' => [
        'notification_enabled' => true,
        'default_min_stock' => 10,
    ],
];