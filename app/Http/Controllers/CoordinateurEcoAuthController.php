<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\RecoveryService;

class CoordinateurEcoAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);
        
        if (Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
             'role' => 'coordinateur-eco'
        ])) {
            return redirect()->intended('/dashboard/coordinateur-eco');
        }
        return back()->withErrors(['email' => 'Identifiants incorrects.']);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:8',
        ]);

        \App\Models\User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role'     => 'coordinateur-eco',
        ]);

        return redirect()->route('coordinateur-eco.login')->with('success', 'Compte créé. Connectez-vous.');
    }

    public function sendRecovery(Request $request)
    {
        $request->validate([
            'recovery_type' => 'required|in:email,phone',
            'recovery_input' => 'required|string',
        ]);

        $type = $request->recovery_type;
        $input = $request->recovery_input;

        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $msg = RecoveryService::sendCode($type, $input, $code);

        session(['recovery_code' => $code, 'recovery_dest' => $input, 'recovery_expires' => now()->addMinutes(5)]);

        return response()->json(['message' => $msg]);
    }
}
