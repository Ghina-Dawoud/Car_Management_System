<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contract_Additional extends Model
{
    use HasFactory;
    
    public $table = 'contract_additionals';
    public $timestamps = false;
    protected $primaryKey = "id";

    protected $fillable = [
        'fk_additional_id',
        'fk_contract_id',
    ];

    public function contract()
    {
        return $this->belongsTo('App\Models\Contract', 'fk_contract_id', 'id');
    }
    public function additional()
    {
        return $this->belongsTo('App\Models\Additional', 'fk_additional_id', 'id');
    }
}
