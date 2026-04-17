<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class BlockAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::user()?->is_admin) {
            return redirect('/adminMenu');
        }
        return $next($request);
    }
}
