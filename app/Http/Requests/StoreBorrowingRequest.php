<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBorrowingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && ! in_array(auth()->user()->role, ['admin', 'kajur']);
    }

    public function rules(): array
    {
        return [
            'asset_id' => 'required|exists:assets,id',
            'quantity' => 'required|integer|min:1',
            'borrow_date' => 'required|date|after_or_equal:today',
            'return_plan_date' => 'required|date|after_or_equal:borrow_date',
            'purpose' => 'required|string|max:500',
            'handover_photo' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        ];
    }
}
