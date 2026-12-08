<?php

return [
    // Demo accounts. Rahul and Aman deliberately share the SAME password.
    'users' => [
        ['name' => 'Rahul', 'email' => 'rahul@lab.test', 'password' => '123456'],
        ['name' => 'Aman',  'email' => 'aman@lab.test',  'password' => '123456'],
        ['name' => 'Priya', 'email' => 'priya@lab.test', 'password' => 'qwerty123'],
        ['name' => 'Neha',  'email' => 'neha@lab.test',  'password' => 'Gr33n-Mango#Sky2026'],
    ],

    // The hacker's "list of common passwords". Real lists have millions of entries.
    'common' => [
        '123456', 'password', '12345678', 'qwerty', '123456789', '12345', '1234', '111111',
        'qwerty123', '1234567', 'dragon', '123123', 'baseball', 'abc123', 'football', 'monkey',
        'letmein', '696969', 'shadow', 'master', '666666', 'qwertyuiop', '123321', 'mustang',
        '1234567890', 'michael', '654321', 'superman', '1qaz2wsx', '7777777',
    ],

    // Cost factor for bcrypt in this lab (kept at 10 so the class demo is quick).
    // Real apps should use Laravel's default (12) or higher.
    'bcrypt_rounds' => 10,
];
