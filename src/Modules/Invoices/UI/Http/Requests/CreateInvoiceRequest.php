<?php

namespace Modules\Invoices\UI\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'lines' => 'required|array',
            'lines.*.product_name' => 'required|string|max:255',
            'lines.*.quantity' => 'required|int|min:1',
            'lines.*.unit_price' => 'required|numeric|min:0',
        ];
    }
}
