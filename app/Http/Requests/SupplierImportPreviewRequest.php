<?php

namespace App\Http\Requests;

use App\Enums\ImportStrategy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SupplierImportPreviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'import_file' => ['required', 'file', 'max:4096'],
            'strategy' => ['required', 'string', Rule::in(ImportStrategy::values())],
        ];
    }
}
