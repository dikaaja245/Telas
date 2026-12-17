<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'category_name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'specification' => 'nullable|string|max:255',
            'total_stock' => 'required|integer|min:1',
            'condition' => 'required|in:baik,rusak_ringan,rusak_berat',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'category_name' => trim((string) $this->input('category_name')),
            'brand' => trim((string) $this->input('brand')) ?: null,
            'specification' => trim((string) $this->input('specification')) ?: null,
        ]);
    }
}
