<?php

namespace App\Http\Controllers;

use App\Exceptions\PostApiException;
use App\Services\PostApi;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request, PostApi $api)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string',
        ]);

        $user = $api->request('POST', '/users/login', 'user', $credentials);
        $token = $user['token'] ?? null;

        if (! is_string($token) || $token === '' || ! is_string($user['email'] ?? null)) {
            throw new PostApiException(502);
        }

        $request->session()->regenerate(true);
        $request->session()->put(['api_token' => $token, 'api_email' => $user['email']]);

        return redirect()->intended(route('home'))->with('success', 'Sikeres bejelentkezés.');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Sikeres kijelentkezés.');
    }
}
