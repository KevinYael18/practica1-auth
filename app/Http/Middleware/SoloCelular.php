<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SoloCelular
{
    public function handle(Request $request, Closure $next): Response
    {
        $userAgent = $request->header('User-Agent', '');

        $esCelular = preg_match(
            '/Android|iPhone|iPad|iPod|BlackBerry|Windows Phone|Mobile/i',
            $userAgent
        );

        if ($esCelular) {
            return redirect('/movil');
        }

        return $next($request);
    }
}