<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rent extends Model
{
    use HasFactory;

    public $table = 'rents';
    public $timestamps = true;
    protected $primaryKey = "id";
    
    protected $fillable = [
        'fk_user_id',
        'fk_car_id',
        'fk_employee_id',
        'state',
        'receive_date',
        'delivery_date',
        'file',
        'note',
        'license_image',
        'driver_name',
    ];

    public function rent_additionals()
    {
        return $this->hasMany('App\Models\Rent_Additional', 'fk_rent_id', 'id'); 
    }
    public function contract()
    {
        return $this->hasOne('App\Models\Contract', 'fk_rent_id', 'id');//Phone::class);
    }
    public function car()
    {
        return $this->belongsTo('App\Models\Car', 'fk_car_id', 'id');//Car::class);
    }
    public function user()
    {
        return $this->belongsTo('App\Models\User', 'fk_user_id', 'id');//User::class);
    }
    public function employee()
    {
        return $this->belongsTo('App\Models\Employee', 'fk_employee_id', 'id');//User::class);
    }

    public function calcAdditionalsFee(){

        $fee = 0;
        foreach ($this->rent_additionals as $key => $value) {
            $fee+=$value->additional->price;
        }
        return $fee;

    }
}
