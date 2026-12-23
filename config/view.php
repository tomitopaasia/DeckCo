<?php

return [
    'paths' => [resource_path('views')],

    'compiled' => env('VIEW_COMPILED_PATH', realpath(storage_path('framework/views'))),

    // PHP 8.5.0 Windowsis ei suuda luua ajutist faili, mille nimi on pikem kui 35 märki.
    // Vaate vahefaili nimi on 32 märki + laiend, seega ".php" asemel on lühem laiend.
    'compiled_extension' => 'vw',
];
