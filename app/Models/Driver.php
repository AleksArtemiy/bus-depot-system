<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    //
    protected $table = 'drivers';
    public $timestamps = false;

    protected $fillable = [
        'last_name', 
        'first_name', 
        'license_number', 
        'experience', 
        'status'
    ];

    const STATUSES = [
        'свободен' => 'Свободен',
        'на линии' => 'На линии',
        'отпуск' => 'В отпуске',
        'больничный' => 'На больничном',
    ];

    public function trips(){
        return $this->hasMany(Trip::class, 'driver_id');
    }

    public function getFullNameAttribute(){
        return "{$this->last_name} {$this->first_name}";
    }

    public function scopeSearch($query, $search){
        return $query->where('last_name', 'ilike', "%{$search}%")
                    ->orWhere('first_name', 'ilike', "%{$search}%");
    }
}
