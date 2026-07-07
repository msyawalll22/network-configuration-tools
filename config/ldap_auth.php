<?php

return [

    'provider' => LdapRecord\Laravel\Auth\DatabaseUserProvider::class,

    'rules' => [
        // Leave empty for now unless you want to add custom restrictions.
        // Example: Only allow users from specific group (optional in future)
    ],

    'identifiers' => [

        'ldap' => [
            // Used to locate the LDAP user to bind as.
            'locate_users_by' => 'samaccountname',
            // Used to bind (authenticate) as the located user.
            'bind_users_by' => 'samaccountname',
        ],

        'database' => [
            // The local DB column to match the LDAP GUID
            'guid_column' => 'id',
            // The local DB column to match the LDAP username (samaccountname)
            'username_column' => 'email',
        ],
    ],

    'sync_attributes' => [
        // These are LDAP attributes synced to your User model
        'name' => 'cn',
        'email' => 'mail',
    ],

    // Disable syncing LDAP passwords to local DB
    'sync_passwords' => false,

    'logging' => env('LDAP_LOGGING', true),
];