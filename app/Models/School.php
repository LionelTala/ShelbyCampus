<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $fillable = [
        'name',
        'logo',
        'primary_color',
        'secondary_color',
        'footer_text',
        'phone',
        'email',
        'address',
        'sync_url',
    ];

    protected $casts = [
        'primary_color' => 'string',
        'secondary_color' => 'string',
    ];

}
