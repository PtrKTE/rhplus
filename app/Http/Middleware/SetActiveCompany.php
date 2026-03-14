<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetActiveCompany
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($user = $request->user()) {
            $companyId = $user->company_id;
            if ($companyId) {
                session(['company_id' => $companyId]);
                setPermissionsTeamId($companyId);
            }
        }
        return $next($request);
    }
}
