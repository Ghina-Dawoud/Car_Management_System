<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    
    public $table = 'notifications';
    public $timestamps = false;
    protected $primaryKey = "id";

    protected $fillable = [
        'title',
        'message',
        'payment',
        'rent_id',
        'fk_user_id',
    ];

    public function user()
    {
        return $this->belongsTo('App\Models\user', 'fk_user_id', 'id');
    }

}
