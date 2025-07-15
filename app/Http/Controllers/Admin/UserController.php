<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use App\Models\country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Use AUTH

class UserController extends Controller
{


    public function profile()
    {
        $countries = country::all(); 
        $countryName = country::find(Auth::user()->id_country)?->name;
        return view('admin.user.profile',compact('countries','countryName'));
    }
  


    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
         return view('admin.user.profile');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        //lấy id của user
        $userId = Auth::id();
        //ham sql lấy tất cả thông tin của user có id = id truyền vào
        $user = User::findOrFail($userId);


        //lấy all thông tin từ form nhập vàovào
        $data = $request->all();

        //lấy all thông tin của file uploadupload
        $file = $request->avatar;

        //kiểm tra nếu có file thì lấy tên file đưa vào mảng datadata
        if(!empty($file)){
            $data['avatar'] = $file->getClientOriginalName();
        }
        
        //kiểm tra nếu có nhập pass mới vào form
        if ($data['password']) {

            // => mã hóa và đưa vào mảng datadata
            $data['password'] = bcrypt($data['password']);
        }else{

            // => ngược lại thì lấy lại pass cũ
            $data['password'] = $user->password;
        }
       
        if ($user->update($data)) {
            if(!empty($file)){
                $file->move('upload/user/avatar', $file->getClientOriginalName());
            }
            return redirect()->back()->with('success', __('Update profile success.'));
        } else {
            return redirect()->back()->withErrors('Update profile error.');
        }

    }


    public function logout()
    {
        //
        Auth::logout();
        return redirect("home");
    }
}
