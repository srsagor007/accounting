<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->user()->can('user-update');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string',
            'email' => 'string|nullable|email',
            'gender' => 'integer',
            'dob' => 'date_format:d-m-Y|nullable',
            'blood_group' => 'integer|nullable',
            'address' => 'nullable|string',
            'branch_id' => 'required|string',
            'phone' => 'string|string|size:11',
            'photo' => 'mimes:png,jpg,jpeg|max:2048|nullable',
            'permanent_address' => 'nullable',
            'national_id' => 'nullable|string',
            'father_name' => 'nullable|string',
            'mother_name' => 'nullable|string',
            'joiningr_reference_no' => 'nullable|string',
            'joining_date' => 'date_format:d-m-Y|nullable',
            'last_educational_qual' => 'nullable',
            'user_type_id' => 'integer|nullable',
            'other_roles_id' => 'array',
            'employment_type' => 'integer|nullable',
            'login_ip'=>'nullable',
            'employee_designation' => 'nullable|string'
        ];
    }
}
