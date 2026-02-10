<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\JobApplication;

class Recruiter extends Model
{
    protected $fillable = ['name', 'agency_name'];

    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class);
    }
}
