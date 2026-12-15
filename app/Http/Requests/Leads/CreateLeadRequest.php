<?php

namespace App\Http\Requests\Leads;

use App\Http\Requests\Concerns\ScopesToWorkspace;
use App\Models\Lead;
use App\Support\Countries;
use App\Support\CurrentWorkspace;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** A person types a lead in. Every foreign id is checked against the current workspace. */
class CreateLeadRequest extends FormRequest
{
    use ScopesToWorkspace;

    protected function prepareForValidation(): void
    {
        $country = $this->input('country');
        $this->merge(['country' => is_string($country) && trim($country) !== '' ? strtoupper(trim($country)) : (is_string($country) ? null : $country)]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:160'],
            'email' => ['nullable', 'email:rfc', 'max:190', 'required_without:phone'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^(?=(?:\D*\d){6,15}\D*$)[+0-9 ().-]{6,40}$/', 'required_without:email'],
            'country' => ['nullable', Rule::in(array_keys(Countries::all()))],
            'company' => ['nullable', 'string', 'max:190'],
            'job_title' => ['nullable', 'string', 'max:190'],
            'postcode' => ['nullable', 'string', 'max:12', 'regex:/^[A-Za-z0-9 -]{2,12}$/'],
            'message' => ['nullable', 'string', 'max:4000'],
            'consent' => ['nullable', 'boolean'],
            'source_id' => ['nullable', 'integer', Rule::exists('lead_sources', 'id')->where('workspace_id', app(CurrentWorkspace::class)->id())->where('active', true)],
            'owner_id' => ['nullable', Rule::exists('owners', 'id')->where('workspace_id', app(CurrentWorkspace::class)->id())->where('active', true)],
            'temperature' => ['nullable', Rule::in(Lead::TEMPERATURES)],
            'temperature_reason' => ['nullable', 'string', 'max:200', 'prohibited_unless:temperature,hot,warm,cold'],
        ];
    }

    public function messages(): array
    {
        return ['email.required_without' => 'Enter an email address or a phone number.', 'phone.required_without' => 'Enter an email address or a phone number.', 'temperature_reason.prohibited_unless' => 'Choose a temperature first, or leave the reason empty.', 'phone.regex' => __('Enter a phone number with digits, spaces and + ( ) - . only, for example +971 4 555 0188.'), 'postcode.regex' => __('Use letters, numbers, spaces and hyphens only, for example M14 5RT.')];
    }

    public function attributes(): array
    {
        return ['owner_id' => __('owner'), 'source_id' => __('source'), 'job_title' => __('job title')];
    }
}
