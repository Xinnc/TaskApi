<?php

namespace App\Http\Middleware;

use App\Exceptions\ForbiddenForYouException;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->query('key');

        if($key !== env('API_KEY', 'E6kUTYrYwZq2tN4QEtyzsbEBk3ie')){
            throw new ForbiddenForYouException();
        }

        return $next($request);
    }
}
