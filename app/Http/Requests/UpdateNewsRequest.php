<?php
declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255',
            'short_description' => 'sometimes|string|nullable',
            'image' => 'sometimes|file|image|mimes:jpg,jpeg,png,webp|max:5120|nullable',
            'is_published' => 'sometimes|boolean',
            'published_at' => 'sometimes|date|nullable',
            'blocks' => 'sometimes|array|nullable',
            'blocks.*' => 'required_with:blocks|array',
            'blocks.*.id' => 'sometimes|integer|exists:content_blocks,id',
            'blocks.*.type' => 'required_with:blocks|in:text,image,text_image_left,text_image_right',
            'blocks.*.text' => 'required_if:blocks.*.type,text|string|nullable',
            'blocks.*.image' => 'required_if:blocks.*.type,image|sometimes|file|image|mimes:jpg,jpeg,png,webp|max:5120|nullable',
            'blocks.*.order' => 'sometimes|integer|min:1|nullable',
        ];
    }

}
