<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restreint une route a certains roles :
 *   ->middleware('role:admin,daa')
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->guest('/connexion');
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Votre rôle (« ' . $user->libelleRole() . ' ») ne permet pas cette action.');
        }

        return $next($request);
    }
}
