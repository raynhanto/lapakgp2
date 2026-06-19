<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'email'           => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password'        => ['required', 'confirmed', Rules\Password::defaults()],
            'whatsapp_number' => ['required', 'string', 'max:20'],
            'blok'            => ['required', 'string', 'size:1'],
            'nomor_rumah'     => ['required', 'integer', 'min:1'],
        ]);

        $user = User::create([
            'name'            => $request->name,
            'email'           => $request->email,
            'password'        => Hash::make($request->password),
            'whatsapp_number' => preg_replace('/[^0-9]/', '', $request->whatsapp_number),
            'role'            => 'member',
            'is_active'       => true,
        ]);

        UserAddress::create([
            'user_id'     => $user->id,
            'blok'        => strtoupper($request->blok),
            'nomor_rumah' => $request->nomor_rumah,
            'is_primary'  => true,
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect(route('dashboard'));
    }
}
