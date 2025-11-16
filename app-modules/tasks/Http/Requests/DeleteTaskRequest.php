<?php

namespace App\Modules\Tasks\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        $task = $this->route('task');

        // لو ما كان Model (صار string id)، رجع جيب الموديل
        if (! $task instanceof \App\Modules\Tasks\Models\Task) {
            $task = \App\Modules\Tasks\Models\Task::find($task);
        }

        return $task && $this->user()->id === $task->user_id;
    }


    public function rules(): array
    {
        return [];
    }
}
