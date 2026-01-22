<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusModel extends Model
{
    protected $table = 'models'; 
    public $timestamps = false;
    protected $fillable = ['brand_id', 'name', 'capacity', 'fuel_type'];

    /**
     * Обратная связь: Модель принадлежит Бренду (Марке)
     * brand_id — это внешний ключ в таблице models
     */
    public function brand(){
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    /**
     * Прямая связь: У одной модели может быть много физических автобусов
     * model_id — это внешний ключ в таблице buses
     */
    public function buses(){
        return $this->hasMany(Bus::class, 'model_id');
    }
}