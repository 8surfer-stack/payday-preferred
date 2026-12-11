<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class SimulationToken
{
    public function handle(Request $request, Closure $next)
    {
        $token = config('payday.simulation_token');
        if (!is_string($token) || $token === '' ||
            !hash_equals('Bearer '.$token, $request->header('Authorization', ''))) {
            return response()->json(['error' => 'unauthorized'], 401, ['WWW-Authenticate' => 'Bearer']);
        }

        return $next($request);
    }
}
