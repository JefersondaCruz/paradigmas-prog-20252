<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$permissions): Response
    {
        $user = $request->user();
        foreach ($permissions as $permission) {
            if (!$user->permissions()->get()->contains('name', $permission)) {
                return response()->json(['message' => 'Acesso negado'], 403);
            }
        }
        return $next($request);
    }
}
