<?php

namespace App\Http\Controllers;

use App\Models\User;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class GoogleAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (! $this->isConfigured()) {
            return redirect()->route('login')->with('error', 'Google sign-in is not configured yet. Register with email instead.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        if (! $this->isConfigured() || $request->filled('error')) {
            return redirect()->route('login')->with('error', 'Google sign-in was cancelled or is unavailable. Try again or register with email.');
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException|GuzzleException $exception) {
            return redirect()->route('login')->with('error', 'Google sign-in could not be completed. Please try again.');
        }

        $googleId = (string) $googleUser->getId();
        if ($googleId === '' || strlen($googleId) > 255) {
            return redirect()->route('login')->with('error', 'Google did not return a valid account. Please try again.');
        }

        $user = User::where('google_id', $googleId)->first();

        if (! $user) {
            $email = $googleUser->getEmail();
            if (($googleUser->getRaw()['email_verified'] ?? false) !== true
                || ! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
                return redirect()->route('login')->with('error', 'Google did not provide a verified email. Verify it in Google or register with email.');
            }

            if (User::where('email', $email)->exists()) {
                return redirect()->route('login')->with('error', 'An account already uses this email. Sign in with its existing method instead.');
            }

            $user = User::create([
                'username' => 'google_'.substr(hash('sha256', $googleId), 0, 32),
                'google_id' => $googleId,
                'email' => $email,
                'password' => Str::random(64),
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    private function isConfigured(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));
    }
}
