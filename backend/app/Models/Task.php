<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'status'];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    const STATUS_PENDING = 'pending';
    const STATUS_IN_PROGRESS = 'inProgress';
    const STATUS_DONE = 'done';

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function canBeMarkedAsDone(): bool
    {
        if ($this->items()->count() === 0) {
            return true;
        }
        return $this->items()->where('is_completed', false)->count() === 0;
    }

    public function updateStatusBasedOnItems(): void
    {
        $totalItems = $this->items()->count();
        $completedItems = $this->items()->where('is_completed', true)->count();

        // No items or none completed → pending
        if ($completedItems === 0) {
            $newStatus = self::STATUS_PENDING;
        }
        // All items completed → done
        elseif ($completedItems === $totalItems) {
            $newStatus = self::STATUS_DONE;
        }
        // Some items completed → inProgress
        else {
            $newStatus = self::STATUS_IN_PROGRESS;
        }

        if ($this->status !== $newStatus) {
            $this->update(['status' => $newStatus]);
        }
    }
}
