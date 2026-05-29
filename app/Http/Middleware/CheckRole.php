<?php

namespace App\Http\Middleware;

use App\Exceptions\DomainException;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (!$user) {
            throw new DomainException('failed to process request', 'token not found', 401);
        }

        $userRole = $user->role;
        foreach ($roles as $role) {
            if (strcasecmp($userRole, $role) === 0) {
                return $next($request);
            }
        }

        throw new DomainException('failed to process request', 'role not allowed', 401);
    }
}