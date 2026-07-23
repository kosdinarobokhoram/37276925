<?php

namespace Modules\Advertisements\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAdvertisementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'sale_price' => 'sometimes|required|numeric',
            'visibility' => 'sometimes|required|string|in:Public,Private,Hidden',
            'priority' => 'sometimes|required|integer',
        ];
    }
}
