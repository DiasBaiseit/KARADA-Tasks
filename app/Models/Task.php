<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title','description','status','priority','due_date','karada_project'
    ];

    protected static function booted()
    {
        static::creating(function (Task $task) {
            $task->karada_test_label = 'KARADA_FULLSTACK_TEST';
            $task->importance_score = $task->priority * 20;
        });

        static::updating(function (Task $task) {
            if ($task->isDirty('priority')) {
                $task->importance_score = $task->priority * 20;
            }
            $task->karada_test_label = $task->getOriginal('karada_test_label');
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

}
