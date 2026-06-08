<?php

namespace App\Http\Middleware;

use App\Support\WorkspaceSession;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureWorkspaceCanEdit
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(
            WorkspaceSession::canEdit($request),
            403,
            'You have view-only access to this workspace.',
        );

        return $next($request);
    }
}
