<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function login(Request $request)
{
    // Varsayılan redirect URL'sini ayarla
    $redirectUrl = $request->input('redirect', route('games.index')); // Eğer redirect parametresi yoksa, anasayfaya yönlendir

    // Giriş işlemi başarılıysa
    if (Auth::attempt($request->only('email', 'password'))) {
        return Redirect::to($redirectUrl); // Kullanıcıyı yönlendirilen URL'ye yönlendir
    }

    return back()->withErrors(['email' => 'Giriş bilgileri hatalı.']);
}

    public function authenticated(Request $request, $user)
    {
        // 'redirect' parametresini kontrol ediyoruz ve onu kullanıyoruz
        $redirectTo = $request->input('redirect', route('games.index')); // Varsayılan yönlendirme

        return redirect()->intended($redirectTo); // Yönlendirmeyi gerçekleştiriyoruz
    }
}
