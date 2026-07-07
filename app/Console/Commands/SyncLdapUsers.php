<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use LdapRecord\Models\ActiveDirectory\User as LdapUser;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class SyncLdapUsers extends Command
{
    protected $signature = 'ldap:sync-users';
    protected $description = 'Synchronize LDAP users into the local users table';

    public function handle()
    {
        $groupDn = 'CN=Network Configurator,OU=Functional Groups,DC=in,DC=ev-dynamic,DC=com';

        $ldapUsers = LdapUser::rawFilter("(&(objectCategory=person)(objectClass=user)(memberof:1.2.840.113556.1.4.1941:=$groupDn))")->get();

        $this->info("LDAP users fetched: " . $ldapUsers->count());

        foreach ($ldapUsers as $ldapUser) {
            $email = $ldapUser->getFirstAttribute('mail');
            $username = $ldapUser->getFirstAttribute('samaccountname');

            if (!$email || !$username) {
                $this->warn("Skipping user missing email or username.");
                continue;
            }

            // Map LDAP attributes
            $firstName     = $ldapUser->getFirstAttribute('givenName');
            $lastName      = $ldapUser->getFirstAttribute('sn');
            $displayName   = $ldapUser->getFirstAttribute('displayName');
            $jobTitle      = $ldapUser->getFirstAttribute('title');
            $department    = $ldapUser->getFirstAttribute('department');

            // Lookup or create user
            $user = User::where('email', $email)->first();

            if ($user) {
                $user->update([
                    'username'          => $username,
                    'first_name'        => $firstName,
                    'last_name'         => $lastName,
                    'display_name'      => $displayName,
                    'job_title'         => $jobTitle,
                    'department_id'     => null, // Map department to ID if needed
                    'synced_from_ldap'  => true,
                    'last_synced_at'    => Carbon::now(),
                ]);
                $this->info("🔁 Updated: {$user->email}");
            } else {
                User::create([
                    'email'             => $email,
                    'username'          => $username,
                    'first_name'        => $firstName,
                    'last_name'         => $lastName,
                    'display_name'      => $displayName,
                    'job_title'         => $jobTitle,
                    'department_id'     => null,
                    'synced_from_ldap'  => true,
                    'last_synced_at'    => Carbon::now(),
                    'password'          => Hash::make('default-password'), // Force reset recommended
                ]);
                $this->info("🆕 Created: {$email}");
            }
        }

        $this->info('✅ LDAP Sync Complete.');
    }
}
