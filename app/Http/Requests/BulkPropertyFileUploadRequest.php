<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BulkPropertyFileUploadRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'file' => 'required|file|mimes:csv,txt,xlsx|max:10240',
        ];
    }

    public function messages()
    {
        return [
            'file.required' => 'Please upload a file.',
            'file.mimes' => 'Only CSV or TXT or XLSX files are allowed.',
            'file.max' => 'The file size must not exceed 10MB.',
        ];
    }
}

