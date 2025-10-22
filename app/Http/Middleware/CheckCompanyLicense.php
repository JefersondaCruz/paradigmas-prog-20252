<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckCompanyLicense
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user->company) {
            return response()->json(['message' => 'Usuário nao tem uma companie'], 403);
        }

        if (!$user->company->licensed) {
            return response()->json(['message' => 'Licensa da companie nao está ativada'], 403);
        }

        return $next($request);
    }
}
