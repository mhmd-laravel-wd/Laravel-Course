<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Table2 extends Model
{

    public function table1s()
    {
        return
            $this->belongsToMany(Table1::class, 'table1_table2s')
            ->withPivot('id');
    }
}
