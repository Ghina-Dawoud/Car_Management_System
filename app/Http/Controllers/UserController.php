<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\User_Reminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserController extends Controller
{

    public function login(Request $request)
    {

        $validateUser = Validator::make($request->all(),
            [
                'email' => 'required|email',
                'password' => 'required',
                // 'device_token' => 'required',
            ]);
     
        if ($validateUser->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validateUser->errors(),
            ], 401);
        }

        if (!Auth::attempt($request->only(['email', 'password']))) {
            return response()->json([
                'status' => false,
                'message' => 'Email & Password does not match with our record.',
            ], 401);
        }

        // $user = User::where('email', $request->email)->get();//->first();
        // $user = User::find('email', $request->email);

        // if ($user && $request->device_token) {
        //     $user->update([
        //         'fcm_token' => $request->device_token,
        //     ]);
        // }
        // $user = User::where('email', $request->email);//->get();
        $user = User::where('email', $request->email)->first();
        

        // $user = User::where('email', $request->email)->first();
        // if ($user&&$request->device_token) {
            // $user->update([
            //     'fcm_token' => $request->device_token,
            // ]);
            // return [$user];
        //     $user->save();
        // }
        
       if($request->device_token) 
       {
           $user->fcm_token = $request->device_token;
           $user->save();
       }

        return response()->json([
            'status' => true,
            'message' => 'User Logged In Successfully',
            'token' => $user->createToken("API TOKEN")->plainTextToken,
        ], 200);
    }

    public function view_profile()
    {

        $user = auth()->user();

        return response()->json(['status' => true,
            "message" => "User data",
            "data" => $user,
        ], 200);
    }

    public function create_profile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => "required|string|min:4|max:150",
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users',
                'regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/i',
            ],
            'gender' => 'required',
            'password' => 'required|min:8',
            'father_name' => 'required|string|min:2|max:150',
            'mother_name' => 'required|string|min:2|max:150',
            'birth_date' => 'required|date|before_or_equal:' . now()->subYears(22)->format('Y-m-d'),
            'address' => 'required|min:4',
            'phone_number' => 'required|digits:7|numeric',
            // 'mobile_number'=>'required|numeric|regex:/^(\+?6?01)[0-46-9]-*[0-9]/|digits:10',
            //'mobile_number' => 'required|regex:/^\+?(601)[0-9]{8}$/',
            'national_identity_number' => 'required|digits:11|numeric',
            'device_token' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false,
                'message' => 'validation error',
                'errors' => $validator->errors()], 422
            );
        }
        $user = User::create([

            'full_name' => $request->full_name,
            'email' => $request->email,
            'gender' => $request->gender,
            'password' => bcrypt($request->password),
            'father_name' => $request->father_name,
            'mother_name' => $request->mother_name,
            'birth_date' => $request->birth_date,
            'address' => $request->address,
            'phone_number' => $request->phone_number,
            'mobile_number' => $request->mobile_number,
            'national_identity_number' => $request->national_identity_number,
            'fcm_token' => $request->device_token

        ]);

        $token = $user->createToken('token-name')->plainTextToken;

        return response([
            'status' => true,
            'message' => 'The user has been created successfully',
            'token' => $token,
        ], 200);
    }

    
    public function update_profile(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/i',
            ],
          
            'mobile_number' => 'required|numeric|digits:10',
            'phone_number' => 'required|digits:7|numeric',
            'address' => 'required|min:4',
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false,
                'errors' => $validator->errors()], 422);
        }
        $user = auth()->user();
        $user->update([
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'mobile_number' => $request->mobile_number,
            'address' => $request->address,
        ]);
        return response()->json(['status' => true,
            'message' => 'User information updated successfully',
        ], 200);
    }

    public function logout(Request $request)
    {
        $user = request()->user();
        $user->tokens()->where('id', $user->currentAccessToken()->id)->delete();

        return response()->json([
            "status" => true,
            "message" => "User logged out successfully",
        ]);
    }


    public function change_password(Request $request){
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|string|min:8',
        ]);
        $user = Auth::user();  
    if (!Hash::check($request->old_password, $user->password)) {    
        return response()->json(['status' => false,'message' => 'Error the old password is incorrect', ],422);}
         $user->update([
        'password' => Hash::make($request->new_password),
    ]);
        return response()->json(['status' => true, 'message' => 'User information updated successfully',], 200);

    }

     public function create(Request $request)
     {

    $validator = Validator::make($request->all(), [
        'full_name' => "unique:users|required|string|min:4|max:150",
        'email' => [
            'required',
            'string',
            'email',
            'max:255',
            'unique:users',
            'regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/i',
        ],
        'gender' => 'required|max:6',
        'password' => 'required|min:8|max:20',
        'father_name' => 'required|string|min:2|max:100',
        'mother_name' => 'required|string|min:2|max:100',
        'birth_date' => 'required|date|before_or_equal:' . now()->subYears(22)->format('Y-m-d'),
        'address' => 'required|min:4|max:150',
        'phone_number' => 'required|digits:7|numeric',
         'mobile_number'=>'required|numeric|digits:10',
        //'mobile_number' => 'required|regex:/^\+?(601)[0-9]{8}$/',
        'national_identity_number' => 'required|digits:11|numeric|unique:users',
        'type'=>'string|min:3|max:15',
        'license_expiry_date'=>'required|date|after:today',
        'driving_license_number'=>'unique:users|required|digits:6'
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => false,
            'message' => 'validation error',
            'errors' => $validator->errors()], 422
        );
    }
    $user = User::create([

        'full_name' => $request->full_name,
        'email' => $request->email,
        'gender' => $request->gender,
        'password' => bcrypt($request->password),
        'father_name' => $request->father_name,
        'mother_name' => $request->mother_name,
        'birth_date' => $request->birth_date,
        'address' => $request->address,
        'phone_number' => $request->phone_number,
        'mobile_number' => $request->mobile_number,
        'national_identity_number' => $request->national_identity_number,
        'license_expiry_date'=>$request->license_expiry_date,
        'driving_license_number'=>$request->driving_license_number,
        'type'=>$request->type

    ]);
     
    return response([ 'status' => true, 'message' => 'The user has been created successfully' ], 200);
}

    public function index()
    {

    $users=User::all();
    return response()->json(['status' => true, 'message' => 'the all users','data'=>$users], 200);

    }

    public function update(Request $request,$id)
    { 
        
        $user=User::query()->find($id);
         if(is_null($user))
         {
            return response()->json([
            "status" => false,
            'message'=>'error the user not found  update']);
         }
         $validator = Validator::make($request->all(), [
            'full_name' => "string|min:4|max:150",
            'email' => [
                'string',
                'email',
                'max:255',
                'unique:users',
                'regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/i',
            ],
            'gender' => 'max:6',
            'password' => 'min:8',
            'father_name' => 'string|min:2|max:150',
            'mother_name' => 'string|min:2|max:150',
            'birth_date' => 'date|before_or_equal:' . now()->subYears(22)->format('Y-m-d'),
            'address' => 'min:4',
            'phone_number' => 'digits:7|numeric',
            // 'mobile_number'=>'required|numeric|regex:/^(\+?6?01)[0-46-9]-*[0-9]/|digits:10',
            //'mobile_number' => 'required|regex:/^\+?(601)[0-9]{8}$/',
            'national_identity_number' => 'digits:11|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'validation error','errors' => $validator->errors()], 422
            );
        }
         $user->update($request->all());

         return response()->json([
            "status" => true, "message" => 'update succssefuly user  ','data'=> $user]);
    }


 
