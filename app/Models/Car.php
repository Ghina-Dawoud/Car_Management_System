<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Car extends Model
{
    use HasFactory,SoftDeletes;
    
    public $table = 'cars';
    // public $timestamps = false;
    protected $primaryKey = "id";
    
    protected $fillable = [
        'key',
        'note',
        'guarantee_fee',
        'daily_fee',
        'type',
        'color',
        'class',
        'model',
        'owner',
        'fuel_Type',
        'vehicle_code',
        'plate_number',
        'seats_number',
        'engine_number',
        // 'introduction_year',
        'manufacture_year',
        'need_maintenance',
        'check_date',
        'chaseh_number',
        'insurance_contract_number',
        'insurance_contract_write_date',
        'insurance_company_name',
        'automatic',
        'navigation_system',
        'sunroof',
        'four_wheel_drive',
        'description',
        'image'
    ];
    protected $casts = [
        'automatic' => 'bool',
        'sunroof' => 'bool',
        'four_wheel_drive' => 'bool',
        'navigation_system' => 'bool',
        'need_maintenance' => 'bool',
    ];

    public function user_reminders(){
        return $this->hasMany('App\Models\User_Reminder', 'fk_car_id', 'id');
    }
    public function reservations(){
        return $this->hasMany('App\Models\Reservation', 'fk_car_id', 'id');
    }
    public function rents(){
        return $this->hasMany('App\Models\Rent', 'fk_car_id', 'id');
    }
    public function contracts(){
        return $this->hasMany('App\Models\Contract', 'fk_car_id', 'id');
    }
    public function car_images(){
        return $this->hasMany('App\Models\Car_Image', 'fk_car_id', 'id');
    }

    //  public function isFree(){
    //     return ($this->contracts->where('state',1)->first()||
    //         $this->need_maintenance)
    //         // ||$this->rents->where(['state',"مستكمل", 'delivery_date', '>=', Carbon::now('Asia/Damascus')->addDays(-1)->format('Y-m-d')])->first()
    //         // ||$this->reservation->state=="قبول")
    //         ? false:true;
    // }
    public function isFree(){
        return (
            $this->contracts->where('state',1)->first()
            ||$this->need_maintenance
            ||$this->rents->where('state','==', 'مستكمل')->where('delivery_date','<=', Carbon::now('Asia/Damascus')->format('Y-m-d'))->where('receive_date','>=', Carbon::now('Asia/Damascus')->format('Y-m-d'))->first()
            ||$this->reservations->where('state','==', 'قبول')->where('delivery_date','<=', Carbon::now('Asia/Damascus')->format('Y-m-d'))->where('receive_date','>=', Carbon::now('Asia/Damascus')->format('Y-m-d'))->first()

        )?false:true;
    }

    // public function isFree(){
        // return 
        //     // ($this->contracts->where('state',1)->first()||
        //     // $this->need_maintenance)||
        //     // ||$this->rents->where(['state',"مستكمل", 'delivery_date', '>=', Carbon::now('Asia/Damascus')->addDays(-1)->format('Y-m-d')])->first()
        //     // ||$this->reservation->state=="قبول")
        //     $car = $this->whereHas('rents', function ($query) {//whereDoesntHave
        //         $query->where(function ($subQuery) {
        //             $subQuery->where('state', 'مستكمل')
        //                 ->orWhere(function ($subSubQuery) {
        //                     $subSubQuery->where('delivery_date', '<=', Carbon::now('Asia/Damascus')->format('Y-m-d'))
        //                         ->where('receive_date', '<=', Carbon::now('Asia/Damascus')->format('Y-m-d'));
        //                 });
        //         });
        //     })->get();//->first();
        //     // ? false:true;
    //     return $this->rents?$this->rents()->where('state', 'مستكمل')
    // ->orWhere(function ($query) {
    //     $query->where('delivery_date', '<=', Carbon::now('Asia/Damascus')->format('Y-m-d'))
    //         ->where('receive_date', '>=', Carbon::now('Asia/Damascus')->format('Y-m-d'));
    // })->get():false;
    // ->exists();
    // $hasRent = $this->rents()
    // ->where('state', 'مستكمل')->first();
    // ->orWhere('delivery_date', '<=', Carbon::now('Asia/Damascus')->format('Y-m-d'))
    // ->where('receive_date', '>=', Carbon::now('Asia/Damascus')->format('Y-m-d'))->get();
    // ->exists();

// return $hasRent;

// return $hasRent;
    // }
    
    public function getState()
    {
        // $openContract = $this->contracts()->where('receive_date', '>=', now())->orderBy('receive_date')->first();
        // $openReservation = $this->reservations()->where('receive_date', '>=', now())->orderBy('receive_date')->first();
        // $openRent = $this->rents()->where('receive_date', '>=', now())->orderBy('receive_date')->first();
        // $farthestDeliveryDate = null;

        // $openContract = $this->contracts()->where('receive_date', '>=', now())->orderBy('receive_date', 'desc')->first();
        // if ($openContract)  $farthestDeliveryDate = $openContract->delivery_date;
        // $openReservation = $this->reservations()->where('receive_date', '>=', now())->orderBy('receive_date', 'desc')->first();
        // if ($openReservation && (!$farthestDeliveryDate || $openReservation->delivery_date > $farthestDeliveryDate))
        //     $farthestDeliveryDate = $openReservation->delivery_date;
        // $openRent = $this->rents()->where('receive_date', '>=', now())->orderBy('receive_date', 'desc')->first();
        // if ($openRent && (!$farthestDeliveryDate || $openRent->delivery_date > $farthestDeliveryDate)) 
        //     $farthestDeliveryDate = $openRent->delivery_date;

        // if($farthestDeliveryDate)
        //     return ["state" => 'unavailable', "date" => $farthestDeliveryDate];
        // return ["state" => 'available' , "date" => null];
        

        DB::query('select  from '
        );
        

        $openContract = $this->contracts->where('state',1)->orderBy('receive_date','DESC')->first();
        if( $openContract ){
            return ["state" => 'unavailable', "date" => $openContract->receive_date];
        }
        else if ($this->need_maintenance){
            return ["state" => 'unavailable', "date" => Carbon::now('Asia/Damascus')->addDays(3)->format('Y-m-d') ];
        }
        $currentDate = Carbon::now('Asia/Damascus')->addDay(); // Start from a day after the current date
        $endDate = $currentDate->copy()->addDays(3); // End date is 3 days from the start date
        $openRent = $this->rents->where('delivery_date', '>=', $currentDate->toDateString())
            ->where('delivery_date', '<=', $endDate->toDateString())->where('receive_date', '<=', $currentDate->copy()->addDays(60)->toDateString())->isNotEmpty();
        //$this->rents->where('state','==', 'مستكمل')->where('receive_date','>=', Carbon::now('Asia/Damascus')->format('Y-m-d'))->addDays(60)->where('delivery_date','<=', Carbon::now('Asia/Damascus')->format('Y-m-d'))->addDays(3)->first();
        if($openRent){

        }
        $openReservation = $this->reservations->where('state','==', 'قبول')->where('delivery_date','<=', Carbon::now('Asia/Damascus')->format('Y-m-d'))->where('receive_date','>=', Carbon::now('Asia/Damascus')->format('Y-m-d'))->first();
        if($openReservation){

        }





        // $openContract = $this->contracts()->where('delivery_date', '>=', now())->orderBy('delivery_date')->first();
        // if($openContract) return ["state" => 'unavailable', "date" => $openContract['delivery_date']];//($openContract['delivery_date'])->format('Y-m-d')];
        // $openReservation = $this->reservations()->where('delivery_date', '>=', now())->orderBy('delivery_date')->first();
        // if($openReservation) return ["state" => 'unavailable', "date" => $openReservation['delivery_date']];//($openReservation->delivery_date)->format('Y-m-d')];
        // $openRent = $this->rents()->where('delivery_date', '>=', now())->orderBy('delivery_date')->first();
        // if($openRent) return ["state" => 'unavailable', "date" => $openRent['delivery_date']];//($openRent->delivery_date)->format('Y-m-d')];
        // return ["state" => 'available' , "date" => null];

    }

    // public function getState()
    // {
    //     $openContract = contracts()->where('state', 'open')->first();
    //     if ($openContract) {
    //         return ["state" => 'in use' , "date" => ($openContract->delivery_date)->format('Y-m-d')];
    //     } 
    //     return ["state" => 'available' , "date" => null];
    // }
    // public function isInUse()
    // {
    //     return $this->contracts()->where('state', 'open')->count() > 0;
    //     // $openContractsCount = $this->contracts()->where('state', 'open')->count();
    //     // return $openContractsCount > 0;
    //     // $openContractsCount = $this->contracts()->where('state', 'open')->count();
    //     // if ($openContractsCount > 0) {
    //     //     return 'in use';
    //     // } else {
    //     //     return 'free';
    //     // }
    // }
}
