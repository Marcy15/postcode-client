<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('api_token')) {
            if ($request->isMethod('GET')) {
                $request->session()->put('url.intended', $request->getRequestUri());
            }

            return redirect()->route('login')->with('error', 'Ehhez be kell jelentkezned.');
        }

        return $next($request);
    }
}
