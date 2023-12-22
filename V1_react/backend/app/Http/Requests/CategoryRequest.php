<?php

namespace App\Http\Requests;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Main group: immobilier, multimedia, maison, vehicules, emploi & services or objects personnels.
            'cat' => ['required', Rule::in(array_values(Category::GROUPS))],
            // Name of the sub category, for example "Téléphones".
            'sub_cat' => 'required|string|max:255',
            'description' => 'required|string|max:255',
        ];
    }
}
