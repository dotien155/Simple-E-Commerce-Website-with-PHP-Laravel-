<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = session()->get('cart');
        // echo "<pre>";
        // dd($products);
        return view('frontend.cart.cart',compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function update(Request $request)
    {

        $data = $request->all();
        $id = $data['id'];
        $action = $data['action'];
        // return response()->json([
        //    'id'=>$id,
        //    'action'=>$action
        // ]);

        if( session()->has('cart')){
            $cart = session()->get('cart');
        }

        switch($action) {
            case 'tang':
                $cart[$id]['quantity'] +=1;
                $cart[$id]['total_item'] = $cart[$id]['price'] * $cart[$id]['quantity'];
                break;
            case 'giam':
                $cart[$id]['quantity'] -=1;

                if ($cart[$id]['quantity'] <= 0) {
                    unset($cart[$id]);
                } else {
                    $cart[$id]['total_item'] = $cart[$id]['price'] * $cart[$id]['quantity'];
                }
                break; 
            case 'xoa':
                unset($cart[$id]);
                break;
        }

        //update ss
        Session()->put('cart', $cart);

        if(session()->has('cart_qty')){
            $cart_qty = array_sum(array_column($cart, 'quantity'));
            Session()->put('cart_qty', $cart_qty);
        }

        //sub total
        $sub_total = 0;
        foreach ($cart as $item) {
            $sub_total += $item['total_item'];
        }
        $eco_tax = 2;
        $shipping = 0;
        $total = $sub_total + $eco_tax + $shipping;

        return response()->json([
            'message' => 'success',
            'cart_qty' => $cart_qty,
            'cart'=> $cart,
            'sub_total' => $sub_total,
            'eco_tax' => $eco_tax,
            'shipping' => $shipping,
            'total' => $total
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
