<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Employer
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (null === $request->user()->employer || null === $request->user()) {
            return redirect()->route('employer.create')->with('error', 'You should register as an employer first.');
        }

        return $next($request);
    }
}

//class AdminPanelMiddleware
//{
//    /**
//     * Handle an incoming request.
//     *
//     * @param  Closure(Request): (Response)  $next
//     */
//    public function handle(Request $request, Closure $next): Response
//    {
//        if (!auth()->user()){
//            return redirect('home');
//        }
//
//        if(auth()->user()->role !== 'admin'){
//            abort(403);
//        }
//
//        return $next($request);
//    }
//}
