<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    use HasFactory;
        protected $guarded=[];
        protected $casts = [
        'interests' => 'array',
        'collaboration_types' => 'array',
        'wants_more_info' => 'boolean',
    ];

}
