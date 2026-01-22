<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    //
    protected $table = 'buses';
    public $timestamps = false;
    

    protected $fillable = ['model_id', 'depot_id', 'plate_number', 'status'];

    const STATUSES = [
        'в парке' => 'В парке',
        'на линии' => 'На линии',
        'в ремонте' => 'В ремонте',
        'техобслуживание' => 'Техобслуживание',
    ];

    public function model(){
        return $this->belongsTo(BusModel::class, 'model_id');
    }

    public function depot(){
        return $this->belongsTo(Depot::class, 'depot_id');
    }
    
    public function trips(){
        return $this->hasMany(Trip::class, 'bus_id');
    }

    public function scopeByStatus($query, $status){
        return $query->where('status', $status);
    }

    public function scopeSearch($query, $search){
        return $query->where('plate_number', 'ilike', "%{$search}%");
    }
}
