<?php

/*
|--------------------------------------------------------------------------
| Languages
|--------------------------------------------------------------------------
| The languages a person can choose, written in their own language, with the writing direction. Text is translated with Laravel's JSON files:
| lang/{code}.json maps the English sentence to its translation, and anything missing falls back to English. Add a language by adding a line
| here and a lang/{code}.json file. See docs/LANGUAGES.md.
*/
return [
    'default' => 'en',
    'cookie' => 'hz_locale',
    'supported' => [
        'en' => ['name' => 'English', 'dir' => 'ltr', 'carbon' => 'en'],
        'ur' => ['name' => 'اردو', 'dir' => 'rtl', 'carbon' => 'ur'],
        'ar' => ['name' => 'العربية', 'dir' => 'rtl', 'carbon' => 'ar'],
        'hi' => ['name' => 'हिन्दी', 'dir' => 'ltr', 'carbon' => 'hi'],
        'es' => ['name' => 'Español', 'dir' => 'ltr', 'carbon' => 'es'],
        'de' => ['name' => 'Deutsch', 'dir' => 'ltr', 'carbon' => 'de'],
        'fr' => ['name' => 'Français', 'dir' => 'ltr', 'carbon' => 'fr'],
        // Partly translated (the core screens); anything missing from lang/et.json shows in English. Built by tools/i18n/make_et.py.
        'et' => ['name' => 'Eesti', 'dir' => 'ltr', 'carbon' => 'et', 'partial' => true],
    ],

    // The main time zone of countries that span several, used when someone picks a country while creating a workspace.
    // Countries with one zone need no entry.
    'country_zone' => [
        'US' => 'America/New_York', 'CA' => 'America/Toronto', 'AU' => 'Australia/Sydney', 'BR' => 'America/Sao_Paulo', 'RU' => 'Europe/Moscow',
        'MX' => 'America/Mexico_City', 'ID' => 'Asia/Jakarta', 'GB' => 'Europe/London', 'DE' => 'Europe/Berlin', 'ES' => 'Europe/Madrid',
        'PT' => 'Europe/Lisbon', 'KZ' => 'Asia/Almaty', 'CN' => 'Asia/Shanghai', 'NZ' => 'Pacific/Auckland', 'AR' => 'America/Argentina/Buenos_Aires',
        'CL' => 'America/Santiago', 'UA' => 'Europe/Kyiv', 'EC' => 'America/Guayaquil', 'MN' => 'Asia/Ulaanbaatar', 'CD' => 'Africa/Kinshasa',
        'MY' => 'Asia/Kuala_Lumpur', 'PK' => 'Asia/Karachi', 'FR' => 'Europe/Paris', 'NL' => 'Europe/Amsterdam', 'IE' => 'Europe/Dublin', 'AE' => 'Asia/Dubai',
    ],
];
