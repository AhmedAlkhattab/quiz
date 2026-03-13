<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        $me = $request->session()->get('savsoft_user');
        if (!$me) abort(403);

        $su = (int)($me->su ?? -1);

        $map = [
            'admin' => 0,
            'trainer' => 1,
            'trainee' => 2,
        ];

        if (!array_key_exists($role, $map)) abort(403);

        if ($su !== $map[$role]) abort(403);

        return $next($request);
    }
}
