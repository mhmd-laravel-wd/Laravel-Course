<?php

namespace App\Models;

use Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{

    // protected $table = 'posts';

    protected $fillable = [
        'descreption',
        'image',
        'title',
        'video'
    ];

    // protected $guarded = [];


    public function getImageAttribute()
    {

        return $this->attributes['image'] ? url(Storage::url($this->attributes['image'])) : $this->attributes['image'];
    }


    public function getVideoAttribute()
    {
        return $this->attributes['video'] ? url(Storage::url($this->attributes['video'])) : $this->attributes['video'];
    }
}
