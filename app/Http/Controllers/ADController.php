<?php

namespace App\Http\Controllers;

use LdapRecord\Models\ActiveDirectory\User as ADUser;
use LdapRecord\Connection;
use Illuminate\Support\Facades\Log;

class ADController extends Controller
{
    protected $connection;

    public function __construct(Connection $connection)
    {
        $this->connection = $connection;
    }

    public function getUsers()
    {
        try {
            // Ensure connection is established
            if (!$this->connection->isConnected()) {
                $this->connection->connect();
            }

            // Set the connection explicitly for the query
            ADUser::setConnection($this->connection);

            // Optimized query with selective attributes
            $users = ADUser::on($this->connection)
                ->select([
                    'objectGuid',
                    'sAMAccountName',
                    'displayName',
                    'mail',
                    'userAccountControl'
                ])
                ->where('objectClass', 'user')
                ->where('userAccountControl', '!=', '514') // 514 = disabled account
                ->where('userAccountControl', '!=', '66050') // 66050 = disabled + password not required
                ->orderBy('displayName')
                ->get()
                ->map(function ($user) {
                    return [
                        'id' => $user->getConvertedGuid(),
                        'username' => $user->getFirstAttribute('sAMAccountName'),
                        'displayName' => $user->getFirstAttribute('displayName') ?? $user->getFirstAttribute('sAMAccountName'),
                        'email' => $user->getFirstAttribute('mail') ?? '',
                    ];
                });

            Log::info('AD Users Fetched', ['count' => $users->count()]);
            
            return response()->json([
                'success' => true,
                'data' => $users->values()->all()
            ]);

        } catch (\LdapRecord\Auth\BindException $e) {
            Log::error('AD Authentication Failed', [
                'error' => $e->getMessage(),
                'code' => $e->getCode()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Directory authentication failed',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 401);

        } catch (\LdapRecord\Query\ObjectNotFoundException $e) {
            Log::error('AD Query Failed', [
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Directory query failed',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 404);

        } catch (\Exception $e) {
            Log::error('AD Operation Failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Directory service unavailable',
                'error' => config('app.debug') ? $e->getMessage() : null
            ], 500);
        }
    }
}