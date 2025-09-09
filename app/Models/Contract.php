<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    use HasFactory;

    public $table = 'contracts';
    public $timestamps = false;
    protected $primaryKey = "id";
    
    protected $fillable = [
        'end_date',
        'daily_limit',
        'write_date',
        'receive_date',
        'delivery_date',
        'delivery_odometer',
        'receive_odometer',
        'additional_hour_fee',
        'additional_consumption_fee',
        'state',
        'type',
        'note',
        'fk_rent_id',
        'fk_reservation_id',
        'fk_car_id',
        'fk_receive_emp_id',
        'fk_delivery_emp_id',
        'fk_create_emp_id',
        'fk_modify_emp_id',
        'fk_driver_id',
        'fk_user_id',
    ];
    
    public function contract_additionals()
    {
        return $this->hasMany('App\Models\Contract_Additional', 'fk_contract_id', 'id'); 
    }
    public function rent()
    {
        return $this->belongsTo('App\Models\Rent', 'fk_rent_id', 'id');
    }
    public function reservation()
    {
        return $this->belongsTo('App\Models\Reservation', 'fk_reservation_id', 'id');
    }
    public function car()
    {
        return $this->belongsTo('App\Models\Car', 'fk_car_id', 'id');//Car::class);
    }
    public function receive_emp()
    {
        return $this->belongsTo('App\Models\Employee', 'fk_receive_emp_id', 'id');
    }
    public function delivery_emp()
    {
        return $this->belongsTo('App\Models\Employee', 'fk_delivery_emp_id', 'id');
    }
    public function create_emp()
    {
        return $this->belongsTo('App\Models\Employee', 'fk_create_emp_id', 'id');
    }
    public function modify_emp()
    {
        return $this->belongsTo('App\Models\Employee', 'fk_modify_emp_id', 'id');
    }
    public function user()
    {
        return $this->belongsTo('App\Models\User', 'fk_user_id', 'id');
    }
    public function driver()
    {
        return $this->belongsTo('App\Models\Driver', 'fk_driver_id', 'id');
    }

    public function getAdditionals(){
        $additionals = ($this->fk_rent_id ? $this->rent->rent_additionals : ($this->fk_reservation_id ? $this->reservation->reservations_additionals : $this->contract_additionals));
        $adds = [];
        foreach ($additionals as $key => $value) {
            $adds[] = 
            [
                "name" => $value->additional->name,
                "price" => $value->additional->price,
            ];
        }
        return $adds;

    }

    public function getAdditionalFees()
    {
        $price = 0;
        // if($this->fk_rent_id){
        //     $rent_additionals = $this->rent()->rent_additionals();
        //     foreach ($rent_additionals as $key => $value) {
        //         $price += $value->additional->price;
        //     }
        // }
        // if($this->fk_reservation_id){
        //     $reservations_additionals = $this->reservation()->reservations_additionals();
        //     foreach ($reservations_additionals as $key => $value) {
        //         $price += $value->additional->price;
        //     }
        // }
        // if($this->contract_additionals){
        //     $contract_additionals = $this->contract_additionals();
        //     foreach ($contract_additionals as $key => $value) {
        //         $price += $value->additional->price;
        //     }
        // }
        $additionals = ($this->fk_rent_id?$this->rent->rent_additionals:($this->fk_reservation_id?$this->reservation->reservations_additionals:$this->contract_additionals));
        foreach ($additionals as $key => $value) {
            $price += $value->additional->price;
        }
        return $price;
    }

}
