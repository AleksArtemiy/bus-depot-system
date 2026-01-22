<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    protected $table = 'routes';
    public $timestamps = false;
    
    // Добавляем поля из ТЗ в разрешенные
    protected $fillable = [
        'number', 
        'depot_id', 
        'start_point',    // Начальный пункт
        'end_point',      // Конечный пункт
        'avg_time_peak',  // Среднее время (пик)
        'avg_time_normal' // Среднее время (обычное)
    ];

    // Связь с автопарком
    public function depot()
    {
        return $this->belongsTo(Depot::class, 'depot_id');
    }

    // Связь с остановками (Многие-ко-многим)
    // Эта связь позволит нам выводить "Описание маршрута" (промежуточные остановки)
    public function stops()
    {
        return $this->belongsToMany(Stop::class, 'route_stops', 'route_id', 'stop_id')
                    ->withPivot('stop_order', 'interval_peak', 'interval_off_peak')
                    ->orderBy('pivot_stop_order');
    }
}