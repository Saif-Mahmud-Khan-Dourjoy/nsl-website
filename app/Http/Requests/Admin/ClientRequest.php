<?php

namespace App\Http\Requests\Admin;

use App\Rules\SafeImage;
use Illuminate\Foundation\Http\FormRequest;

class ClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            // SVG is allowed for logos only; SafeImage sanitises-and-checks it, ImageStore stores the sanitised copy.
            'logo' => [$this->route('client') ? 'nullable' : 'required', 'file', 'extensions:jpg,jpeg,png,webp,svg', 'max:2048', new SafeImage],
            'website_url' => ['nullable', 'url:http,https', 'max:255'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return ['logo.max' => 'The logo may not be larger than 2 MB.'];
    }
}
