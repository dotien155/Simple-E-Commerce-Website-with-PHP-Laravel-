<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\country;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $countries = country::all(); 
        return view('frontend.member.register',compact('countries'));
    }


        public function create(RegisterRequest $request)
        {
            $data = $request->all();
        
            // Xử lý avatar nếu có
            if ($request->hasFile('avatar')) {
                $file = $request->file('avatar');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move('upload/user/avatar', $fileName);
                $data['avatar'] = $fileName;
            }
        
            // Mã hóa mật khẩu
            $data['password'] = bcrypt($data['password']);
        
            // Thiết lập level mac dinh member = 0
            $data['level'] = 0; 
        
            // Tạo user mới
            User::create($data);
        
            return redirect()->route('index_login')->with('success', 'Tạo tài khoản thành công, vui lòng đăng nhập!');
        }
        
    

    public function index_login()
    {
        return view('frontend.member.login');
    }

    public function login(LoginRequest $request)
    {
        $login = [
            'email' => $request->email,
            'password' => $request->password,
            'level' =>0
        ];

        $remember = false;

        if($request->remember_me) {
            $remember = true;
        }
    
        if(Auth::attempt($login, $remember)) {
            return redirect()->route('index')->with('success', 'Đăng nhập thành công!'); // bo them ten route cua trang chu member vao day
            ;
        }else {
            return redirect()->back()->withErrors('Email or password is not correct.');

        }
    }

    public function store(Request $request)
    {
        //
    }


    public function show(string $id)
    {
        //
    }


    public function destroy(string $id)
    {
        //
    }
}
