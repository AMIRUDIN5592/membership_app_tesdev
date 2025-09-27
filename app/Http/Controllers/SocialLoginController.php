<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\MembershipType;
use App\Models\UserMembership;
use Illuminate\Support\Facades\Auth;

class SocialLoginController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->user();

            $findUser = User::where('provider_id', $user->id)->orWhere('email', $user->email)->first();

            if ($findUser) {
                Auth::login($findUser);
                return redirect()->intended('dashboard');
            } else {
                $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'provider' => 'google',
                    'provider_id' => $user->id,
                    'provider_token' => $user->token,
                    'avatar' => $user->avatar,
                    'password' => bcrypt('123456dummy')
                ]);

                Auth::login($newUser);
                return redirect()->route('membership.select');
            }
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Something went wrong with Google login');
        }
    }

    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback()
    {
        try {
            $user = Socialite::driver('facebook')->user();

            $findUser = User::where('provider_id', $user->id)->orWhere('email', $user->email)->first();

            if ($findUser) {
                Auth::login($findUser);
                return redirect()->intended('dashboard');
            } else {
                $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'provider' => 'facebook',
                    'provider_id' => $user->id,
                    'provider_token' => $user->token,
                    'avatar' => $user->avatar,
                    'password' => bcrypt('123456dummy')
                ]);

                Auth::login($newUser);
                return redirect()->route('membership.select');
            }
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Something went wrong with Facebook login');
        }
    }
}
