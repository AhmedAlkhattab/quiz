<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckPermission
{
    public function handle(Request $request, Closure $next, string $module, string $action)
    {
        $auth = $request->session()->get('auth');
        if (!$auth || !isset($auth['su'])) abort(403);

        $su = (int)$auth['su']; // 0/1/2
        $acc = DB::table('account_type')->where('account_id', $su)->first();
        if (!$acc) abort(403);

        $permStr = (string)($acc->{$module} ?? '');
        if ($permStr === '') abort(403);

        $actionNorm = strtolower(trim($action));
        $perms = array_map(fn($p) => strtolower(trim($p)), explode(',', $permStr));

        if (!in_array($actionNorm, $perms, true)) abort(403);

        return $next($request);
    }
}
