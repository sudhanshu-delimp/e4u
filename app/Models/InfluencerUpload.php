<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InfluencerUpload extends Model
{
    use HasFactory;
    protected $table="influencer_uploads";
     protected $fillable = [
        'description',
        'year',
        'platform',
        'logo',
    ];
}
