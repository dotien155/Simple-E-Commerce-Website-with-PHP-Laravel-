<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Support\Facades\Session;

class SearchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search'); //lay tu khoa tim kiem tu form

        

        $products = [];
        $categories = Category::all();
        $brands = Brand::all();

        $name = $request->input('name');
        $price = $request->input('price');
        $id_category = $request->input('id_category');
        $id_brand = $request->input('id_brand');
        $status = $request->input('status');
        
        // echo"<pre>";
        // dd($status);

        if (
            empty($name) &&
            empty($price) &&
            empty($id_category) &&
            empty($id_brand) &&
            $status === null
        ) {
            if(empty($search))
            {
                $products = Product::orderBy('created_at', 'desc')->take(6)->get();  
            }else {
                $products = Product::where('name','LIKE',"%{$search}%")
                //    ->orWhere('description','LIKE',"%{$search}%")
                   ->get();
            }
           

        } else {
            $query = Product::query();
            
             // Tìm theo trường name
            if (!empty($name)) {
                $query->where('name', 'like', "%{$name}%");
            }

            // Tìm theo khoảng giá
            if (!empty($price)) {
                $range = explode('-', $price);
                if (count($range) == 2) {
                    $query->whereBetween('price', [$range[0], $range[1]]);
                }
            }

            // Tìm theo danh mục
            if (!empty($id_category)) {
                $query->where('id_category', $id_category);
            }

            // Tìm theo thương hiệu
            if (!empty($id_brand)) {
                $query->where('id_brand', $id_brand);
            }

            // Tìm theo trạng thái
            if ($request->filled('status') || $status === '0') {
                $query->where('status', $status);
            }

            // Lấy danh sách sản phẩm thỏa điều kiện
            $products = $query->get();
        }
        return view('frontend.search.search',compact('search','products','categories','brands'));
    }

    public function searchPrice(Request $request) {
        $data = explode(',', $request->get_Price); // tach chuoi => mang theo dau ','
        // return response()->json([
        //     'data' => $data
        // ]);

        $min = (int)$data[0];
        $max = (int)$data[1];
        //var_dump($min);
       
        $products = Product::where('price', '>=', $min)
        ->where('price', '<=', $max)
        ->get();

        foreach ($products as $product) {
            $product->img = json_decode($product->img);
        }

        return response()->json([
            'message'=> 'Da tim theo price',
            'products' => $products
        ]);

    }

}
