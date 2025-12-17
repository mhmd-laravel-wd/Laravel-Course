<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Table1 extends Model
{
    public function table2s(){
        return
        $this->belongsToMany(Table2::class,'table1_table2s')
        ->withPivot('id');
    }
}
