<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (\Auth::check() && \Auth::user()->hasrole('admin') || \Auth::user()->hasrole('creator')
       || \Auth::user()->hasrole('editor')|| \Auth::user()->hasrole('superadmin')) {
            return $next($request);
        }
        abort(404);

    }
}
