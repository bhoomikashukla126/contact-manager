<?php

namespace App\Http\Middleware;

use App\Services\CentralAuthService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCentralAuthenticated
{
    public function __construct(
        protected CentralAuthService $centralAuth,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->has('central_user')) {
            return $next($request);
        }

        return redirect()->away($this->centralAuth->authorizationUrl());
    }
}
