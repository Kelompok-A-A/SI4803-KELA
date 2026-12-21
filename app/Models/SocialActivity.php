<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'actor_name',
        'activity_type',
        'description',
        'social_structure_category',
        'latitude',
        'longitude',
        'activity_timestamp',
    ];
}