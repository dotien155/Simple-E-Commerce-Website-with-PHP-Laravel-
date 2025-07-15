<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use App\Http\Requests\ProductRequest;
use Illuminate\Support\Facades\Auth;

use Intervention\Image\Laravel\Facades\Image;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $getProducts = Product::all();
    	//$getArrImage = json_decode($getProducts['img'], true);
        $categories = Category::all();
        $brands = Brand::all();
        return view('frontend.product.my-product',compact('categories','brands','getProducts'));
    }

    public function detail($id)
    {
        $getProducts = Product::findOrFail($id);

        return view('frontend.product.detail-product',compact('getProducts'));
    }

    public function add()
    {
        
        $categories = Category::all();
        $brands = Brand::all();
        return view('frontend.product.add-product',compact('categories','brands'));
    }

    public function store(ProductRequest $request)
    {
        
       $data = $request->all();
        // echo "<pre>";
        //var_dump($data);
    
        //goi ham xu ky img
        if($request->hasfile('img'))
        {
         $arrImg = $this->xulyImage($request->file('img'));
        }
        $product= Product::create([
            'id_user'=>Auth()->id(),
            'name'=> $data['name'],
            'price'=> $data['price'],
            'id_category' => $data['id_category'],
            'id_brand' => $data['id_brand'],
            'status' => $data['status'],
            'sale' => $data['sale'],
            'company' => $data['company'],
           // 'img' => json_encode($arrImg), // json_encode:chuyen mảng/ object sang chuỗi
                                           // json_decode:chuyen chuoi sang mang json or object
            'detail' => $data['detail'],

        ]);


        //xu ly status(0:new, 1:sale)

        if($product) {
            return redirect()->route('product.list')->with('success', 'Thêm thành công!');
        } else {
            return redirect()->with('error', 'Thêm that bai!');
        }
    }

    public function edit(string $id)
    {
        $getProducts = Product::find($id);
    
    	//$getArrImage = json_decode($getProducts['img'], true);
        $categories = Category::all();
        $brands = Brand::all();
        $currentCategory = Category::find($getProducts->id_category);
        $currentBrand = Brand::find($getProducts->id_brand);
        $old_img = json_decode($getProducts->img,true) ?? [];
        // echo "<pre>";
        // dd($getProducts);
        
        return view('frontend.product.edit-product',compact('categories','brands','getProducts',
        'currentCategory','currentBrand','old_img'));
    }



    public function update(ProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->all();
        // echo "<pre>";
        // var_dump($data);

        //lay hinh cu ra
        $old_img = json_decode($product->img,true) ?? [];
        // echo "<pre>";
        // dd($old_img);

        //xoa hinh duoc chon trong checkbox
        foreach ($data['de_img'] ?? [] as $d) {
            $index = array_search($d, $old_img);
            if ($index !== false) {
                unset($old_img[$index]);
            }
        }
        // //reset key
        $re_img = array_values($old_img); // array_values: reset key
        //echo "<pre>";
        //var_dump($old_img);
        //dd($data['de_img']);
        //dd($re_img);

        //kh up
        if (!$request->hasFile('img')) {
            $data['img'] = json_encode($re_img);
        }
       
        //neu up
        if($request->hasfile('img'))
        {
            $new_img = $this->xulyImage($request->file('img'));
        }
        //kiem tra >3 thi bao loi
        $total = count($re_img) + count($new_img);
        if ($total > 3) {
            return redirect()->back()
                ->withErrors(['new_img' => 'Tổng số hình không vượt quá 3.'])
                ->withInput();
        }

        //<3
        $merged = array_merge($re_img, $new_img);
        $data['img'] = json_encode($merged);

        $product->update($data);

    
        return redirect()->route('product.list')->with('success', 'Cập nhật ảnh thành công!');
    
    }

    //ham xu ly hinh anh upload
    public function xulyImage($data) {

        $arrImg = [];

       

            foreach($data as $xx)
            {
                $image = Image::read($xx);
                $name = $xx->getClientOriginalName();
                $name2 = "hinh50_".$xx->getClientOriginalName();
                $name3 = "hinh200_".$xx->getClientOriginalName();

                //$image->move('upload/product/', $name);

                $path = public_path('upload/product/'.$name);
                $path2 = public_path('upload/product/'.$name2);
                $path3 = public_path('upload/product/'.$name3);
                //  echo "<pre>";
                //  dd($path2,$path3);

                $image->save($path);
                $image->resize(50, 70)->save($path2);
                $image->resize(200, 300)->save($path3);


                //lấy từng hình ảnh đưa vào mảng
                $arrImg[] = $name;

            } 
        
        return $arrImg;
        
    }
    public function destroy(string $id)
    {
        //
    }
}
