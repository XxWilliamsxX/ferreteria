<?php

namespace App\Http\Requests\Coins;

use App\Models\Coin;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateCoinRequest extends FormRequest
{
    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $data = [];

        foreach (['name', 'code', 'symbol'] as $field) {
            if (is_string($this->input($field))) {
                $data[$field] = trim($this->input($field));
            }
        }

        if (isset($data['code'])) {
            $data['code'] = Str::upper($data['code']);
        }

        if ($data !== []) {
            $this->merge($data);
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
        /** @var Coin $coin */
        $coin = $this->route('coin');

        return [
            'name' => ['sometimes', 'required', 'string', 'max:20', Rule::unique(Coin::class, 'name')->ignore($coin->id)],
            'code' => ['sometimes', 'required', 'string', 'max:5', Rule::unique(Coin::class, 'code')->ignore($coin->id)],
            'symbol' => ['sometimes', 'required', 'string', 'max:3', Rule::unique(Coin::class, 'symbol')->ignore($coin->id)],
        ];
    }
}
