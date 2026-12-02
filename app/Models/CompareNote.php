<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompareNote extends Model
{
    protected $table = 'compare_notes';

    protected $fillable = ['theme_name', 'first_tradition', 'second_tradition', 'studied_on', 'checked', 'source_pair', 'finding'];

    protected $casts = ['studied_on' => 'date', 'checked' => 'boolean'];
}
