<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Additional extends Model
{
    use HasFactory;

    public $table = 'additionals';
    public $timestamps = false;
    protected $primaryKey = "id";

    protected $fillable = [
        'name',
        'price',
    ];

    public function contract_additionals(){
        return $this->hasMany('App\Models\Contract_Additional', 'fk_additional_id', 'id'); 
    }
    public function rent_additionals(){
        return $this->hasMany('App\Models\Rent_Additional', 'fk_additional_id', 'id'); 
    }
    public function reservations_additionals(){
        return $this->hasMany('App\Models\Reservation_Additional', 'fk_additional_id', 'id');
    }

}
