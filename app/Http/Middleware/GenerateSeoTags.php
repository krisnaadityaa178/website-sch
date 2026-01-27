<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class GenerateSeoTags
{
    public function handle(Request $request, Closure $next)
    {
        $seoData = [
            'title' => config('app.name'),
            'description' => 'Yayasan Perguruan Gadjah Mada - Lembaga Pendidikan Berkualitas',
            'keywords' => 'sekolah, pendidikan, yayasan, gadjah mada, medan',
            'image' => asset('images/logo-sekolah.png'),
            'url' => $request->url(),
        ];

        View::share('seoData', $seoData);

        return $next($request);
    }
}