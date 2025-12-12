<?php

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialLoginController extends Controller
{
    public function redirect($provider){
        return Socialite::driver($provider)->redirect();
    }

    public function callback($provider){
        $socialUser = Socialite::driver($provider)->user();

    $user = User::updateOrCreate([
        'email' => $socialUser->email
    ], [
        'name' => $socialUser->name,
        'nickname' => $socialUser->nickname,
        'provider_id' => $socialUser->id,
        'profile' =>$socialUser->avatar,
        'provider_token' => $socialUser->token,
        'refresh_token' => $socialUser->refreshToken,
        'provider' => $provider,
        'role' => 'user'

    ]);

    Auth::login($user);

    return to_route('userHome');
    }
}
