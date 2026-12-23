<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TechPhaseRequest extends FormRequest
{
    public const MAX_PRODUCES = 6;

    public function authorize(): bool
    {
        return true;
    }

    /** "Produces" is typed one item per line; blank lines are dropped. */
    protected function prepareForValidation(): void
    {
        $produces = collect(preg_split('/\R/', (string) $this->input('produces_text')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'produces' => $produces,
            'technologies' => array_values(array_filter((array) $this->input('technologies', []))),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:80'],
            'produces_text' => ['nullable', 'string', 'max:1000'],
            'produces' => ['required', 'array', 'max:'.self::MAX_PRODUCES],
            'produces.*' => ['string', 'max:40'],
            'technologies' => ['array', 'max:6'],
            'technologies.*' => ['integer', 'exists:technologies,id'],
            'is_active' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'produces.required' => 'Add at least one item under “Produces”.',
            'produces.max' => 'Keep “Produces” to '.self::MAX_PRODUCES.' items so the card stays tidy.',
            'produces.*.max' => 'Each “Produces” item may be at most 40 characters.',
            'technologies.max' => 'Pick at most 6 tools; more do not fit on the card.',
        ];
    }

    public function attributes(): array
    {
        return ['produces_text' => 'produces'];
    }
}
