<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PageView;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        
        if ($request->isMethod('GET') 
            && !$request->ajax()
            && !$request->is('admin/*')
            && !$request->is('test*')
        ){
            $userId = Auth::check() ? Auth::id() : (function_exists('UserLogin') && UserLogin() ? UserLogin()->id : null);

            $view = PageView::create([
                'user_id' => $userId,
                'session_id' => session()->getId(),
                'url_path' => '/' . ltrim($request->path(), '/'),
            ]);
            session()->put('current_page_view_id', $view->id);
        }

        return $next($request);
    }
}
