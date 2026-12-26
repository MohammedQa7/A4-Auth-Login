<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function signup(Request $request)
    {
        if (!$request->filled(['email', 'password'])) {
            return response()->json(['error' => 'Email and password are required'], 400);
        }

        $res = $this->supabase('signup', $request);

        return $res->successful()
            ? response()->json($res->json('user') ?? $res->json(), 201)
            : response()->json(['error' => $res->json('msg') ?? 'Sign up failed'], 400);
    }

    public function login(Request $request)
    {
        if (!$request->filled(['email', 'password'])) {
            return response()->json(['error' => 'Email and password are required'], 400);
        }

        $res = $this->supabase('token?grant_type=password', $request);

        return $res->successful()
            ? response()->json(['access_token' => $res->json('access_token'), 'refresh_token' => $res->json('refresh_token')])
            : response()->json(['error' => 'Invalid login credentials'], 401);
    }

    public function profile(Request $request)
    {
        $user = $request->attributes->get('user');

        return response()->json(['id' => $user['id'], 'email' => $user['email'], 'created_at' => $user['created_at']]);
    }

    public function dashboard(Request $request)
    {
        return response()->json(['message' => 'Welcome to your dashboard, ' . $request->attributes->get('user')['email']]);
    }

    public function logout(Request $request)
    {
        // Same call as supabase.auth.signOut()
        $res = Http::withHeaders(['apikey' => config('services.supabase.key')])
            ->withToken($request->attributes->get('token'))
            ->post(config('services.supabase.url') . '/auth/v1/logout');

        return $res->successful()
            ? response()->noContent()
            : response()->json(['error' => 'Logout failed'], 502);
    }

    private function supabase(string $path, Request $request)
    {
        return Http::withHeaders(['apikey' => config('services.supabase.key')])
            ->post(config('services.supabase.url') . "/auth/v1/{$path}", $request->only('email', 'password'));
    }
}