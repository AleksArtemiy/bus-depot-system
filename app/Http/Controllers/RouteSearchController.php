<?php

namespace App\Http\Controllers;

use App\Models\Route;
use Illuminate\Http\Request;

class RouteSearchController extends Controller{
    public function search(Request $request){
        $endpoint = $request->input('end_point');

        $query = Route::query();

        if ($endpoint){
            $query->where('end_point', 'ilike','%{$endpoint}')->whereHas('stops', function($q){
                $q->where('interval_peal','<',10);
            });
        }

        $routes = $query->with('stops')->get();
        $count = $routes->count();

        return view('search.routes', compact('routes','count', 'endpoint'));
    }
}
