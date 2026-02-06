<?php

namespace App\Observers;

use App\Models\Task;
use Ramsey\Uuid\Uuid;

class TaskObserver
{
    public function creating(Task $task): void
    {
        if (! $task->hasAttribute(key: 'uuid')) {
            $task->setAttribute(
                key: 'uuid',
                value: Uuid::uuid4()->toString(),
            );
        }
    }
}
