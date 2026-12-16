<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\users;

class RequireLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        $isLoginPage = $request->path() === '/';
        $isLoginRequest = $isLoginPage && $request->isMethod('POST');
        $isLogoutRequest = $request->path() === 'logout' && $request->isMethod('POST');

        if ($isLoginPage || $isLoginRequest || $isLogoutRequest) {
            return $next($request);
        }

        if (!session('logged_in')) {
            return redirect('/');
        }

        if (session()->has('user_id')) {
            $user = users::find(session('user_id'));
            if (!$user) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect('/');
            }

            $request->session()->put([
                'user_role' => (int) $user->role,
                'college_id' => $user->college_id ?? 0,
            ]);
        }

        return $next($request);
    }
}