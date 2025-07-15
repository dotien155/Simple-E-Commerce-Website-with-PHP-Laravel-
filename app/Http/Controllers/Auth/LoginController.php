<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
    protected function authenticated(Request $request, $user)
    {
        if ($user->level == 1) {
            // Nếu là admin thì chuyển đến dashboard admin
            return redirect()->route('dashboard');
        }

        // Nếu không phải admin thì chuyển đến trang home
        return redirect()->route('home');
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate(); // hủy session
        $request->session()->regenerateToken(); // bảo mật CSRF token
        return redirect()->route('login');
    }


}
