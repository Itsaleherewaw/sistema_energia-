<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }
    public function showRegister() { return view('auth.register'); }

    public function register(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:80',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);
        User::create($d); // el modelo User hashea la contraseña automáticamente
        return redirect()->route('login')->with('status', 'Cuenta creada. Ahora inicia sesión.');
    }

    /** Paso 1: correo + contraseña. Si son correctos se envía el código OTP. */
    public function login(Request $r)
    {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (!Auth::validate($c)) {
            return back()->withErrors(['email' => 'Correo o contraseña incorrectos.'])->onlyInput('email');
        }
        $user = User::where('email', $c['email'])->firstOrFail();
        $this->issueOtp($user, $r);
        $r->session()->put('otp_user', $user->id);
        return redirect()->route('otp');
    }

    public function showOtp(Request $r)
    {
        if (!$r->session()->has('otp_user')) return redirect()->route('login');
        $u = User::find($r->session()->get('otp_user'));
        return view('auth.otp', ['email' => $u?->email]);
    }

    /** Paso 2: verificar el código (vence en 5 min, máx. 5 intentos). */
    public function verifyOtp(Request $r)
    {
        $r->validate(['code' => 'required|digits:6']);
        $id = $r->session()->get('otp_user');
        if (!$id) return redirect()->route('login');

        $d = Cache::get("otp:$id");
        if (!$d) return back()->withErrors(['code' => 'El código venció. Solicita uno nuevo.']);
        if ($d['tries'] >= 5) {
            Cache::forget("otp:$id");
            return back()->withErrors(['code' => 'Demasiados intentos. Solicita un código nuevo.']);
        }
        if (!Hash::check($r->input('code'), $d['hash'])) {
            $d['tries']++;
            Cache::put("otp:$id", $d, now()->addMinutes(5));
            return back()->withErrors(['code' => 'Código incorrecto.']);
        }
        Cache::forget("otp:$id");
        Auth::loginUsingId($id);
        $r->session()->regenerate();
        $r->session()->forget('otp_user');
        return redirect()->route('energy');
    }

    public function resendOtp(Request $r)
    {
        $id = $r->session()->get('otp_user');
        if (!$id) return redirect()->route('login');
        if (Cache::has("otp_cd:$id")) return back()->withErrors(['code' => 'Espera unos segundos antes de pedir otro código.']);
        Cache::put("otp_cd:$id", 1, now()->addSeconds(30));
        $this->issueOtp(User::findOrFail($id), $r);
        return back()->with('status', $r->session()->has('mail_error') ? null : 'Te enviamos un código nuevo.');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function issueOtp(User $u, Request $r): void
    {
        $code = (string) random_int(100000, 999999);
        Cache::put("otp:{$u->id}", ['hash' => Hash::make($code), 'tries' => 0], now()->addMinutes(5));
        try {
            Mail::send(['html' => 'emails.otp', 'text' => 'emails.otp-text'], ['code' => $code, 'name' => $u->name],
                fn ($m) => $m->to($u->email)->subject("$code es tu código de EnergíaHogar"));
        } catch (\Throwable $e) {
            Log::warning('No se pudo enviar el OTP: ' . $e->getMessage());
            $r->session()->flash('mail_error', true);
        }
        // Solo en desarrollo con MAIL_MAILER=log: se muestra el código en pantalla.
        if (app()->environment('local') && config('mail.default') === 'log') {
            $r->session()->flash('dev_code', $code);
        }
    }
}
