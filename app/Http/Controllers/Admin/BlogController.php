<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blogs;
use App\Http\Requests\BlogRequest;
use Illuminate\Support\Facades\Auth;


class BlogController extends Controller
{
    public function list()
    {
            $data = Blogs::all();
            return view('admin.blog.blog',compact('data'));
    }

    public function add()
    {
        return view('admin.blog.add_blog');
    }

    public function insert(BlogRequest $request)
    {
        $data = $request->all(); 

        $file = $request->file('image');
            
        if(!empty($file)){

            $data['image'] = $file->getClientOriginalName();
        }
       
        if(Blogs::create($data)) {

            if(!empty($file)){
                $file->move('upload/blog/image', $file->getClientOriginalName());
            }
        
            session()->flash('success', 'Thêm blog thành công!'); 
        } else {
            session()->flash('error', 'Thêm blog thất bại!');
        }
        return redirect()->route('blog.list');



    

    }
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
    public function delete(string $id)
    {
        Blogs::where('id', $id)->delete();
        return redirect()->route('blog.list')->with('success', 'Xóa blog thành công!');
    }
}
