<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\country;
use Illuminate\Support\Facades\Mail; 
use App\Mail\MailNotify; 
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        if(session()->has('cart')){
            $cart = session()->get('cart');
        } else $cart = [];
        // echo "<pre>";
        // dd($cart);
        return view('frontend.sendMail.checkout',compact('cart'));
    }
    public function sendCart(Request $request)
    {

        $info = $request->all();
        // echo "<pre>";
        // dd($info);
        $register = [
            'name' => $info['name'],
                'email' => $info['email'],
                'phone' => $info['phone'],
                'address' => $info['address'],
                'password' =>  bcrypt($info['password']),
                'level' => 0
        ];

        if (!Auth::check()) {
            
    
            $user = User::create($register);
    
            Auth::login($user); // tu dong dang nhap
        }



        if(session()->has('cart')){
            $cart = session()->get('cart');
        } else $cart = [];

        $sub_total = 0;
        foreach ($cart as $item) {
            $sub_total += $item['total_item'];
        }
        $eco_tax = 2;
        $shipping = 0;
        $total = $sub_total + $eco_tax + $shipping;

        $data = [
            'subject' => 'Xác nhận đơn hàng từ TienShop',
            'cart' => $cart,
            'sub_total' => $sub_total,
            'eco_tax' => $eco_tax,
            'shipping' => $shipping,
            'total' => $total,
            'name' => $info['name'],
            'email' => $info['email'],
            'phone' => $info['phone'],
            'address' => $info['address'],
            'message' => $info['message']
        ];

        try {
            Mail::to($info['email'])->send(new MailNotify($data));
            return response()->json(['Da gui den email ']);
        } catch (Exception $th) {
            return response()->json(['sorry']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
