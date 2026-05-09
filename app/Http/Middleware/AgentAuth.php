<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AgentAuth
{
    /**
     * HANDLE
     */
    public function handle($request, Closure $next)
    {
        if (!session()->has('agent_id')) {
            return redirect('/login')->with('error', 'Please login first');
        }

        return $next($request);
    }
}
