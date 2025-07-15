<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\CategoryRequest;
use Illuminate\Support\Facades\Auth;


class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list()
    {
        $data = Category::all();
        return view('admin.category.category',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function add()
    {
        return view('admin.category.add_category');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function insert(CategoryRequest $request)
    {
        $data = $request->all(); // lay all dlieu tu request 
        if(Category::create($data)) {
            session()->flash('success', 'Thêm thành công!'); //dùng để hiển thị một thông báo chỉ một lần duy nhất
        } else {
            session()->flash('error', 'Thêm thất bại!');
        }
        return redirect()->route('category.list');
    }

    public function delete(string $id)
    {
        Category::where('id', $id)->delete();
        return redirect()->route('category.list')->with('success', 'Xóa thành công!');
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
