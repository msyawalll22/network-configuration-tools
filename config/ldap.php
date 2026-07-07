<?php

return [

  'connections' => [
    'default' => [
        'hosts'    => [env('LDAP_HOST', 'in.ev-dynamic.com')],
        'username' => env('LDAP_USERNAME', 'EV-DYNAMIC\\edbuser'),
        'password' => env('LDAP_PASSWORD', 'Evduser123#'),
        'port'     => env('LDAP_PORT', 389),
        'base_dn'  => env('LDAP_BASE_DN', 'DC=in,DC=ev-dynamic,DC=com'),
        'timeout'  => env('LDAP_TIMEOUT', 5),
        'use_ssl'  => env('LDAP_USE_SSL', false),
        'use_tls'  => env('LDAP_USE_TLS', false),
        'version'  => 3,
    ],
],


    'logging' => env('LDAP_LOGGING', true),

    'cache' => env('LDAP_CACHE', false),

];
