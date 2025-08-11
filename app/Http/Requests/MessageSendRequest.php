<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MessageSendRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'content' => 'required_without:attachment|string|max:1000',
            'attachment' => 'nullable|file|max:5120|mimes:pdf,doc,docx,txt,jpg,jpeg,png,webp|mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/plain,image/jpeg,image/png,image/webp'
        ];

        // Add receiver_id validation for admin messages
        if (request()->is('admin/*')) {
            $rules['receiver_id'] = 'required|exists:users,id';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'content.required_without' => 'Message content is required when no attachment is provided.',
            'content.max' => 'Message content cannot exceed 1000 characters.',
            'receiver_id.required' => 'Message recipient is required.',
            'receiver_id.exists' => 'Selected recipient does not exist.',
            'attachment.file' => 'Attachment must be a valid file.',
            'attachment.max' => 'Attachment size cannot exceed 5MB.',
            'attachment.mimes' => 'Attachment must be a PDF, Word document, text file, or image (JPG, PNG, WebP).',
            'attachment.mimetypes' => 'Invalid file type. Only PDF, Word documents, text files, and images are allowed.'
        ];
    }
}
