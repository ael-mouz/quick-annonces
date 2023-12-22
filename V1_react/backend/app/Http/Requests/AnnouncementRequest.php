<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Fields of an ad. Send it as multipart/form-data when it holds photos.
 */
class AnnouncementRequest extends FormRequest
{
    protected bool $creating = false;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $picture = 'image|mimes:jpeg,png,jpg,gif,webp|max:4096';

        return [
            // Contact email shown on the ad.
            'email' => 'required|email|max:255',
            // Contact phone shown on the ad.
            'phone' => 'nullable|string|max:20',
            // Sub category id, from GET /categories.
            'category' => 'required|exists:category,id',
            // City id, from GET /cities.
            'city' => 'required|exists:city,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            // Price in dirhams (DH).
            'price' => 'required|numeric|min:0',
            // Main photo, required when posting an ad.
            'picture_1' => ($this->creating ? 'required|' : 'nullable|') . $picture,
            'picture_2' => 'nullable|' . $picture,
            'picture_3' => 'nullable|' . $picture,
            'picture_4' => 'nullable|' . $picture,
            'picture_5' => 'nullable|' . $picture,
            // Photos to remove when editing, for example ["picture_3"].
            'remove_pictures' => 'nullable|array',
            'remove_pictures.*' => 'string',
        ];
    }
}
