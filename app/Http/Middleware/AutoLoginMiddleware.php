<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AutoLoginMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if ($user && $user->role === 'teacher' && $user->status !== 'Aktif') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda telah dinonaktifkan. Silakan hubungi Administrator.',
            ]);
        }

        if ($request->is('dashboard/admin*')) {
            $user = Auth::user();
            if (!$user || $user->role !== 'admin') {
                $defaultUser = \App\Models\User::where('email', 'admin@gmail.com')->first();
                if ($defaultUser) {
                    Auth::login($defaultUser);
                }
            }
        } elseif ($request->is('dashboard/orang-tua*')) {
            $user = Auth::user();
            $targetEmail = null;

            if ($request->has('email')) {
                $requestedEmail = strtolower($request->query('email'));
                $allowedEmails = ['budi@gmail.com', 'andi@gmail.com', 'rudi@gmail.com', 'hasan@gmail.com'];
                if (in_array($requestedEmail, $allowedEmails)) {
                    $targetEmail = $requestedEmail;
                }
            } elseif ($request->has('parent')) {
                $requestedParent = strtolower($request->query('parent'));
                if ($requestedParent === 'andi') {
                    $targetEmail = 'andi@gmail.com';
                } elseif ($requestedParent === 'rudi') {
                    $targetEmail = 'rudi@gmail.com';
                } elseif ($requestedParent === 'hasan') {
                    $targetEmail = 'hasan@gmail.com';
                } elseif ($requestedParent === 'budi') {
                    $targetEmail = 'budi@gmail.com';
                }
            }

            if ($targetEmail) {
                if (!$user || $user->email !== $targetEmail) {
                    $defaultUser = \App\Models\User::where('email', $targetEmail)->first();
                    if ($defaultUser) {
                        Auth::login($defaultUser);
                    }
                }
            } else {
                if (!$user || $user->role !== 'parent') {
                    $defaultUser = \App\Models\User::where('email', 'budi@gmail.com')->first();
                    if ($defaultUser) {
                        Auth::login($defaultUser);
                    }
                }
            }
        } elseif ($request->is('dashboard/guru*')) {
            $user = Auth::user();
            $targetEmail = null;

            if ($request->has('kelas')) {
                $requestedKelas = strtolower($request->query('kelas'));
                if ($requestedKelas === 'tk') {
                    $targetEmail = 'guru2@gmail.com';
                } elseif (in_array($requestedKelas, ['pra-sd', 'prasd', 'pra sd'])) {
                    $targetEmail = 'guru3@gmail.com';
                } elseif (in_array($requestedKelas, ['pra-tk', 'pratk', 'pra tk'])) {
                    $targetEmail = 'guru@gmail.com';
                }
            } elseif ($request->has('email')) {
                $requestedEmail = strtolower($request->query('email'));
                if (in_array($requestedEmail, ['guru2@gmail.com', 'guru3@gmail.com', 'guru@gmail.com'])) {
                    $targetEmail = $requestedEmail;
                }
            }

            if ($targetEmail) {
                if (!$user || $user->email !== $targetEmail) {
                    $defaultUser = \App\Models\User::where('email', $targetEmail)->first();
                    if ($defaultUser) {
                        Auth::login($defaultUser);
                    }
                }
            } else {
                if (!$user || $user->role !== 'teacher') {
                    $defaultUser = \App\Models\User::where('email', 'guru@gmail.com')->first();
                    if ($defaultUser) {
                        Auth::login($defaultUser);
                    }
                }
            }
        }

        return $next($request);
    }
}
