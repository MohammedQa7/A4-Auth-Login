<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function signup(Request $request)
    {
        if (! $request->filled(['email', 'password'])) {
            return response()->json(['error' => 'Email and password are required'], 400);
        }

        $res = $this->supabase('signup', $request);

        return $res->successful()
            ? response()->json($res->json('user') ?? $res->json(), 201)
            : response()->json(['error' => $res->json('msg') ?? 'Sign up failed'], 400);
    }

    public function login(Request $request)
    {
        if (! $request->filled(['email', 'password'])) {
            return response()->json(['error' => 'Email and password are required'], 400);
        }

        $res = $this->supabase('token?grant_type=password', $request);

        return $res->successful()
            ? response()->json(['access_token' => $res->json('access_token'), 'refresh_token' => $res->json('refresh_token')])
            : response()->json(['error' => 'Invalid login credentials'], 401);
    }

     public function profile(Request $request)
    {

        if (! preg_match('/^Bearer\s+(\S+)$/i', $request->header('Authorization', ''), $matches)) {
            return response()->json(['error' => 'Access token required'], 401);
        }

        // Same call as supabase.auth.getUser(token)
        $res = Http::withHeaders(['apikey' => config('services.supabase.key')])
            ->withToken($matches[1])
            ->get(config('services.supabase.url').'/auth/v1/user');

        return $res->successful()
            ? response()->json(['id' => $res->json('id'), 'email' => $res->json('email'), 'created_at' => $res->json('created_at')])
            : response()->json(['error' => 'Invalid or expired token'], 401);
    }

    private function supabase(string $path, Request $request)
    {
        return Http::withHeaders(['apikey' => config('services.supabase.key')])
            ->post(config('services.supabase.url')."/auth/v1/{$path}", $request->only('email', 'password'));
    }
}