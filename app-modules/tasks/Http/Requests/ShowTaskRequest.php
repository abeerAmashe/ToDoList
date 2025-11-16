<?php

namespace App\Modules\Tasks\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShowTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        $task = $this->route('task');
        return $task && $this->user()->id === $task->user_id;
    }

    public function rules(): array
    {
        return [];
    }
}