<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RateRequest extends FormRequest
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
            'rate' => 'required|integer|min:1|max:5',
            'id_blog' => 'required|integer',
        ];
    }
    public function messages() {
        return [
            'required'=>'atribute khong duoc de trong',
            'max'=>'atribute khong duoc qua :max sao',
            'min'=>'atribute khong duoc duoi :min sao',

        ];
    }
}
