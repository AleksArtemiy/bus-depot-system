<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    //
    protected $table = 'brands';
    public $timestamps = false;

    protected $fillable = ['name'];

    public function models(){
        return $this->hasMany(BusModel::class, 'brand_id');
    }
}
