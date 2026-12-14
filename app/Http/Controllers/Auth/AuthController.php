<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required']]);
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended($request->user()->is_admin ? route('admin.dashboard') : route('home'));
        }

        return back()->withErrors(['email' => 'Identifiants incorrects.'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users'],
            'phone' => ['required', 'string', 'max:40', new \App\Rules\PhoneNumber],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
            'account_type' => ['nullable', 'in:particulier,grossiste'],
            'company' => ['nullable', 'required_if:account_type,grossiste', 'string', 'max:150'],
        ]);
        $data['account_type'] ??= 'particulier';
        $data['wholesale_status'] = $data['account_type'] === 'grossiste' ? 'en_attente' : null;
        $cart = session('cart');
        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();
        if ($cart) {
            session(['cart' => $cart]);
        }

        $message = $user->isPendingWholesaler()
            ? 'Bienvenue '.$user->name.' ! Votre compte grossiste est créé : nous le validons rapidement, puis vous verrez nos prix de gros.'
            : 'Bienvenue '.$user->name.' ! Votre compte est créé.';

        return redirect()->intended(route('home'))->with('success', $message);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function showForgot()
    {
        return view('auth.forgot');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);
        Password::sendResetLink($request->only('email'));

        // Même message que l'adresse existe ou non (pas de fuite d'information).
        return back()->with('success', 'Si un compte existe pour cette adresse, un lien de réinitialisation vient d\'être envoyé.');
    }

    public function showReset(Request $request, string $token)
    {
        return view('auth.reset', ['token' => $token, 'email' => $request->email]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function (User $user, string $password) {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($user));
        });

        return $status === Password::PasswordReset
            ? redirect()->route('login')->with('success', 'Mot de passe modifié, vous pouvez vous connecter.')
            : back()->withErrors(['email' => __($status)]);
    }
}
