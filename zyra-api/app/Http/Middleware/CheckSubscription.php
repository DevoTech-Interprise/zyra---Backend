<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Carbon;

class CheckSubscription
{
    public function handle($request, Closure $next)
    {
        $user = auth()->user();
        $company = $user->company;

        // if active assingn, allow access
        if ($user->subscription_status === 'active') {
            return $next($request);
        }

        // if trialing and trial end date is in the future, allow access
        if (
            $company->subscription_status === 'trial' &&
            $company->trial_ends_at &&
            Carbon::now()->lessThanOrEqualTo($company->trial_ends_at)
        ) {
            return $next($request);
        }

        // otherwise, deny access
        return response()->json([
            'error' => 'Assinatura expirada',
            'message' => 'Por favor, renove sua assinatura para continuar usando o serviço.'
        ], 403);
    }
}

?>
