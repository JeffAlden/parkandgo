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

class GithubAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        if (! $this->isConfigured()) {
            return redirect()->route('login')->with('error', 'GitHub sign-in is not configured yet. Register with email instead.');
        }

        return Socialite::driver('github')->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        if (! $this->isConfigured() || $request->filled('error')) {
            return redirect()->route('login')->with('error', 'GitHub sign-in was cancelled or is unavailable. Try again or register with email.');
        }

        try {
            // Socialite checks the session state and requests GitHub's verified primary email.
            $githubUser = Socialite::driver('github')->user();
        } catch (InvalidStateException|GuzzleException $exception) {
            return redirect()->route('login')->with('error', 'GitHub sign-in could not be completed. Please try again.');
        }

        $githubId = (string) $githubUser->getId();
        if ($githubId === '' || ! ctype_digit($githubId)) {
            return redirect()->route('login')->with('error', 'GitHub did not return a valid account. Please try again.');
        }

        $user = User::where('github_id', $githubId)->first();

        if (! $user) {
            $email = $githubUser->getEmail();
            if (! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
                return redirect()->route('login')->with('error', 'GitHub did not provide a verified primary email. Add one on GitHub or register with email.');
            }

            if (User::where('email', $email)->exists()) {
                return redirect()->route('login')->with('error', 'An account already uses this email. Sign in with its password instead.');
            }

            $user = User::create([
                'username' => 'github_'.$githubId,
                'github_id' => $githubId,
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
        return filled(config('services.github.client_id')) && filled(config('services.github.client_secret'));
    }
}
