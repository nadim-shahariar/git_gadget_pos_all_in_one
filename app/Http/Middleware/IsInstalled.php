<?php

namespace App\Http\Middleware;

use Closure;

class IsInstalled
{
    /**
     * Send the visitor to the installer until a .env file exists.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (! file_exists(base_path('.env'))) {
            return redirect(url('/').'/install');
        }

        return $next($request);
    }
}
