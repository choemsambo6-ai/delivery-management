<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use DB;
class WhitelistIPs
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Fetch all whitelisted IPs from the database
        $whitelistedIPs = DB::table('whitelistedips')->pluck('ip_address')->toArray(); // Make sure to replace 'ip_address' with the actual column name for IPs
    
         // Check if the request IP is in the list of whitelisted IPs
        if (in_array($request->ip(), $whitelistedIPs)) {
            // Log the access attempt
            DB::table('whitelistedips_log')->insert([
                'ip_address' => $request->ip(),
                'accessed_at' => now(),
                'route' => $request->path(), // Log the route being accessed
                'additional_info' => json_encode([
                    'user_agent' => $request->header('User-Agent'),
                    'request_method' => $request->method(),
                ]),
            ]);

            return $next($request);
        }else{
             DB::table('whitelistedips_log')->insert([
                'ip_address' => $request->ip(),
                'accessed_at' => now(),
                'route' => $request->path(), // Log the route being accessed
                'additional_info' => json_encode([
                    'user_agent' => $request->header('User-Agent'),
                    'request_method' => $request->method(),
                ]),
            ]);
           return $next($request); 
        }

        //abort(403, 'Unauthorized action.');
    }
}
