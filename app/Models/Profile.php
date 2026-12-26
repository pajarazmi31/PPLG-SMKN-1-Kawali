<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $table = 'profiles';

    protected $fillable = [
        'about',
        'hero_image',
        'vision',
        'mission',
        'goal',
        'head_name',
        'head_title',
        'head_photo',
        'head_message',
        'prospects_title',
        'prospects_subtitle',
        'staff_title',
        'staff_subtitle',
        'facility_title',
        'facility_subtitle',
        'histories',
        'facilities',
    ];

    protected $casts = [
        'histories'  => 'array',
        'facilities' => 'array',
    ];
}