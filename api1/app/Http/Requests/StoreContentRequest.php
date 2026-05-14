<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreContentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; /// za da mine endpointa bez auth
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
    return [
        'domain_id' => ['required', 'exists:domains,id'],
        'user_id' => ['required', 'integer'],
        'title' => ['required', 'string', 'max:255'],
        'content' => ['required', 'string'],
    ];
    }
}
