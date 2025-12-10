<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'original_filename',
        'path',
        'thumbnail_path',
        'ext',
        'size',
        'mtime',
        'category',
        'user_id',
    ];
}
