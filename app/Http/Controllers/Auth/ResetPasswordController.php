<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ResetPasswordController extends Controller
{
    use ResetsPasswords;

    // 1. Ubah redirect setelah reset password ke halaman login
    protected $redirectTo = '/login';

    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showResetForm(Request $request)
    {
        $token = $request->route()->parameter('token');
        $email = $request->email;
        
        // Validasi email jika ada dalam request
        if ($email && !User::where('email', $email)->exists()) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Email tidak terdaftar']);
        }
        
        return view('auth.passwords.reset')->with(
            ['token' => $token, 'email' => $email]
        );
    }

    protected function rules()
    {
        return [
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|confirmed|min:8',
        ];
    }

    protected function validationErrorMessages()
    {
        return [
            'email.exists' => 'Email tidak terdaftar di sistem kami.',
        ];
    }

    // 2. Modifikasi agar TIDAK login otomatis dan berikan pesan sukses
    protected function resetPassword($user, $password)
    {
        $user->password = Hash::make($password);
        $user->setRememberToken(Str::random(60));
        $user->save();

        // JANGAN gunakan Auth::login($user) di sini
    }

    // 3. Override fungsi sendResetResponse untuk redirect manual
    protected function sendResetResponse(Request $request, $response)
    {
        return redirect($this->redirectPath())
            ->with('status', trans($response))
            ->with('success', 'Password berhasil diubah. Silakan login kembali.');
    }
}