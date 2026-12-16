<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CenterEmailHostingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function rules(): array
  {
    return [
      'contact_pref' => ['required', 'array', 'min:1'],
      'contact_pref.*' => ['required', 'in:email,mobile'],
      'email' => ['required', 'email', 'max:255'],
      'business_name' => ['required', 'max:255'],
      'p_contact' => ['required', 'max:255'],
      'term_condition' => ['required', 'accepted'],
      'auth' => ['required', 'accepted'],
      'mobile' => ['required', 'string', 'max:20',],
      'comments' => ['nullable',   'string', 'max:2000',],
     
    ];
  }

  public function messages(): array
  {
    return [
      'contact_pref.required' => 'Please select at least one contact preference.',
      'business_name.required' => 'Business name is required.',
      'email.required' => 'Email address is required.',
      'email.email' => 'Please enter a valid email address.',
      'mobile.required' => 'Mobile number is required.',
      'term_condition.required' => 'Please accept the terms and conditions.',
      'auth.required' => 'Please accept the payment authorization terms to proceed with the payment.',
    ];
  }
}
