<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->user()) {
            return redirect()->route($request->user()->role->dashboardRoute());
        }

        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $username = trim((string) $request->validated('username'));
        $password = (string) $request->validated('password');
        $throttleKey = Str::lower($username).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $detik = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'username' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$detik} detik.",
                ]);
        }

        $user = User::query()->where('username', $username)->first();

        // Pesan gagal tunggal agar tidak membocorkan keberadaan akun atau status aktif
        if (! $user || ! $user->is_active || ! Hash::check($password, $user->password)) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password salah.']);
        }

        RateLimiter::clear($throttleKey);
        Auth::login($user, false);
        $request->session()->regenerate();

        $user->forceFill(['last_login_at' => now()])->save();

        return redirect()->to($this->tentukanTujuanSetelahLogin($request, $user));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('public.beranda')
            ->with('success', 'Anda telah keluar dari sistem.');
    }

    private function tentukanTujuanSetelahLogin(Request $request, User $user): string
    {
        $defaultUrl = route($user->role->dashboardRoute(), absolute: false);
        $intended = $request->session()->pull('url.intended');

        if (! is_string($intended) || $intended === '') {
            return $defaultUrl;
        }

        // Hanya izinkan path relatif milik area role pengguna (cegah open redirect)
        $path = parse_url($intended, PHP_URL_PATH);
        $prefix = '/'.$user->role->value;

        if (is_string($path) && ($path === $prefix || str_starts_with($path, $prefix.'/'))) {
            return $intended;
        }

        return $defaultUrl;
    }
}
