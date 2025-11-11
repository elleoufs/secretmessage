<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecretLetter extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'image',
        'date',
        'password',
        'is_unlocked'
    ];

    protected $casts = [
        'date' => 'date',
        'is_unlocked' => 'boolean'
    ];
}