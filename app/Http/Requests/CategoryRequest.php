<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        $categoryId = $this->route('category')?->id;

        return [
            'name'        => [
                'required', 'string', 'max:100',
                Rule::unique('categories', 'name')->ignore($categoryId),
            ],
            // parent_id → self-reference, nullable
            'parent_id'   => [
                'nullable',
                'integer',
                'exists:categories,id',
                // Circular reference தவிர்க்க — own id parent ஆகக்கூடாது
                Rule::notIn([$categoryId]),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            // color → schema: varchar(20) → hex code
            'color'       => ['nullable', 'string', 'regex:/^#([A-Fa-f0-9]{6})$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'    => 'Category name is required.',
            'name.unique'      => 'This category name already exists.',
            'parent_id.exists' => 'Selected parent category does not exist.',
            'color.regex'      => 'Color must be a valid hex code like #ff6600.',
        ];
    }
}
