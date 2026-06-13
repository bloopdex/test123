<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => __('app.val_username_required'),
            'password.required' => __('app.val_password_required'),
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))
                ->with('success', __('app.login_success', ['name' => Auth::user()->name]));
        }

        throw ValidationException::withMessages([
            'username' => __('app.login_failed'),
        ]);
    }

    public function logout(Request $request)
    {
        // Sauvegarder la locale avant de détruire la session
        $locale = session('locale', 'fr');

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Restaurer la locale dans la nouvelle session
        session(['locale' => $locale]);
        app()->setLocale($locale);

        return redirect()->route('login')->with('success', __('app.logout_success'));
    }
}
