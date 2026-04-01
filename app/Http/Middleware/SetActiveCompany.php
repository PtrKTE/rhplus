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
            if (! session('company_switched')) {
                $companyId = $user->company_id;
                if ($companyId) {
                    session(['company_id' => $companyId]);
                }
            }
            if ($companyId = session('company_id')) {
                setPermissionsTeamId($companyId);
            }
        }
        return $next($request);
    }
}
