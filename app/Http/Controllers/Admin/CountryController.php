<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\country;
use App\Http\Requests\CountryRequest;
use Illuminate\Support\Facades\Auth;


class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function list()
    {
        $data = country::all();
        return view('admin.country.country',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function add()
    {
        return view('admin.country.add_country');
    }

    public function insert(CountryRequest $request)
    {
        $data = $request->all(); // lay all dlieu tu request 
        if(country::create($data)) {
            session()->flash('success', 'Thêm quốc gia thành công!'); //dùng để hiển thị một thông báo chỉ một lần duy nhất
        } else {
            session()->flash('error', 'Thêm quốc gia thất bại!');
        }
        return redirect()->route('country.list');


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
        country::where('id', $id)->delete();
        return redirect()->route('country.list')->with('success', 'Xóa quốc gia thành công!');
    }
}
