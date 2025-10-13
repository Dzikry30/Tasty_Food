<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Galeri extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'galeris';

    protected $fillable = [
        'gambar',
    ];
}
