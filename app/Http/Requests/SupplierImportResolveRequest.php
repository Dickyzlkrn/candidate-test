<?php

namespace App\Http\Requests;

use App\Enums\ConflictResolution;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SupplierImportResolveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'preview_key' => ['required', 'string'],
            'resolutions' => ['required', 'array'],
            'resolutions.*' => ['required', 'string', Rule::in(ConflictResolution::values())],
        ];
    }
}
