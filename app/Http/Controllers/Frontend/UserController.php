<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\country;

class UserController extends Controller
{

    public function account()
    {
        $countries = country::all(); 
        return view('frontend.account.account',compact('countries'));
    }
    public function update_account(Request $request)
    {
        $userId = Auth::id();
        
        $user = User::findOrFail($userId);

        $data = $request->all();

        $file = $request->avatar;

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
            return redirect()->back()->with('success', __('Update account success.'));
        } else {
            return redirect()->back()->withErrors('Update account error.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function logout()
    {
        //
        Auth::logout();
        return redirect()->route('login_member');
    }
}
