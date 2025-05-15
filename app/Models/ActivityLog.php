<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'description',
        'logged_at',
    ];

    protected $casts = [
        'id' => 'string',
        'logged_at' => 'datetime',
    ];
}
