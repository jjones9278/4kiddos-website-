<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Session;

class RedirectAfterLogin
{
    // public function handle(Request $request, Closure $next)
    // {
    //     // If there's a redirect parameter, store it in the session
    //     if ($request->has('redirect')) {
    //         Session::put('url.intended', $request->query('redirect'));
    //     }
        
    //     return $next($request);
    // }
}