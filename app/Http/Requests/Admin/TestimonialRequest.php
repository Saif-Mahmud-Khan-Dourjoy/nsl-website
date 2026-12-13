<?php

namespace App\Http\Requests\Admin;

use App\Rules\SafeImage;
use App\Support\VideoEmbed;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_placeholder' => $this->boolean('is_placeholder'),
            'is_active' => $this->boolean('is_active'),
            'remove_photo' => $this->boolean('remove_photo'),
        ]);
    }

    public function rules(): array
    {
        return [
            'company_label' => ['required', 'string', 'max:60'],
            'quote' => ['required', 'string', 'max:600'],
            'person_name' => ['required', 'string', 'max:120'],
            'designation' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'photo' => ['nullable', 'file', 'extensions:jpg,jpeg,png,webp', 'mimes:jpg,jpeg,png,webp', 'max:2048', new SafeImage],
            'remove_photo' => ['boolean'],
            'video_url' => ['nullable', 'url:https', 'max:255', function (string $attribute, mixed $value, Closure $fail) {
                if ($value && VideoEmbed::url($value) === null) {
                    $fail('The video link must be a YouTube or Vimeo URL.');
                }
            }],
            'is_placeholder' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return ['photo.max' => 'The photo may not be larger than 2 MB.'];
    }
}
