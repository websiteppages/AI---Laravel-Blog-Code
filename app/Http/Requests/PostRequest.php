<?php

namespace App\Http\Requests;

use App\Enums\PostStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\Support\Facades\Auth;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check(); // Policy-ல் fine-grained check
    }

    public function rules(): array
    {
        return [
            'title'        => ['required', 'string', 'max:255'],
            'content'      => ['required', 'string', 'min:10'],
            'excerpt'      => ['nullable', 'string', 'max:500'],
            'category_id'  => ['required', 'integer', 'exists:categories,id'],
            'tag_ids'      => ['nullable', 'array'],
            'tag_ids.*'    => ['integer', 'exists:tags,id'],
            'status'       => ['required', Rule::enum(PostStatus::class)],
            'is_featured'  => ['boolean'],
            'published_at' => ['nullable', 'date'],

            // cover_image — schema column name
            'cover_image'  => [
                'nullable',
                File::image()
                    ->max(4 * 1024)  // 4MB
                    ->dimensions(Rule::dimensions()->minWidth(600)->minHeight(400)),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'      => 'Post title is required.',
            'content.required'    => 'Post content cannot be empty.',
            'content.min'         => 'Content must be at least 10 characters.',
            'category_id.required'=> 'Please select a category.',
            'category_id.exists'  => 'Selected category does not exist.',
            'cover_image.image'   => 'Cover must be a valid image.',
            'cover_image.max'     => 'Cover image must not exceed 4MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'status'      => $this->input('status', PostStatus::Draft->value),
            'is_featured' => $this->boolean('is_featured', false),
        ]);
    }
}
