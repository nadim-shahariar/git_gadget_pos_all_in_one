<?php

namespace Modules\Connector\Http\Middleware;

use Closure;
use Modules\Connector\Entities\ConnectorToken;

class ConnectorAuth
{
    public function handle($request, Closure $next)
    {
        $token = $request->bearerToken() ?: $request->input('token');

        $record = $token ? ConnectorToken::where('token', $token)->first() : null;

        if (! $record) {
            return response()->json(['error' => 'Unauthenticated. Pass a valid token.'], 401);
        }

        $record->last_used_at = now();
        $record->save();

        $request->attributes->set('connector_business_id', $record->business_id);

        return $next($request);
    }
}
