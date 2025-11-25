<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => 'required|exists:students,student_id',
            'admin_id' => 'required|exists:admins,admin_id',
            'request_reason' => 'required|string',
            'status' => 'nullable|in:Pending,Approved,Rejected',
        ];
    }
}
