<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RefreshDataRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',
        'requested_at',
        'started_at',
        'ended_at',
        'requested_by',
    ];

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }
}
