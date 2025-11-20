<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'            => 'sometimes|required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:pages,slug,' . $this->page->id,
            'content'          => 'sometimes|required',
            'is_published'     => 'boolean',
            'published_at'     => 'nullable|date',

            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_image'       => 'nullable|string|max:255',
        ];
    }
}
