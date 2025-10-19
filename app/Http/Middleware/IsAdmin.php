<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // BƯỚC 2: Sửa lại câu lệnh if
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request); // Cho phép đi tiếp
        }

        // Nếu không, từ chối truy cập
        abort(403, 'Unauthorized Action.');
    }
}
