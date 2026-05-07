<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowRequest extends Model
{
    protected $fillable = [
        'user_id',
        'item_id',
        'approved_by',
        'status',
        'due_date',
        'returned_at',
        'condition_before',
        'condition_after',
        'rejection_reason',
        'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
        'returned_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function penalties()
    {
        return $this->hasMany(Penalty::class);
    }
}