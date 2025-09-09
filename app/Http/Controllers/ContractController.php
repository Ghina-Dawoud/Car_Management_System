<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Driver;
use App\Models\Rent;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Car;
use App\Models\Employee;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class ContractController extends Controller {

    public function create(Request $request) {

        $validator = Validator::make($request->all(), [
            'write_date' => "nullable|date|after_or_equal:" . Carbon::now('Asia/Damascus')->addDays(-1)->format('Y-m-d').'|before_or_equal:'.Carbon::now('Asia/Damascus')->format('Y-m-d'),
            'delivery_date' => "nullable|date|after_or_equal:" . Carbon::now('Asia/Damascus')->addDays(-1)->format('Y-m-d').'|before_or_equal:'.Carbon::now('Asia/Damascus')->format('Y-m-d'),
            // 'end_date' => "nullable|date|after_or_equal:" . Carbon::now('Asia/Damascus')->addDays(-1)->format('Y-m-d').'|before_or_equal:'.Carbon::now('Asia/Damascus')->format('Y-m-d'),
            'daily_limit' => 'required|numeric|min:2',
            'delivery_odometer' => 'required|min:0|max:9999999',
            'rent_id' => 'nullable|numeric|exists:rents,id',
            'reservation_id' => 'nullable|numeric|exists:reservations,id',
            'car_id' => 'required|numeric|exists:cars,id',
            'delivery_emp_name' => 'required|string|exists:employees,name',
            // 'delivery_emp_id' => 'required|numeric|exists:employees,id',
            //'fk_create_emp_id' => "required|numeric|min:0|max:60",
            // 'driver_id' => 'numeric|exists:drivers,id',
            'driver_name' => 'nullable|string',
            'license_expiry_date' => 'nullable|date|after:today',
            'driving_license_number' => 'nullable|required|digits:6',
            'daysToReceive' => "nullable|numeric|min:1|max:60",
            'national_identity_number' => 'required|digits:11|numeric',
            // 'user_id' => 'numeric|exists:users,id',
        ]); 

        if ($validator->fails()) {
            return response()->json([
                'message' => 'validation error',
                'errors' => $validator->errors()], 422);
        }

        $employee = auth('sanctum')->user();
        if($employee){
            if($employee->type=="normal") return response()->json(['message' => 'Normal employee can\'t add a contract'], 400);
        }
        else return response()->json(['message' => 'Employee not found'],400);
        
        $emp_id = null;
        if($request['delivery_emp_name']){
            $emp = Employee::where('name',$request['delivery_emp_name'])->first();
            if($emp) 
            {
                if($emp->type!="normal") 
                    return response()->json(['message' => 'Not normal employee can\'t add a contract'], 400);

                $emp_id = $emp->id;
            }
            else return response()->json(['message' => 'Employee not found'], 400);
        }
        else return response()->json(['message' => 'Employee not found'],400);

        // if(!$user) return response()->json(["message"=>"User not found"], 401);
        
        $user = null;
        if ($request->national_identity_number) {
            $user = User::where('national_identity_number', $request['national_identity_number'])->first();
            // return $user1;//$request['national_identity_number'];
            if (is_null($user)) 
                return response()->json(['message' => 'User not found'],400);

            if($user->calcOpenContracts()>=5) 
                return response()->json(['message' => 'User already have 5 contracts open'],400);
            
            // return $user1->calcOpenContracts()>=5?"kk":"not kk";
        }

        $car_id = 0;
        if($request['car_id']){
            $car = Car::where('id',$request['car_id'])->first();
            $car_id = $car->id;
            if($car){
                if(!$car->isFree()) return response()->json(['message' => 'Car isn\'t available'], 400);
            // return [$car->isFree(),'yup'];
            }
            else response()->json(['message' => 'No car found with this id'], 400);
        }

        $write_date = Carbon::now('Asia/Damascus')->format('Y-m-d');
        $delivery_date = Carbon::now('Asia/Damascus')->format('Y-m-d');//Carbon::parse($write_date)->format('Y-m-d');
        $end_date = Carbon::now('Asia/Damascus')->addDays(1)->format('Y-m-d');

        // return $request->reservation_id?"k":"kk";
        if($request->rent_id&&$request->reservation_id){
            return response()->json(['message' => 'can\'t have reservation and rent'],400);
        }
        if ($request->rent_id) {
            // return $request->rent_id;
            $rent = Rent::query()->find($request->rent_id);
            if (is_null($rent)) {
                return response()->json([
                    'message' => 'User doesn\'t have a rent'],400);
            }
            else if($rent->contract){
                return response()->json([
                    'message' => 'Rent already have a contract'],400);
            }
            else if($rent->state=="انتظار"){
                return response()->json([
                    'message' => 'User\'s request haven\'t been accepted yet'],400);
            }
            else if($rent->state=="رفض"){
                return response()->json([
                    'message' => 'User\'s request is denied because the rent was denid'],400);
            }
            else if($rent->state=="قبول"){
                return response()->json([
                    'message' => 'User haven\'t paid yet'],400);
            }
            $user = $rent->user;
            $end_date = Carbon::parse($rent->receive_date)->format('Y-m-d');
            $delivery_date = Carbon::parse($rent->delivery_date)->format('Y-m-d');
            // $type = 'online';
        } else if ($request->reservation_id) {
            $reservation = Reservation::query()->find($request->reservation_id);
            if (is_null($reservation)) {
                return response()->json([
                    'message' => 'User doesn\'t have a reservation'],400);
            }
            else if($reservation->contract){
                return response()->json([
                    'message' => 'Reservation already have a contract'],400);
            }
            else if($reservation->state=="رفض"){
                return response()->json([
                    'message' => 'User\'s request is denied because the reservation is denid'],400);
            }
            else if($reservation->state=="انتظار"){
                return response()->json([
                    'message' => 'User\'s request haven\'t been accepted yet'],400);
            }
            $user = $reservation->user;
            $end_date = Carbon::parse($reservation->receive_date)->format('Y-m-d');
            $delivery_date = Carbon::parse($reservation->delivery_date)->format('Y-m-d');
            // $type = 'online';
        }
        // else {
        //     $write_date = Carbon::now('Asia/Damascus')->format('Y-m-d');
        //     $end_date = Carbon::now('Asia/Damascus')->addDays(1)->format('Y-m-d');
        // }
    
        

        // $user = $user1->id;

        // $deliveryDate = Carbon::parse($request->delivery_date);
        // $daysToReceive = $request->daysToReceive;

        if ($request['daysToReceive']){// && $request['daysToReceive'] > 0 && $request['daysToReceive'] < 61) {
            $end_date = Carbon::parse($request['delivery_date']?$request['delivery_date']:$delivery_date)->addDays($request['daysToReceive']);
        }

        $driver = null;
        if ($request->driver_name) {
            $driver = Driver::where('name',$request->driver_name)->first();
            if (!$driver) {
                // $lic_date = "";
                // $lic_num = 0;
                // if ($request->rent_id)//$contract->rent && $contract->rent->driver_name) 
                // {
                //     // if()
                //     $lic_date = $contract->rent->license_expiry_date;
                // }
                // $lic_num = $contract->rent->driving_license_number;
                // if ($contract->reservation && $contract->reservation->driver_name) {
                //     $lic_date = $contract->reservation->license_expiry_date;
                // }

                // $lic_num = $contract->reservation->driving_license_number;
                if($request['driver_name']&&$request['driving_license_number']&&$request['license_expiry_date'])
                {
                    $driver = Driver::create([
                        'name' => $request['driver_name'],
                        'driving_license_number' => $request['driving_license_number'],
                        'license_expiry_date' => $request['license_expiry_date'],
                    ]);
                }
            }
        }
        else if($request['driving_license_number']&&$request['license_expiry_date']){
            $user->update([
                'driving_license_number' => $request['driving_license_number'],
                'license_expiry_date' => $request['license_expiry_date'],
            ]);
        }

        $contract = Contract::create([
            'state' => 1,
            'delivery_date' => $request->delivery_date?$request->delivery_date:( (Carbon::parse($delivery_date) < Carbon::now('Asia/Damascus')->format('Y-m-d'))?Carbon::now('Asia/Damascus')->format('Y-m-d'):$delivery_date ),
            'daily_limit' => $request['daily_limit']? $request['daily_limit'] : 200,
            'fk_delivery_emp_id' => is_null($emp_id)?null:$emp_id,//($request['delivery_emp_id']) ? $request['delivery_emp_id'] : "Null",
            'fk_create_emp_id' => $employee->id,
            'delivery_odometer' => $request->delivery_odometer,
            'write_date' => $request->write_date?$request->write_date:( (Carbon::parse($write_date) < Carbon::now('Asia/Damascus')->format('Y-m-d'))?Carbon::now('Asia/Damascus')->format('Y-m-d'):$write_date ),
            'end_date' => $request->end_date?Carbon::parse($request->end_date)->format('Y-m-d'):( (Carbon::parse($end_date) < Carbon::now('Asia/Damascus')->format('Y-m-d'))?Carbon::now('Asia/Damascus')->format('Y-m-d'):Carbon::parse($end_date)->format('Y-m-d') ),
            // 'type' => $type,
            'fk_user_id' => $user->id,
            'fk_car_id' => $car_id,
            'fk_rent_id' => $request['rent_id'] ? $request->integer('rent_id') : null,
            'fk_reservation_id' => $request['reservation_id'] ? $request->integer('reservation_id') : null,
            'fk_driver_id' => is_null($driver)? null:$driver->id,
            'note' => ($request['note'])? $request['note']:"No Comment",
        ]);

        if (!$request->reservation_id&&!$request->rent_id&&$request->list_additionals) {
            $uniqueValues = array_unique($request->list_additionals);
            foreach ($uniqueValues as $key => $val) {
                $contract->contract_additionals()->create([
                    'fk_additional_id' => $request->list_additionals[$key],
                ]);
            }
        }

        return response(['status' => true, 'message' => 'The contract has been created successfully', 'data' => $contract], 200);
    }
    //0.2140851020813 f
    //0.052662134170532 s

    public function get_contracts() { // for web dashboard
        // $start = microtime(true);

        $all_contracts = Contract::all(); //with('car_images')->get();

        // $all_cars = Car::all();

        // foreach ($all_cars as $car) {
        //     $car_images = CarImage::where('car_id', $car->id)->get();
        //     $car->car_images = $car_images;
        // }
        $contracts = [];
        foreach ($all_contracts as $key => $contract) {
            $contracts[] = [
                "write_date" => $contract->write_date,
                "delivery_date" => $contract->delivery_date,
                "receive_date" => $contract->receive_date?$contract->receive_date:"",
                "end_date" => $contract->end_date,
                "daily_limit" => $contract->daily_limit?$contract->daily_limit:200,
                "delivery_odometer" => $contract->delivery_odometer,
                "receive_odometer" => $contract->receive_odometer?$contract->receive_odometer:"",
                "additional_hour_fee" => $contract->additional_hour_fee?$contract->additional_hour_fee:"",
                "additional_consumption_fee" => $contract->additional_consumption_fee?$contract->additional_consumption_fee:"",
                "state" => $contract->state,
                // "type" => $contract->type,
                "note" => $contract->note?$contract->note:"No Comment",
                "car_name" => $contract->car? $contract->car->model : "",
                "receive_emp_name" => $contract->receive_emp ? $contract->receive_emp->name : "",
                "delivery_emp_name" => $contract->delivery_emp->name,
                "create_emp_name" => $contract->create_emp->name,
                "modify_emp_name" => $contract->modify_emp ? $contract->modify_emp->name : "",
                "driver_name" => $contract->driver ? $contract->driver->name : "",
                "user_name" => $contract->user->full_name,
                "additionals" => $contract->getAdditionals(),
            ];
        }

        // $end = microtime(true);
        // $time = $end - $start;
        // return $time;

        return response()->json([
            "message" => "Contracts data",
            "data" => $contracts,
        ], Response::HTTP_OK);

    }

    private function sendNotification($tokens, $msg) { //

        $from = "AAAAw5lsst4:APA91bEwFbltsRvI11p316fliXFDYAdM9ja5KQWVhy0o1f-peckLYiCICF5cBvfxXLuO-avMd95fLk7gtI36BNcgL8f4EiyEwZ-VrEqSDqZIonJANPkkBfbH43Oh4_XE2nlwSHHVHB9R";

        $fields = array(
            'registration_ids' => $tokens,
            'notification' => $msg,
        );

        $headers = array(
            'Authorization: key=' . $from,
            'Content-Type: application/json',
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        $result = curl_exec($ch);
        // dd($result);
        curl_close($ch);
    }

    private function sendCarReminderNotif($car) {
        $reminders = $car->user_reminders;

        // $tokens = Array();
        
        $msg = array(
            'title' => "توفرت السيارة",
            'body' => " سيارة" . $car->model . " المحددة توفرت، يرجى القدوم للشركة لإستئجارها ",
            'receiver' => 'erw',
            // 'icon' => "https: //www.shutterstock.com/shutterstock/photos/1539151892/display_1500/stock-vector-software-testing-and-automation-logo-1539151892.jpg",//"https://image.flaticon.com/icons/png/512/270/270014.png", /*Default Icon*/
            'sound' => 'mySound', /*Default sound*/
        );

        foreach ($reminders as $key => $value) {
            $token = $value->user->fcm_token;
            Notification::create([
                "title" => $msg['title'],
                "message" => $msg['body'],
                "payment" => null,
                "rent_id" => null,
                "fk_user_id" => $value->user->id,
            ]);
            $this->sendNotification($token, $msg);
        }


        // return $data = [$tokens,$msg,$reminders];
    }

    public function close_contract(Request $request, $id) {
        $contract = Contract::find($id);
        $user = auth('sanctum')->user();

        if ($user ) {

            if($contract)
            {
                if(1 == $contract->state)
                {                    
                    $contract_delivery_date = Carbon::parse($contract->delivery_date);

                    $request->validate([
                        // 'end_date' => ['nullable', 'date', 'before_or_equal:' . Carbon::now()->addYears(10)->format('Y-m-d'), 'after_or_equal:1950-01-01'], // 'date_format:yyyy-mm-dd',
                        'receive_date' => ['required', 'date', 'after_or_equal:' . $contract_delivery_date->addDays(1), 'before_or_equal:' . $contract_delivery_date->addMonths(1)->format('Y-m-d')], // 'date_format:yyyy-mm-dd',
                        'fk_receive_emp_id' => ['required', 'numeric', 'exists:employees,id'],
                        // 'fk_modify_emp_id' => ['nullable', 'min:100000', 'max:1000000000', 'numeric'],
                        'receive_odometer' => ['required', 'numeric', 'min:0', 'max:9999999'], //// 6 num //, 'min:100000', 'max:1000000000',
                        'additional_hour_fee' => ['nullable', 'min:100000', 'max:1000000000', 'numeric'], //// 6 num
                        'additional_consumption_fee' => ['nullable', 'min:100000', 'max:1000000000', 'numeric'], //// 6 num
                        // 'state' => ['nullable', Rule::in([null, "false", "true"])], //// 0 or 1 'in:0,1'
                        'note' => ['nullable', 'string', 'min:0'],
                    ]);

                    // if ($request['end_date']) {
                    //     $contract->end_date = $request['end_date'];
                    // }

                    if ($request['receive_date']) {
                        $contract->receive_date = $request['receive_date'];
                    }

                    if ($request['fk_receive_emp_id']) {
                        $contract->fk_receive_emp_id = $request['fk_receive_emp_id'];
                    }

                    if ($request['receive_odometer']) {
                        $contract->receive_odometer = $request['receive_odometer'];
                    }

                    if ($request['additional_hour_fee']) {
                        $contract->additional_hour_fee = $request['additional_hour_fee'];
                    }

                    if ($request['additional_consumption_fee']) {
                        $contract->additional_consumption_fee = $request['additional_consumption_fee'];
                    }

                    // if ($request['state']) {
                    //     $contract->state = $request['state'];
                    // }

                    if ($request->has('note')) {
                        $note = 'No Comment';
                        if ('' != $request->note) {
                            $note = $request->note;
                        }
                        $contract->note = $note;
                    }

                    $contract->fk_modify_emp_id = $user->id;
                    $contract->state = 0;

                    $contract->save();

                    $this->sendCarReminderNotif($contract->car);

                    return response()->json(['message' => "Updated successfuly"]/*, 'data' => $contract]*/, 201);
                }
                else {
                    $message = "Can't be updated, contract is already closed";
                    return response()->json($message, 401);
                }
            }
            else {
                $message = "Can't be updated, no contract with that id";
                return response()->json($message, 401);
            }
        } else {
            $message = "Can't be updated, wrong token";
            return response()->json($message, 401);
        }

    }

    public function get_contracts_by_state($state){

        if($state==0||$state==1)
        {
            $contracts = Contract::where('state',$state)->get();
            return response()->json([
                "message" => "Contracts data",
                "data" => $contracts,
            ], Response::HTTP_OK);
        }
        return response()->json("Can't find contract", 401);

    }

}
