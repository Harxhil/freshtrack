<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'name',
        'expiry_date',
        'quantity',
        'status',
    ];

    /**
     * Relationship: Item belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
