<?php
 
namespace App\Http\Middleware;
 
use Closure;
use Illuminate\Http\Request;
 
class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect('/login')->with('error', 'Нэвтэрнэ үү.');
        }
 
        if (!auth()->user()->is_admin) {
            return redirect('/')->with('error', 'Танд admin эрх байхгүй байна.');
        }
 
        return $next($request);
    }
}