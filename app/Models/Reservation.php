<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    public $table = 'reservations';
    public $timestamps = true;
    protected $primaryKey = "id";
    
    protected $fillable = [
        'state',
        'receive_date',
        'delivery_date',
        'delivery_location',
        'fk_user_id',
        'fk_car_id',
        'fk_employee_id',
        'file',
        'note',
        'license_image',
        'driver_name',
        'flight_ticket_or_passport_image',
    ];

    public function contract()
    {
        return $this->hasOne('App\Models\Contract', 'fk_reservation_id', 'id');
    }
    public function reservations_additionals(){
        return $this->hasMany('App\Models\Reservation_Additional', 'fk_reservation_id', 'id');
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
}
