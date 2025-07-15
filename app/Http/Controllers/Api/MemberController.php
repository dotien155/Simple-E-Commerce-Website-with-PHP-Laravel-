<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\api\MemberRequest;
use App\Http\Requests\api\LoginRequest;
use App\Models\User;
use App\Models\country;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $countries = country::all(); 
    //     //return view('frontend.member.register',compact('countries'));
    //     return response()->json([
    //         'countries' => $countries
    //     ]);
    // }

    //dang ky
    public function register(MemberRequest $request)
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
        //User::create($data);
    
        if ($getUser = User::create($data)) {

            return response()->json([
                'message' => 'success',
                $getUser
            ], JsonResponse::HTTP_OK);
        } else {
            return response()->json(['errors' => 'error sever'], JsonResponse::HTTP_UNPROCESSABLE_ENTITY);
        }
        //return redirect()->route('index_login')->with('success', 'Tạo tài khoản thành công, vui lòng đăng nhập!');
    }
        
    

    public function index_login()
    {
        return view('frontend.member.login');
    }

    //dang nhap
    public function login(LoginRequest $request)
    {
        // echo 111;
        
        $login = [
            'email' => $request->email,
            'password' => $request->password,
            'level' =>0
        ];

        $remember = false;

        if($request->remember_me) {
            $remember = true;
        }

        if (Auth::attempt($login, $remember)) {

            $user = Auth::user();
            $token = $user->createToken('authToken')->plainTextToken; 



           return response()->json([
                   'success' => 'success',
                   'token' => $token,
                   'Auth' => Auth::user()
               ], 

           ); 
        //    $token = Auth::attempt($login);
        //     return response()->json([
        //         'response' => 'success',
        //         'result' => [
        //             'token' => $token,
        //         ],
        //         'Auth' => Auth::user()
        //     ], JsonResponse::HTTP_OK);

 

       } else {
           return response()->json([
                   'response' => 'error',
                   'errors' => ['errors' => 'invalid email or password'],
               ],
              ); 

       }
    }

    //dang xuat
    public function logout()
    {
        Auth::logout();
        return response()->json([
            'message' => 'Logged out successfully'
        ], JsonResponse::HTTP_OK);
    }
}
