<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 'name'=>'required|max:200',
            // 'price'=>'required|min:0',
            // 'id_category'=>'required',
            // 'id_brand'=>'required',
            // 'status'=>'required',
            // 'sale'=>'min:0',
            // 'company'=>'required',
            // 'img'=>'image|mimes:jpeg,png,jpg,gif|max:2048',
            // 'detail'=>'required|max:1000',
        ];
    }
    public function messages()
    {
        return [
            'required'=>'atribute khong duoc de trong',
            'max'=>'atribute khong duoc qua :max ki tu',
            'min'=>'atribute khong duoc duoi :min',
        ];
    }
}
