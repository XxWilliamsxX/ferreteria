<?php

namespace App\Http\Requests\Configuration;

use App\Models\Configuration;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateConfigurationRequest extends FormRequest
{
    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('name_store'))) {
            $this->merge(['name_store' => trim($this->input('name_store'))]);
        }
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('manage-configuration') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $configurationId = Configuration::query()->oldest('id')->first()?->id;

        return [
            'name_store' => [
                'required',
                'string',
                'max:50',
                Rule::unique(Configuration::class, 'name_store')->ignore($configurationId),
            ],
            'color_primary' => ['required', 'string', 'size:7', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'color_secondary' => ['required', 'string', 'size:7', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'color_primary_dark' => ['required', 'string', 'size:7', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'color_secondary_dark' => ['required', 'string', 'size:7', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ];
    }
}
