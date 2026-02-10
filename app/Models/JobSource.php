<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobSource extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'url', 'is_active', 'selectors'];

    protected $casts = [
        'is_active' => 'boolean',
        'selectors' => 'array',
    ];
}
