<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BulkAgentFileUploadRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'file' => 'required|file|mimes:csv,xlsx|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Please upload a file.',
            'file.file' => 'The uploaded input must be a valid file.',
            'file.mimes' => 'Only CSV or Excel (xlsx) files are allowed.',
            'file.max' => 'The file size may not exceed 10MB.',
        ];
    }
}
