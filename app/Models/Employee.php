<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Employee extends Authenticatable
{
    use HasFactory,HasApiTokens,SoftDeletes;

    public $table = 'employees';
    public $timestamps = false;
    protected $primaryKey = "id";
    
    protected $guard = 'employee';
    protected $fillable = [
        'type',
        'name',
        'gender',
        'password',
        'mobile_number',
        'national_identity_number',
        'employment_date',
        'employment_termination_date',
    ];
    
    public function receive_emp_contracts(){
        return $this->hasMany('App\Models\Contract', 'fk_receive_emp_id', 'id');
    }
    public function delivery_emp_contracts(){
        return $this->hasMany('App\Models\Contract', 'fk_delivery_emp_id', 'id');
    }
    public function create_emp_contracts(){
        return $this->hasMany('App\Models\Contract', 'fk_create_emp_id', 'id');
    }
    public function modify_emp_contracts(){
        return $this->hasMany('App\Models\Contract', 'fk_modify_emp_id', 'id');
    }
    public function reservation_emp(){
        return $this->hasMany('App\Models\Reservation', 'fk_employee_id', 'id');
    }
    public function rent_emp(){
        return $this->hasMany('App\Models\Rent', 'fk_employee_id', 'id');
    }
    protected $hidden = [
        'remember_token','password'
    ];

}
