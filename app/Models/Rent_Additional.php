<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rent_Additional extends Model
{
    use HasFactory;
    
    public $table = 'rent_additionals';
    public $timestamps = false;
    protected $primaryKey = "id";

    protected $fillable = [
        'fk_additional_id',
        'fk_rent_id',
    ];

    public function rent()
    {
        return $this->belongsTo('App\Models\Rent', 'fk_rent_id', 'id');
    }
    public function additional()
    {
        return $this->belongsTo('App\Models\Additional', 'fk_additional_id', 'id');
    }
}
