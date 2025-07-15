<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Http\Requests\BrandRequest;
use Illuminate\Support\Facades\Auth;


class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list()
    {
        $data = Brand::all();
        return view('admin.brand.brand',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function add()
    {
        return view('admin.brand.add_brand');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function insert(BrandRequest $request)
    {
        $data = $request->all(); // lay all dlieu tu request 
        if(Brand::create($data)) {
            session()->flash('success', 'Thêm thành công!'); //dùng để hiển thị một thông báo chỉ một lần duy nhất
        } else {
            session()->flash('error', 'Thêm thất bại!');
        }
        return redirect()->route('brand.list');
    }

    /**
     * Display the specified resource.
     */
    public function delete(string $id)
    {
        Brand::where('id',$id)->delete();
        return redirect()->route('brand.list')->with('Delete success!');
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
