<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TechSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'section_label' => ['required', 'string', 'max:40'],
            'section_text' => ['required', 'string', 'max:300'],
        ];
    }

    public function attributes(): array
    {
        return ['section_label' => 'label', 'section_text' => 'paragraph'];
    }
}
