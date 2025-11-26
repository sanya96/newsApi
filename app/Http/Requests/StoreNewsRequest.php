<?php
declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNewsRequest extends FormRequest
{
    public function authorize(): bool {
        return true;
    }

    public function rules(): array {
        return [
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'image' => 'sometimes|file|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_published' => 'nullable|boolean',
            'published_at' => 'nullable|date',
            'blocks' => 'nullable|array',
            'blocks.*' => 'required|array',
            'blocks.*.type' => 'required|in:text,image,text_image_left,text_image_right',
            'blocks.*.text' => 'required_if:blocks.*.type,text|string|nullable',
            'blocks.*.image' => 'required_if:blocks.*.type,image|sometimes|file|image|mimes:jpg,jpeg,png,webp|max:5120|nullable',
            'blocks.*.order' => 'nullable|integer|min:1',
        ];
    }
}
