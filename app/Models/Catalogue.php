<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catalogue extends Model
{
    protected $fillable = [
        'name_ar',
        'name_en',
        'descreption',
        'rate',
    ];
}
