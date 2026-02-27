<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255|unique:tasks,title,' . $this->route('task')->id,
            'description' => 'nullable|string',
            'status' => [
                'sometimes',
                Rule::in(['pending', 'inProgress', 'done']),
                function ($attribute, $value, $fail) {
                    if ($value === 'done' && !$this->route('task')->canBeMarkedAsDone()) {
                        $fail('No se puede marcar como completada si tiene items incompletos.');
                    }
                },
            ],
        ];
    }
}
