<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255',
            'phone' => 'nullable|string|max:20',
            'issue_type' => 'sometimes|string|max:255',
            'message' => 'sometimes|string|max:5000',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.string' => 'الاسم يجب أن يكون نصاً',
            'name.max' => 'الاسم لا يمكن أن يتجاوز 255 حرف',
            'email.email' => 'البريد الإلكتروني يجب أن يكون صيغة بريد صحيحة',
            'email.max' => 'البريد الإلكتروني لا يمكن أن يتجاوز 255 حرف',
            'phone.string' => 'رقم الهاتف يجب أن يكون نصاً',
            'phone.max' => 'رقم الهاتف لا يمكن أن يتجاوز 20 حرف',
            'issue_type.string' => 'نوع المشكلة يجب أن يكون نصاً',
            'issue_type.max' => 'نوع المشكلة لا يمكن أن تتجاوز 255 حرف',
            'message.string' => 'الرسالة يجب أن تكون نصاً',
            'message.max' => 'الرسالة لا يمكن أن تتجاوز 5000 حرف',
        ];
    }
}
