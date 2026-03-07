<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $taskId = $this->route('task')?->id;
        
        return [
            'title' => [
                'required',
                'string',
                'max:255',
                "unique:tasks,title,{$taskId}"
            ],
            'description' => 'nullable|string',
            'status' => 'nullable|in:pending,inProgress,done',
        ];
    }
}
