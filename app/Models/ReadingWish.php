<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReadingWish extends Model
{
    protected $table = 'reading_wishes';

    protected $fillable = ['book', 'suggested_by', 'want', 'note'];

    protected $casts = [];
}
