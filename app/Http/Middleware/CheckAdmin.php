<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika session 'admin_logged_in' tidak ada, lempar ke login admin
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Silahkan login admin terlebih dahulu.');
        }

        return $next($request);
    }
}