<?php

return [
    'phone' => '+998 (71) 244-87-49',
    'email' => 'info@agroxizmat.uz',

    // Yangi xabar haqida bildirishnoma boradigan manzil. Bo'sh bo'lsa xat yuborilmaydi.
    'notify_email' => env('SITE_NOTIFY_EMAIL'),

    // Faqat shu manzillardan kelgan X-Forwarded-* sarlavhalariga ishoniladi, aks holda IP soxtalashtiriladi.
    'trusted_proxies' => array_filter(explode(',', (string) env('TRUSTED_PROXIES', '127.0.0.1'))),
];
