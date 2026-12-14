<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:254'],
            'visit_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.now('Asia/Kolkata')->toDateString()],
            'purpose' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['visit_date.after_or_equal' => 'Please choose today or a later date.'];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['name' => 'full name', 'email' => 'email address', 'visit_date' => 'preferred date', 'purpose' => 'purpose of your visit'];
    }

    // Bring a failed submission back to the form rather than the top of the page.
    protected function getRedirectUrl(): string
    {
        return route('public.contact').'#visit';
    }
}
