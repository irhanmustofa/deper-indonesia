<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            if (Auth::user()->status != 1) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                Session::flash('status', 'failed');
                Session::flash('message', 'Akun anda tidak aktif, silahkan hubungi admin');
                return redirect('login');
            }

            $request->session()->regenerate();
            return redirect()->intended('product');

        } else {

            return back()->with('error', 'Invalid username or password');
        }

    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function updateProfile(Request $request)
    {
        $user = User::find(Auth::user()->id);


        if ($request->password != null) {
            $user->username = $request->username;
            $user->password = Hash::make($request->password);
        } else {
            $user->username = $request->username;
        }

        $user->save();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');


    }
}
