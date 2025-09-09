<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;
    
    public $table = 'drivers';
    public $timestamps = false;
    protected $primaryKey = "id";
    
    protected $fillable = [
        'name',
        'driving_license_number',
        'license_expiry_date',
    ];
    
    public function contracts(){
        return $this->hasMany('App\Models\Contract', 'fk_driver_id', 'id');
    }
}
