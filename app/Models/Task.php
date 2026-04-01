<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'due_date',
        'priority',
        'status',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public const STATUS_TRANSITIONS = [
        'pending'     => 'in_progress',
        'in_progress' => 'done',
        'done'        => null,
    ];

    public function canTransitionTo(string $newStatus): bool
    {
        return self::STATUS_TRANSITIONS[$this->status] === $newStatus;
    }

    public function nextStatus(): ?string
    {
        return self::STATUS_TRANSITIONS[$this->status];
    }

    public function isDeletable(): bool
    {
        return $this->status === 'done';
    }
}