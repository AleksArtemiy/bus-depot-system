<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Depot extends Model
{
    //
    protected $table = 'depots';
    public $timestamps = false;
    
    protected $fillable = ['name', 'address'];

    public function buses(){
        return $this->hasMany(Bus::class, 'depot_id');
    }
    
    public function routes(){
        return $this->hasMany(Route::class, 'depot_id');
    }
}
