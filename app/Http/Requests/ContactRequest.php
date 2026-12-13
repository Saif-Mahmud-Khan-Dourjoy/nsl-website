<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Validation errors return to the form, not the top of the page. */
    protected function getRedirectUrl(): string
    {
        return route('home').'#contact';
    }

    protected function prepareForValidation(): void
    {
        $clean = fn ($v) => is_string($v) ? trim(preg_replace('/\s+/u', ' ', $v)) : $v;

        $this->merge([
            'full_name' => $clean($this->input('full_name')),
            'phone' => $clean($this->input('phone')),
            'email' => is_string($this->input('email')) ? strtolower(trim($this->input('email'))) : $this->input('email'),
            'company_name' => $clean($this->input('company_name')),
            'project_details' => is_string($this->input('project_details')) ? trim($this->input('project_details')) : $this->input('project_details'),
        ]);
    }

    public function rules(): array
    {
        return [
            'full_name' => ['nullable', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9\s\-().]{5,28}$/'],
            'email' => ['required', 'string', 'email:rfc', 'max:190'],
            'company_name' => ['nullable', 'string', 'max:120'],
            'referral_source' => ['nullable', 'string', Rule::in(config('home.contact.referral_sources'))],
            'service' => ['required', 'string', Rule::in(config('home.services'))],
            'project_details' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.required' => 'Please enter a phone number so we can reach you.',
            'phone.regex' => 'Please enter a valid phone number, for example +880 1404-457867.',
            'email.required' => 'Please enter your work email.',
            'email.email' => 'Please enter a valid email address.',
            'service.required' => 'Please choose the service you need.',
            'service.in' => 'Please choose one of the listed services.',
            'referral_source.in' => 'Please choose one of the listed options.',
            'project_details.required' => 'Please tell us a little about your project.',
            'project_details.min' => 'Please add a little more detail (at least 10 characters).',
        ];
    }
}
