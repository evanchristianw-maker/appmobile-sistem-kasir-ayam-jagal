<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        if (!$user) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        if (!in_array($user->role, $roles, true)) {
            // Sesuaikan nilai peran dan alamat dengan proyek Anda
            $tujuan = $user->role === 'admin' ? '/dashboard' : '/cashier/transaksi';

            // Akses GET ke halaman peran lain (Back, refresh, atau alamat
            // yang diketik) diarahkan ke beranda peran sendiri.
            // Pengecekan alamat mencegah loop pengalihan.
            if ($request->isMethod('get')
                && !$request->is(ltrim($tujuan, '/'))) {
                return redirect($tujuan);
            }

            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}