<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User_Reminder extends Model
{
    use HasFactory;
    // test
    public $table = 'users_reminders';
    public $timestamps = false;
    protected $primaryKey = "id";
    
    protected $fillable = [
        'fk_user_id',
        'fk_car_id',
    ];

    public function car()
    {
        return $this->belongsTo('App\Models\Car', 'fk_car_id', 'id');//Car::class);
    }
    public function user()
    {
        return $this->belongsTo('App\Models\User', 'fk_user_id', 'id');//User::class);
    }

}
