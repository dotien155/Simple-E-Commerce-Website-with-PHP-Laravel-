<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Session;


class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {
    //     $products = session()->get('cart');
    //     // echo "<pre>";
    //     // dd($products);
    //     //return view('frontend.cart.cart',compact('products'));
    //     return response()->json([
    //         $products
    //     ]);
    // }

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

    public function update(Request $request)
    {

        $data = $request->all();
        $id = $data['id'];
        $action = $data['action'];
        // return response()->json([
        //    'id'=>$id,
        //    'action'=>$action
        // ]);

        if (!session()->has('cart')) {
            return response()->json([
                'message' => 'Không có giỏ hàng'
            ]);
        }
    
        $cart = session()->get('cart');

        if (!isset($cart[$id])) {
            return response()->json([
                'message' => 'Sản phẩm không tồn tại trong giỏ hàng.',
            ]);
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


}
