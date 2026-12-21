<?php

return [

    'driver' => 'bcrypt',

    // Passwoerter werden mit dem Gameserver geteilt. Dessen Hashes beginnen mit $2a$/$2b$, was die strenge Pruefung
    // von Laravel ("verify") ablehnen wuerde. Und beim Login darf das UCP den Hash nicht von sich aus neu schreiben.
    'bcrypt' => [
        'rounds' => env('BCRYPT_ROUNDS', 10),
        'verify' => false,
        'limit' => null,
    ],

    'rehash_on_login' => false,

];
