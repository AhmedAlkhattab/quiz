<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SavsoftAuth
{
    public function handle(Request $request, Closure $next)
    {
        $auth = $request->session()->get('auth');
        if (!$auth || !isset($auth['su'], $auth['id'])) {
            return redirect()->route('login.form');
        }
        return $next($request);
    }
}
