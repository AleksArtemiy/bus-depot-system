<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    protected $table = 'trips';
    public $timestamps = false;
    
    protected $fillable = [
        'route_id', 
        'driver_id', 
        'bus_id', 
        'trip_date', 
        'status'
    ];
    
    protected $casts = [
        'trip_date' => 'date',
    ];
    
    const STATUSES = [
        'запланирован' => 'Запланирован',
        'в процессе' => 'В процессе',
        'завершен' => 'Завершен',
        'отменен' => 'Отменен',
    ];
    
    public function route()
    {
        return $this->belongsTo(Route::class, 'route_id');
    }
    
    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }
    
    public function bus()
    {
        return $this->belongsTo(Bus::class, 'bus_id');
    }
    
    // Скоуп для сегодняшних рейсов
    public function scopeToday($query)
    {
        return $query->where('trip_date', today());
    }
    
    // Скоуп для поиска по дате
    public function scopeByDate($query, $date)
    {
        return $query->where('trip_date', $date);
    }
}