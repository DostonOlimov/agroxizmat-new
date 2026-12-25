<?php

/*
 * Sayt tillari. Kalitlar URL prefiksi bo'lib, eski sayt manzillari bilan bir xil:
 * mavjud havolalar buzilmasligi uchun ularni o'zgartirmang.
 */
return [
    // Manzilda til ko'rsatilmaganda (masalan, saytga birinchi kirishda) ochiladigan til.
    'landing' => 'oz-OZ',

    // Tarjimasi yo'q matnlar shu tilda ko'rsatiladi: asosiy tarkib shu tilda kiritilgan.
    'default' => 'uz-UZ',

    'supported' => [
        'uz-UZ' => ['name' => 'Ўзбекча', 'hreflang' => 'uz-Cyrl'],
        'oz-OZ' => ['name' => "O'zbekcha", 'hreflang' => 'uz-Latn'],
        'ru-RU' => ['name' => 'Русский', 'hreflang' => 'ru'],
        'en' => ['name' => 'English', 'hreflang' => 'en'],
    ],
];
