<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'company',
        'company_id',
        'recruiter_id',
        'work_type',
        'description',
        'url',
        'status',
        'salary',
        'location',
        'remote_policy',
        'skills_matched',
        'applied_at',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'skills_matched' => 'array',
        'applied_at' => 'datetime',
    ];

    public function companyRelation()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function recruiter()
    {
        return $this->belongsTo(Recruiter::class);
    }
}
