<?php

namespace App\Http\Requests\Admin;

use App\Models\Technology;
use App\Rules\SafeImage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TechnologyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'row' => $this->filled('row') ? $this->input('row') : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            // SVG works best (icons sit on a dark tile); SafeImage cleans it, ImageStore stores the clean copy.
            'icon' => [$this->route('technology') ? 'nullable' : 'required', 'file', 'extensions:svg,png,webp,jpg,jpeg', 'max:1024', new SafeImage],
            'row' => ['nullable', 'integer', Rule::in(array_keys(Technology::ROWS))],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return ['icon.max' => 'The icon may not be larger than 1 MB.'];
    }
}
