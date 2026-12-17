<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isAdmin()) {
            return $next($request);
        }

        abort_if($request->expectsJson(), 403);

        return redirect('/')->with('error', __('You are not allowed to access the admin panel.'));
    }
}
