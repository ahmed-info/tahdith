<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Socialmedia extends Model
{
    /** @use HasFactory<\Database\Factories\SocialmediaFactory> */
    use HasFactory;
    protected $table = 'socialmedia';
    protected $fillable = [
        'facebook',
        'x',
        'instagram',
        'telegram',
        'tiktok',
        'whatsapp',
        'youtube',
        'email',
    ];
}
