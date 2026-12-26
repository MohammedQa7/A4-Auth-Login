<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class SupabaseAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!preg_match('/^Bearer\s+(\S+)$/i', $request->header('Authorization', ''), $matches)) {
            return response()->json(['error' => 'Access token required'], 401);
        }

        // Same call as supabase.auth.getUser(token)
        $res = Http::withHeaders(['apikey' => config('services.supabase.key')])
            ->withToken($matches[1])
            ->get(config('services.supabase.url') . '/auth/v1/user');

        if (!$res->successful()) {
            return response()->json(['error' => 'Invalid or expired token'], 401);
        }

        $request->attributes->add(['user' => $res->json(), 'token' => $matches[1]]);

        return $next($request);
    }
}