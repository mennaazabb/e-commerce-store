<?php

namespace App\Http\Requests;

use App\Models\Category;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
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
        $id = $this->route('category');

        return [
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
                Rule::unique('categories', 'name')->ignore($id),
                // function ($attribute, $value, $fails) {
                //     if (strtolower($value) == 'laravel') {
                //         $fails('this name is forbidden');
                //     }
                // }

                // new Filter(forbidden: 'laravel'),
                //'filter:laravel'
            ],

            'parent_id' => ['nullable', 'int', 'exists:categories,id'],
            'image' => ['nullable', 'image', 'max:1048576', 'dimensions:min_widths=100,min_height=100'],
            'status' => ['in:active,archived']
        ];
    }

    public function messages()
    {
        return [
            'name.unique' => 'This name is already exists!'
        ];
    }
}
