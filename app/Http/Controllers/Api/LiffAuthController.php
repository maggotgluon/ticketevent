<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class LiffAuthController extends Controller
{
    public function __invoke(Request $request)
    {
        $profile = $request->input('profile');
        
        $user = User::where('provider_id', $profile['userId'])
                    ->where('provider_name', 'line')
                    ->first();

        if (!$user) {
            $user = User::create([
                'name' => $profile['displayName'],
                'email' => $profile['userId'] . '@line-user.local',
                'password' => Hash::make(Str::random(16)),
                'provider_id' => $profile['userId'],
                'provider_name' => 'line',
                'avatar' => $profile['pictureUrl'] ?? null,
            ]);
        }

        Auth::login($user);
        
        return response()->json(['message' => 'Authenticated']);
    }
}
