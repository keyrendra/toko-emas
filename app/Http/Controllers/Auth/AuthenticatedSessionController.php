<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
/**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // 1. Ambil data user yang baru saja login
        $user = Auth::user();

        // 2. Cek Role dan arahkan (Redirect)
        if ($user->role === 'admin') {
            return redirect()->intended(route('dashboard', absolute: false));
        } 

        if ($user->role === 'user') {
            return redirect()->intended(route('shop.index', absolute: false));
        } 
        
        if ($user->role === 'ekspedisi') {
            // Pastikan kamu sudah buat route dengan nama 'kurir.dashboard'
            return redirect()->intended(route('ekspedisi.orders', absolute: false));
        }

        // Default untuk user biasa
        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
