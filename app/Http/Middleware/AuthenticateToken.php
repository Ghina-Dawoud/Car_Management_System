<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticateToken {
    public function handle(Request $request, Closure $next) {
        $authorizationHeader = $request->header('Authorization');

        if ($authorizationHeader ){//&& starts_with($authorizationHeader, 'Bearer ')) {
            // Retrieve the token value
            $token = substr($authorizationHeader, 7);

            // Retrieve the authenticated user
            $user = Auth::guard('api')->setToken($token)->user();

            if ($user) {
                // Attach the authenticated user to the request object
                $request->setUserResolver(function () use ($user) {
                    return $user;
                });
            }
        }

        return $next($request);
    }
}