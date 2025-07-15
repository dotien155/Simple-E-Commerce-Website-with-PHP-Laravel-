<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; //bat validation
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'name'=>'required|max:30',
            'email'=>'required|max:50',
            'password'=>'required',
            'phone'=>'required|max:15',
            'address'=>'required',
            'id_country'=>'required',
            'avatar'=>'image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function messages() {
        return [
            'required'=>'atribute khong duoc de trong',
            'max'=>'atribute khong duoc qua :max ki tu',

        ];
    }
}
