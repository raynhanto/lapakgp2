<?php

namespace App\Http\Controllers;

use App\Models\UserAddress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user()->load('addresses');
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'whatsapp_number' => ['required', 'string', 'max:20'],
            'email'           => ['required', 'email', 'unique:users,email,' . $user->id],
            'password'        => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->whatsapp_number = preg_replace('/[^0-9]/', '', $validated['whatsapp_number']);

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function storeAddress(Request $request)
    {
        $request->validate([
            'blok'        => ['required', 'string', 'size:1'],
            'nomor_rumah' => ['required', 'integer', 'min:1'],
        ]);

        $user = Auth::user();
        $isPrimary = $user->addresses()->count() === 0;

        UserAddress::create([
            'user_id'     => $user->id,
            'blok'        => strtoupper($request->blok),
            'nomor_rumah' => $request->nomor_rumah,
            'is_primary'  => $isPrimary,
        ]);

        return back()->with('success', 'Alamat berhasil ditambahkan.');
    }

    public function destroyAddress(UserAddress $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $wasPrimary = $address->is_primary;
        $address->delete();

        if ($wasPrimary) {
            $next = UserAddress::where('user_id', Auth::id())->first();
            $next?->update(['is_primary' => true]);
        }

        return back()->with('success', 'Alamat berhasil dihapus.');
    }
}
