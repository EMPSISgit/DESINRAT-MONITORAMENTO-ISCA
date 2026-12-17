<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Auth;

class UpdateDatabaseConfig
{
    public function handle($request, Closure $next)
    {
        if ($request->session()->has('mysqldatabase')) {
            Config::set('database.connections.mysql.host',     $request->session()->get('mysqlhost'));
            Config::set('database.connections.mysql.database', $request->session()->get('mysqldatabase'));
            Config::set('database.connections.mysql.port',     $request->session()->get('mysqlport'));
            DB::purge('mysql');
            DB::reconnect('mysql');
        }

        if (Auth::check()) {
            Auth::user()->refresh();
        }
        return $next($request);
    }
}
