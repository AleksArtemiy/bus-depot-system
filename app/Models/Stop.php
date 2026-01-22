<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stop extends Model
{
    protected $table = 'stops';
    public $timestamps = 'false';
    protected $fillable = ['name'];

    // Связь с маршрутами: одна остановка может быть в разных маршрутах
    public function routes()
    {
        return $this->belongsToMany(Route::class, 'route_stops', 'stop_id', 'route_id')
                    ->withPivot('stop_order', 'interval_peak', 'interval_off_peak');
    }
}
