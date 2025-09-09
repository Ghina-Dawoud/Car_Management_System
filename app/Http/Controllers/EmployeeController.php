<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;

class EmployeeController extends Controller
{
    
    public function login_employee(Request $request)
    {
        $validateUser = Validator::make($request->all(), [
            'name' => 'required',
            'password' => 'required',
        ]);
    
        if ($validateUser->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validateUser->errors(),
            ], 401);
        }
    
        $employee = Employee::where('name', $request->name)->first();
    
        if (!$employee || !Hash::check($request->password, $employee->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid credentials',
            ], 401);
        }
    
        $token = $employee->createToken('employee');
        //$employeeId = $user->id;
        return ['token' => $token->plainTextToken];
    }


    public function index()
    {

        $employee=Employee::all();
        return response()->json(['status' => true, 'message' => 'the all employees','data'=>$employee], 200);
    
      //  return response()->json([$id],200);
    }
    
    public function employee_filtering($type){
        $employee= Employee::query()
         ->where("type",$type)
         ->get();
         return response()->json([ "status" => true, "message" =>  'the all users',"data"=>$employee
     ]);
     
     }
    
    public function create_employee(Request $request)
    {
        $user = auth()->user();

        if ($user->type === 'admin' && $request->type === 'secretary'){
        $validator = Validator::make($request->all(), [
            'name' => "required|string|min:4|max:150",
            'password' => 'required|min:8|max:20',
             'mobile_number'=>'required|digits:10|numeric',
            //'mobile_number' => 'required|regex:/^\+?(601)[0-9]{8}$/',
            'national_identity_number' => 'unique:employees|required|digits:11|numeric',
            'gender' => 'required|max:6',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['status' => false,
                'message' => 'validation error',
                'errors' => $validator->errors()], 422
            );
        }
       // $date=Carbon::now();
        $employee= Employee::create([
    
            'name' => $request->name,
            'password' => bcrypt($request->password),
            'mobile_number' => $request->mobile_number,
            'national_identity_number' => $request->national_identity_number,
            'type'=>"secretary",
            'gender'=>$request->gender,
        ]);
         
        return response([ 'status' => true, 'message' => 'The employee has been created successfully' ], 200);
    }
    if($user->type === 'admin'||$user->type === 'secretary' && $request->type === 'normal'){
        $validator = Validator::make($request->all(), [
            'name' => "required|string|min:4|max:150",     
             'mobile_number'=>'required|digits:10|numeric',
            //'mobile_number' => 'required|regex:/^\+?(601)[0-9]{8}$/',
            'national_identity_number' => 'unique:employees|required|digits:11|numeric',
            'gender' => 'required|max:6',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['status' => false,
                'message' => 'validation error',
                'errors' => $validator->errors()], 422
            );
        }
        $employee= Employee::create([
            'name' => $request->name,
            'mobile_number' => $request->mobile_number,
            'national_identity_number' => $request->national_identity_number,
            'type'=>"normal",
            'gender'=>$request->gender,
        ]);
         
        return response([ 'status' => true, 'message' => 'The employee has been created successfully' ,""=>$user], 200);
    }
    else{
        return response([ 'status' => false, 'message' => "You don't have permissions." ],401);
    }
     
    }
    
    public function logout()
    {
        $user = request()->user();
        $user->tokens()->where('id', $user->currentAccessToken()->id)->delete();

        return response()->json([
            "status" => true,
            "message" => "User logged out successfully",
        ]);
    }

   
    public function show(Employee $employee)
    {
        //
    }

   
    public function edit(Employee $employee)
    {
        //
    }

   
    public function update(Request $request,$id)
    {
        $user = auth()->user();
        $employee=Employee::query()->find($id);
        if(is_null($employee))
        {
           return response()->json([
           "status" => false,
           'message'=>'error the employee not found ']);
        }
        if ($user->type === 'admin' && $request->type === 'secretary'){
        $validator = Validator::make($request->all(), [
            'name' => "string|min:4|max:150",
            'password' => 'min:8|max:20',
             'mobile_number'=>'digits:10|numeric',
            //'mobile_number' => 'required|regex:/^\+?(601)[0-9]{8}$/',
            'national_identity_number' => 'unique:employees|digits:11|numeric',
            'gender' => 'min:4|max:6',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['status' => false,
                'message' => 'validation error',
                'errors' => $validator->errors()], 422
            );
        }
       // $date=Carbon::now();
        $employee->update($request->all());
         
        return response([ 'status' => true, 'message' => 'The employee has been update successfully' ], 200);
    }
    if($user->type === 'admin'||$user->type === 'secretary' && $request->type === 'normal'){
        $validator = Validator::make($request->all(), [
            'name' => "string|min:4|max:150",     
             'mobile_number'=>'digits:10|numeric',
            //'mobile_number' => 'required|regex:/^\+?(601)[0-9]{8}$/',
            'national_identity_number' => 'unique:employees|digits:11|numeric',
            'gender' => 'max:6',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['status' => false,
                'message' => 'validation error',
                'errors' => $validator->errors()], 422
            );
        }
        $employee->update($request->all());

        return response([ 'status' => true, 'message' => 'The employee has been update successfully' ], 200);
    }
    else{
        return response([ 'status' => false, 'message' => "You don't have permissions." ],401);
    }
     
    }

   
    public function delete($id)
    {
        $employee=Employee::find($id);
    
        if(is_null($employee))
        {
           return response()->json([ "status" => false, 'message'=>'error the employee not found']);
        }
        $user = auth()->user();

        if ($user->type === 'secretary' && $employee->type === 'secretary'){

       return response([ 'status' => false, 'message' => "You don't have permissions." ],401);
    }
    /*
     if($employee->receive_emp_contracts()->exists()||$employee->delivery_emp_contracts()->exists()||$employee->create_emp_contracts()->exists()
     ||$employee->modify_emp_contracts()->exists()||$employee->reservation_emp()->exists()||$employee->rent_emp()->exists()){
    return response()->json([ "status" => false,"message" =>"can't delete employee", ],422);
        //$user,
   }*/
    $employee->delete();
    return response()->json([ "status" => true, "message" => 'The employee has been deleted successfully',
   

        ]);


    }
}
