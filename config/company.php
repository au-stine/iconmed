<?php

/*
|--------------------------------------------------------------------------
| Company details for generated documents
|--------------------------------------------------------------------------
|
| These appear on the letterhead and footer of every generated PDF (invoice,
| cash sale, delivery note, inventory sheet).
|
| PLACEHOLDERS — the address, phone, email and tax identifiers below are
| stand-ins. Replace them with IconMed's registered details before issuing
| any of these documents to a customer; a KRA PIN in particular is required
| for a tax invoice to be valid in Kenya.
|
*/

return [
    'name'    => env('COMPANY_NAME', 'IconMed Supplies'),
    'tagline' => env('COMPANY_TAGLINE', 'Certified Medical Supplies'),

    'address' => [
        env('COMPANY_ADDRESS_LINE1', 'P.O. Box 00000-00100'),
        env('COMPANY_ADDRESS_LINE2', 'Nairobi'),
        env('COMPANY_ADDRESS_LINE3', 'Kenya'),
    ],

    'phone' => env('COMPANY_PHONE', '+254 758 743 913'),
    'email' => env('COMPANY_EMAIL', 'sales@iconmed.co.ke'),

    'kra_pin'  => env('COMPANY_KRA_PIN', 'P000000000X'),
    'currency' => env('COMPANY_CURRENCY', 'KES'),

    // Shown in the footer of payment documents.
    'bank' => [
        'name'    => env('COMPANY_BANK_NAME', 'Bank name'),
        'account' => env('COMPANY_BANK_ACCOUNT', '0000000000'),
        'branch'  => env('COMPANY_BANK_BRANCH', 'Branch'),
    ],
];
