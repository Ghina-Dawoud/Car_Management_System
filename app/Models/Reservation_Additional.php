<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation_Additional extends Model
{
    use HasFactory;
    
    public $table = 'reservation_additionals';
    public $timestamps = false;
    protected $primaryKey = "id";

    protected $fillable = [
        'fk_additional_id',
        'fk_reservation_id',
    ];
    
    public function reservation()
    {
        return $this->belongsTo('App\Models\Reservation', 'fk_reservation_id', 'id');
    }
    public function additional()
    {
        return $this->belongsTo('App\Models\Additional', 'fk_additional_id', 'id');
    }
}
