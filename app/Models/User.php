<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable 
{
    use HasApiTokens, HasFactory, Notifiable
   // ,SoftDeletes
    ;

    public $table = 'users';
    public $timestamps = false;
    protected $primaryKey = "id";
    protected $guard = 'user';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'email',
        'address',
        'category',
        'password',
        'gender',
        'rate',
        'full_name',
        'birth_date',
        'father_name',
        'mother_name',
        'phone_number',
        'mobile_number',
        'license_expiry_date',
        'driving_license_number',
        'national_identity_number',
        'type',
        'fcm_token'
      
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'remember_token','password'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'birth_date' => 'datetime:Y-m-d ',
    ];

   
    //relations
    public function notifications(){
        return $this->hasMany('App\Models\Notification', 'fk_user_id', 'id'); ///User_Reminder::class);
    }
    public function user_reminders(){
        return $this->hasMany('App\Models\User_Reminder', 'fk_user_id', 'id'); ///User_Reminder::class);
    }
    public function reservations(){
        return $this->hasMany('App\Models\Reservation', 'fk_user_id', 'id');
    }
    public function rents(){
        return $this->hasMany('App\Models\Rent', 'fk_user_id', 'id');
    }
    public function contracts(){
        return $this->hasMany('App\Models\Contract', 'fk_user_id', 'id');
    }
    public function getCars(){
        $cars = [];
        foreach ($this->rents()->where('delivery_date', '>=', now()) as $rent) {
            $cars[] = $rent->car; 
        }
        return $cars;
    }
    public function calcOpenContracts(){ // get the number of user's currently open contracts
        return $this->contracts->where('state',1)->count();
    }
}
