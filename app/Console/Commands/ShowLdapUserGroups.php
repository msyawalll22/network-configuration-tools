<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use LdapRecord\Models\ActiveDirectory\User as LdapUser;

class ShowLdapUserGroups extends Command
{
    protected $signature = 'ldap:show-groups {username}';
    protected $description = 'Show LDAP groups for a given user (by samaccountname)';

    public function handle()
    {
        $username = $this->argument('username');

        $user = LdapUser::where('samaccountname', '=', $username)->first();

        if (!$user) {
            $this->error("❌ User '$username' not found in LDAP.");
            return 1;
        }

        $groups = $user->getAttribute('memberOf') ?? [];

        $this->info("👤 Groups for '$username':");

        if (empty($groups)) {
            $this->warn(" - No group memberships found.");
        } else {
            foreach ($groups as $dn) {
                $this->line(" - $dn");
            }
        }

        return 0;
    }
}
