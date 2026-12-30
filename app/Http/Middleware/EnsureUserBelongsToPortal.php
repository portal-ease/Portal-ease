<?php

namespace App\Http\Middleware;

use App\Models\Portal;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserBelongsToPortal
{
    public function handle(Request $request, Closure $next): Response
    {
        $portal = $request->route('portal');
        $user = $request->user();

        abort_unless(
            $portal instanceof Portal &&
            $user?->portal_id === $portal->id,
            403
        );

        return $next($request);
    }
}
