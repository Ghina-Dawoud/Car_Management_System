<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car_Image extends Model
{
    use HasFactory;
    public $table = 'cars_images';
    public $timestamps = false;
    protected $primaryKey = "id";
    
    protected $fillable = [
        'image',
        'fk_car_id',
    ];
    
    public function car()
    {
        return $this->belongsTo('App\Models\Car', 'fk_car_id', 'id');
    }
}
