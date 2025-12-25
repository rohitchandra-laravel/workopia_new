<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJobRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'salary' => 'required|integer',
            'tags' => 'nullable|string',
            'job_type' => 'required|string',
            'remote' => 'required|boolean',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zipcode' => 'nullable|string',
            'company_name' => 'required|string',
            'company_description' => 'nullable|string',
            'company_website' => 'nullable|url',
            'contact_phone' => 'nullable|string',
            'contact_email' => 'required|email',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Job title is required.',
            'title.string' => 'Job title must be a valid text.',
            'title.max' => 'Job title may not be greater than 255 characters.',

            'description.required' => 'Job description is required.',
            'description.string' => 'Job description must be valid text.',

            'salary.required' => 'Salary is required.',
            'salary.integer' => 'Salary must be a whole number.',

            'tags.string' => 'Tags must be a comma separated text.',

            'job_type.required' => 'Please select a job type.',
            'job_type.string' => 'Job type must be valid.',

            'remote.required' => 'Please specify if the job is remote.',
            'remote.in' => 'Remote field must be either Yes or No.',

            'requirements.string' => 'Requirements must be valid text.',
            'benefits.string' => 'Benefits must be valid text.',

            'address.string' => 'Address must be valid text.',

            'city.required' => 'City is required.',
            'city.string' => 'City must be valid text.',

            'state.required' => 'State is required.',
            'state.string' => 'State must be valid text.',

            'zipcode.string' => 'ZIP code must be valid.',

            'company_name.required' => 'Company name is required.',
            'company_name.string' => 'Company name must be valid text.',

            'company_description.string' => 'Company description must be valid text.',

            'company_website.url' => 'Please enter a valid company website URL.',

            'contact_phone.string' => 'Contact phone must be valid.',

            'contact_email.required' => 'Contact email is required.',
            'contact_email.email' => 'Please enter a valid contact email address.',

            'company_logo.image' => 'Company logo must be an image file.',
            'company_logo.mimes' => 'Company logo must be a JPEG or PNG image.',
            'company_logo.max' => 'Company logo size may not be greater than 2MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Remote: string -> boolean
        $this->merge([
            'remote' => filter_var($this->remote, FILTER_VALIDATE_BOOLEAN),
        ]);
    }


}
