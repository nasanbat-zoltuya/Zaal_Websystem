<?php
 
namespace App\Http\Controllers;
 
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
 
class AuthController extends Controller
{
    public function showRegister() { return view('auth.register'); }
 
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required'      => 'Нэрээ оруулна уу.',
            'email.required'     => 'И-мэйл хаяг оруулна уу.',
            'email.unique'       => 'Энэ и-мэйл хаяг бүртгэлтэй байна.',
            'password.required'  => 'Нууц үг оруулна уу.',
            'password.min'       => 'Нууц үг хамгийн багадаа 8 тэмдэгт байна.',
            'password.confirmed' => 'Нууц үг таарахгүй байна.',
        ]);
 
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => false,
        ]);
 
        Auth::login($user);
 
        return redirect('/')->with('success', '🎉 Тавтай морил, ' . $user->name . '!');
    }
 
    public function showLogin() { return view('auth.login'); }
 
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'И-мэйл хаяг оруулна уу.',
            'password.required' => 'Нууц үг оруулна уу.',
        ]);
 
        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
 
            // ✅ Admin → /admin, бусад → нүүр хуудас
            if (Auth::user()->is_admin) {
                return redirect('/admin');
            }
 
            return redirect('/')->with('success', 'Тавтай морил, ' . Auth::user()->name . '!');
        }
 
        return back()->withInput($request->only('email'))->withErrors([
            'email' => 'И-мэйл эсвэл нууц үг буруу байна.',
        ]);
    }
 
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
 