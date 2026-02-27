<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Item extends Model
{
    use HasFactory;

    protected $fillable = ['task_id', 'title', 'is_completed', 'priority'];
    protected $casts = ['is_completed' => 'boolean'];

    const PRIORITY_LOW = 'low';
    const PRIORITY_MEDIUM = 'medium';
    const PRIORITY_HIGH = 'high';

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    protected static function booted(): void
    {
        static::saved(function (Item $item) {
            // Always update task status when item is saved (checked or unchecked)
            $item->task->updateStatusBasedOnItems();
        });
        static::deleted(function (Item $item) {
            $item->task->updateStatusBasedOnItems();
        });
    }
}
