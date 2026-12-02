<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomReport extends Model
{
    protected $table = 'custom_reports';

    protected $fillable = ['name', 'filter', 'audience', 'saved'];

    protected $casts = ['saved' => 'boolean'];
}
