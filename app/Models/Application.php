<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = ['job_listing_id','applied_date','notes','status'];

    public function jobListing()
    {
        return $this->belongsTo(JobListing::class);
    }
}
