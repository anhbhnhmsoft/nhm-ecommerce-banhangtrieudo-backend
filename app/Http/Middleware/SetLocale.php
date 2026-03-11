<?php

namespace App\Http\Middleware;

use App\Constants\Language;
use App\Helper\Utils;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = Language::VIETNAMESE->value;
        $user = auth('sanctum')->user();
        if ($user) {
            $locale = $user->language ?? $locale;
        }else {
            $locate = $request->query('locate');
            if (Utils::checkLanguage($locate)) {
                $locale = $locate;
            }
        }
        app()->setLocale($locale);
        return $next($request);
    }
}
