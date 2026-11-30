<?php

return [
    'required' => ':attribute: kötelező mező.',
    'string' => ':attribute: szöveget adj meg.',
    'integer' => ':attribute: egész számot adj meg.',
    'digits' => ':attribute: pontosan :digits számjegy.',
    'email' => 'Hibás e-mail-cím.',
    'url' => 'Hibás URL.',
    'min' => [
        'string' => ':attribute: legalább :min karakter.',
        'numeric' => ':attribute: legalább :min.',
    ],
    'max' => [
        'string' => ':attribute: legfeljebb :max karakter.',
    ],
    'attributes' => [
        'name' => 'név',
        'badge_url' => 'címer linkje',
        'zip_code' => 'irányítószám',
        'county_id' => 'vármegye',
        'county' => 'vármegye',
        'population' => 'lakosság',
        'needle' => 'keresett név',
        'email' => 'e-mail-cím',
        'password' => 'jelszó',
    ],
];
