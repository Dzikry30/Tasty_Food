<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kontak extends Model
{
     use HasFactory, SoftDeletes;

    protected $table = 'kontaks';

    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
    ];
}
