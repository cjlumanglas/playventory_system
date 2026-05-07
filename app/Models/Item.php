<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'category_id',
        'type',
        'platform',
        'serial_number',
        'condition',
        'status',
        'replacement_cost',
        'description',
        'image',
        'borrow_count',
        'max_borrow_days',
        'late_fee_per_day',
        'notes',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function borrowRequests()
    {
        return $this->hasMany(BorrowRequest::class);
    }
}