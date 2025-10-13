<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AboutSection extends Model
{
    use HasFactory;

    protected $table = 'about_sections';


    protected $fillable = [
        'type',
        'judul',
        'isi',
        'gambar_1',
        'gambar_2',
    ];
}
