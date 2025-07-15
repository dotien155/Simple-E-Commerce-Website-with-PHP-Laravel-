<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Session;


class FrontendHomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::orderBy('created_at','desc')->take(6)->get();
        return view('frontend.home.index',compact('products'));
    }

    public function add_to_cart(Request $request)
    {
        
        $id = $request->id;
        $product = Product::findOrFail($id);
        
        //neu co ss=> lay ra, khong => tao 1 mang
        if (Session::has('cart')) {
            $cart = Session::get('cart');
        } else {
            $cart = [];
        }
        
        // Nếu sản phẩm đã có trong giỏ, tăng số lượng
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += 1;
            $cart[$id]['total_item'] = $cart[$id]['price'] * $cart[$id]['quantity'];

        } else {
            // Nếu chưa có, thêm mới vào giỏ
            $cart[$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'img' => $product->img,
                'id_brand'=> $product->id_brand,
                'id_category'=> $product->id_category,
                'detail'=>$product->detail,
                'status'=>$product->status,
                'company'=>$product->company,
                'sale'=>$product->sale,
                'quantity' => 1,
                'total_item' => $product->price
            ];
        }

        // update len ss
        Session::put('cart', $cart);

        // return response()->json([
        //     'msg' => 'Tienn',
        //     'cart' => Session::get('cart')
        // ]);
        


        // // Tính tổng số lượng sản phẩm trong giỏ
        $cart_qty = array_sum(array_column($cart, 'quantity'));

        // update qty len ss
        Session::put('cart_qty', $cart_qty);

        return response()->json([
            'message' => 'Đã thêm vào giỏ',
            'cart_qty' => $cart_qty,
            'cart'=> $cart
        ]);
    }
    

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