public function delete($id){

    $user=User::find($id);

    if(is_null($user))
    {
       return response()->json([ "status" => false, 'message'=>'error the user not found']);
    }

   if($user->reservations()->exists()||$user->rents()->exists()||$user->contracts()->exists()||$user->user_reminders()->exists()){
    return response()->json([ "status" => false,"message" =>"can't delete user", ],422);
        //$user,
   }
    $user->delete();
    return response()->json([ "status" => true, "message" => 'The user has been deleted successfully',

        ]);
}


public function User_filtering($type){
   $users= User::query()
    ->where("type",$type)
    ->get();

    return response()->json([ "status" => true, "message" =>  'the all users',"data"=>$users
]);

}

    public function rate(Request $request)
    {
        $request->validate([
            'rate_value' => ['required', 'between:0,5.0', "numeric"],
        ]);
        $user = auth()->user();
        if($user){
            // if($user->rate==null)
            // {
                $user->update(['rate'=> $request['rate_value']]);
                return response()->json(["message" => "User's rate added successfuly."  , "data" => $user->rate], Response::HTTP_OK);//"User id: ".$user->id.", 
            // }
            // else return response()->json(["message" => "User already have a rate", "data" => $user->rate], Response::HTTP_BAD_REQUEST);
        }
        return response()->json(["message" => "The user who is trying to rate doesn't exist."], Response::HTTP_NOT_FOUND);
    }

    public function getRate()//Request $request)
    {
        $user = auth()->user();
        if($user){
            if($user->rate!=null) return response()->json(["message" => "The user's rating has been retrieved successfully.","data"=> $user['rate']], Response::HTTP_OK);
            return response()->json(["message" => "This user has not rated before."], Response::HTTP_NOT_FOUND);
        }
        return response()->json(["message" => "This user doesn't exist."], Response::HTTP_NOT_FOUND);
    }

    public function addReminder(Request $request)
    {
        $request->validate([
            'car_id' => ['required', 'min:0', "numeric"],
        ]);
        $user = auth()->user();
        $car_id =  $request['car_id'];
        $user_reminders = $user->user_reminders()->where('fk_car_id', $car_id);//->get();
        // if ($user_reminders->isNotEmpty())
        //     // $user_reminders->each(function ($reminder) {
        //     //     $reminder->forceDelete();
        //     // });
        //     $user_reminders->delete();
        //     return response()->json(["message" => "Car removed from reminder succesfully."], Response::HTTP_OK);
        if ($user_reminders->exists()) {
            $user_reminders->delete();
            return response()->json(["message" => "Car removed from reminder succesfully."], Response::HTTP_OK);
        }
        User_Reminder::create([
            'fk_user_id'=> $user->id,
            'fk_car_id'=> $car_id
        ]);
        return response()->json(["message" => "Car added to reminder succesfully."], Response::HTTP_OK);
    }

    public function getUserCars(Request $request)
    {
        $user = auth()->user();
        if($user){
            
            $contracts = $user->contracts->where('state',1);
            $data=[];

            foreach ($contracts as $key => $value) {
                if(!$value->car->need_maintenance) //$value->state==1&&
                {
                    // $val = ["ed"=>$value->end_date,"now"=>Carbon::now('Asia/Damascus')->format('Y-m-d'),"calc"=>(Carbon::parse($value->end_date)->diffInDays(Carbon::now('Asia/Damascus')->format('Y-m-d'),false))];
                    $val = Carbon::parse($value->end_date)->diffInDays(Carbon::now('Asia/Damascus')->format('Y-m-d'),false);
                    // $date_val = $val > 0?$val:0;
                    // return $value;
                    $car = $value->car;
                    $diff = (Carbon::parse($value->end_date)->diffInDays($value->delivery_date));
                    $price = ( $car->daily_fee*($diff+($val > 0?$val:0)) ) + $value->additional_hour_fee + $value->additional_consumption_fee + $value->getAdditionalFees();
                    // $v[]=[
                    //     "price" => $price ,
                    //     "daily_fee" => $car->daily_fee ,
                    //     "num of days1" => $diff ,
                    //     "num of days2" => $val ,
                    //     "additional_hour_fee" => $value->additional_hour_fee ,
                    //     "additional_consumption_fee" => $value->additional_consumption_fee ,
                    //     "getAdditionalFees" => $value->getAdditionalFees(),
                    //     "delivery_date"=>$value->delivery_date,
                    //     "end_date"=>$value->end_date,
                    //     "now"=>Carbon::now('Asia/Damascus')->format('Y-m-d'),
                    // ];
                    // return [$value->rent->rent_additionals];
                    $data[] = 
                    [
                        "id"=>$value->id,
                        "name"=>$car->model,
                        "image"=>$car->image,
                        "price"=>$price,
                        "delivery_date"=>$value->delivery_date,
                        "receive_date"=>$value->end_date,
                    ];
                    // $all[] = ["d"=>$data,"v"=>$v,];
                }
            } 
            // return $all;

            return response()->json(["message" => "User's car","data"=> $data], Response::HTTP_OK);
        }
        return response()->json(["message" => "This user doesn't exist."], Response::HTTP_NOT_FOUND);
    }
}
