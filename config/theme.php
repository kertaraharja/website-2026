<?php

/*
|--------------------------------------------------------------------------
| Theme
|--------------------------------------------------------------------------
|
| Brand tokens shared between Blade and non-Tailwind contexts (e.g. emails,
| PDF exports). The Tailwind palette in tailwind.config.js is the source of
| truth for CSS utility classes — keep these two in sync manually if the
| brand color changes.
|
*/

return [

    'colors' => [
        'primary' => 'oklch(0.4689 0.0754 199.82)', // #10676b — matches tailwind.config.js primary-600
        'secondary' => 'oklch(0.479 0.097 231)', // blue — matches tailwind.config.js secondary-500
    ],

    'logo' => [
        'mark' => env('THEME_LOGO_MARK', 'BPR'),
        'path' => env('THEME_LOGO_PATH'),
    ],

    'font' => 'Inter',
];
