<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SavsoftUser;
use App\Models\Trainer;
use App\Models\Trainee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    private function verifyPassword(string $plain, string $dbPass): bool
    {
        // legacy md5 (Savsoft old)
        if (strlen($dbPass) === 32) {
            return md5($plain) === $dbPass;
        }
        // laravel hash
        return Hash::check($plain, $dbPass);
    }

    private function loginAs(Request $request, int $su, string $table, int $id, string $email): void
    {
        $request->session()->regenerate();
        $request->session()->put('auth', [
            'su'    => $su,
            'table' => $table,
            'id'    => $id,
            'email' => $email,
        ]);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'identity' => 'required|string',
            'password' => 'required|string',
        ]);

        $identity = trim($data['identity']);
        $password = $data['password'];

        // ترتيب البحث: Admin -> Trainer -> Trainee
        $candidates = [
            [
                'su' => 0,
                'table' => 'savsoft_users',
                'finder' => fn() => SavsoftUser::where('email', $identity)->where('su', 0)->first(),
                'id_field' => 'uid',
                'redirect' => fn() => redirect()->route('dashboard'),
            ],
            [
                'su' => 2,
                'table' => 'trainers',
                'finder' => fn() => Trainer::where('email', $identity)->where('su', 2)->first(),
                'id_field' => 'id',
                'redirect' => fn() => redirect()->route('dashboard'),
            ],
            [
                'su' => 1,
                'table' => 'trainees',
                'finder' => fn() => Trainee::where('email', $identity)->where('su', 1)->first(),
                'id_field' => 'id',
                'redirect' => fn() => redirect()->route('student.home'),
            ],
        ];

        foreach ($candidates as $c) {
            $u = ($c['finder'])();
            if (!$u) continue;

            if (property_exists($u, 'is_active') && (int)$u->is_active !== 1) {
                return back()->withErrors(['identity' => 'الحساب غير مفعل']);
            }

            if (!$this->verifyPassword($password, (string)$u->password)) {
                return back()->withErrors(['password' => 'بيانات الدخول غير صحيحة']);
            }

            $idField = $c['id_field'];
            $this->loginAs($request, (int)$c['su'], (string)$c['table'], (int)$u->{$idField}, (string)$u->email);

            return ($c['redirect'])();
        }

        return back()->withErrors(['identity' => 'بيانات الدخول غير صحيحة']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget('auth');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
