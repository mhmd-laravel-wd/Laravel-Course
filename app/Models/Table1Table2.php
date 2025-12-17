<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Table1Table2 extends Model
{

     protected $table='table1_table2s';
    protected $fillable = [
        'table1_id',
        'table2_id'
    ];



    public function table1s()
    {
        return $this->hasMany(Table1::class, 'table1_id');
    }
    public function table2s()
    {
        return $this->hasMany(Table2::class, 'table2_id');
    }
}
