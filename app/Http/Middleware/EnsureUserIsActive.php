<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    /**
     * Pastikan setiap sesi terautentikasi (termasuk Livewire update & /settings)
     * langsung diputus jika akun sudah dinonaktifkan oleh admin/moderator.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->status === null) {
            $user->refresh();
        }

        if ($user && $user->status !== 'active') {
            Auth::logout();

            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akun Anda sedang nonaktif. Silakan hubungi admin untuk informasi lebih lanjut.',
                ], 403);
            }

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Akun Anda sedang nonaktif dan sesi telah dihentikan. Silakan hubungi admin melalui menu Bantuan (Help).',
                ]);
        }

        return $next($request);
    }
}
