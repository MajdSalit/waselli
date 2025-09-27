<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'contact' => 'nullable|string',
            'photo' => 'nullable|string',
            'category' => 'nullable|string',
            'adminId' => 'required|exists:users,id|where_role,admin', // Custom rule
        ];
    }
}
