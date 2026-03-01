<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShelfRequest extends FormRequest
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
            'shelf_name'     => 'required|string|max:150',
            'shelf_position' => 'required|numeric',
        ];
    }

    public function messages(): array
    {
        return [
            'shelf_name.required' => 'Shelf Name field is required',
            'shelf_name.string'   => 'Shelf Name must be a string',
            'shelf_name.max'      => 'Maximum character for Shelf Name is 150',

            'shelf_position.required' => 'Shelf Position field is required',
            'shelf_position.numeric'  => 'Shelf Position must be a number',
        ];
    }
}
