<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandlePostLoginRedirect
{
    public function handle(Request $request, Closure $next): Response
    {
        if (str_starts_with($request->getPathInfo(), '/admin')) {
            return $next($request);
        }
        
        $response = $next($request);
        
        if (session()->has('login_redirect_url')) {
            $redirectUrl = session()->pull('login_redirect_url');
            
            if (!$request->ajax() && !$request->wantsJson()) {
                return redirect($redirectUrl);
            }
        }
        
        return $response;
    }
}