<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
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
                $taskId 
                    ? "unique:tasks,title,{$taskId}" 
                    : 'unique:tasks,title'
            ],
            'description' => 'nullable|string',
            'status' => 'nullable|in:pending,inProgress,done',
        ];
    }
}
