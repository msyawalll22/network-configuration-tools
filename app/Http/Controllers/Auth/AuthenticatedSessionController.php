<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\User;
use LdapRecord\Container;
use LdapRecord\Connection;
use LdapRecord\Models\ActiveDirectory\User as LdapUser;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $username = $request->input('username');
        $password = $request->input('password');

        // Setup LDAP connection
        $connection = new Connection([
            'hosts' => [env('LDAP_HOST')],
            'port' => env('LDAP_PORT', 389),
            'base_dn' => env('LDAP_BASE_DN'),
            'username' => env('LDAP_USERNAME'),
            'password' => env('LDAP_PASSWORD'),
            'use_ssl' => env('LDAP_USE_SSL', false),
            'use_tls' => env('LDAP_USE_TLS', false),
        ]);

        Container::addConnection($connection);

        try {
            // Attempt to locate the user in LDAP
            $user = LdapUser::findByOrFail('samaccountname', $username);

            // Verify user exists in allowed group if specified
            if (env('LDAP_GROUP_DN')) {
                if (!$user->groups()->exists(env('LDAP_GROUP_DN'))) {
                    throw ValidationException::withMessages([
                        'username' => 'Access denied: Not a member of the authorized group.',
                    ]);
                }
            }

            // Attempt LDAP authentication (this is the ONLY authentication check)
            if (!$connection->auth()->attempt($user->getDn(), $password)) {
                throw ValidationException::withMessages([
                    'username' => 'Invalid credentials.',
                ]);
            }

            // Only after successful LDAP auth, find or create local user
            $localUser = User::firstOrCreate(
                ['username' => $username],
                [
                    'name' => $user->getFirstAttribute('cn') ?? $username,
                    'email' => $user->getFirstAttribute('mail') ?? $username.'@ev-dynamic.com',
                    'password' => '', // No password stored locally
                ]
            );

            // Log in the user
            Auth::login($localUser);
            $request->session()->regenerate();

            return redirect()->route('projects.index');

        } catch (\LdapRecord\Auth\BindException $e) {
            $error = $e->getDetailedError();
            throw ValidationException::withMessages([
                'username' => $error->getErrorMessage(),
            ]);
        } catch (\LdapRecord\Query\ObjectNotFoundException $e) {
            throw ValidationException::withMessages([
                'username' => 'User not found in LDAP directory.',
            ]);
        } catch (\Exception $e) {
            throw ValidationException::withMessages([
                'username' => 'Authentication failed: '.$e->getMessage(),
            ]);
        }
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}