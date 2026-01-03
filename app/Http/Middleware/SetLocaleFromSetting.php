<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleFromSetting
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Default ke Bahasa Indonesia (sesuai request)
        $locale = config('app.locale', 'id');

        // 2. Cek User Profile jika login
        if (Auth::check()) {
            /** @var \App\Models\Tenants\User $user */
            $user = Auth::user();
            if ($user->profile && $user->profile->locale) {
                $locale = $user->profile->locale;
            }
        }

        // 3. Set Locale Aplikasi
        App::setLocale($locale);

        return $next($request);
    }
}