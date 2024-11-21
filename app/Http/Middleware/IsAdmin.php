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
        if (\Auth::check() && \Auth::user()->hasRole('admin') || \Auth::user()->hasRole('creator')
       || \Auth::user()->hasRole('editor')|| \Auth::user()->hasRole('superadmin')) {
            return $next($request);
        }
        abort(404);

    }
}
