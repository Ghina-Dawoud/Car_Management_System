<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Contract;
use Carbon\Carbon;

class CompanyController extends Controller
{
    public function getCompanyInfo()
    {
        $company=Company::first();//DB::select('select * from company');
        $contacts = explode('-', $company->contacts);
        $results=[
            'contact1'=>isset($contacts[0])?$contacts[0]:"",
            'contact2'=>isset($contacts[1])?$contacts[1]:"",
            'contact3'=>isset($contacts[2])?$contacts[2]:"",
            'location'=>$company->location,
            'latitude'=>$company->latitude,
            'longitude'=>$company->longitude,
            'barcode'=>$company->barcode,//"http:/127.0.0.1:8000/images/company/".
        ];
        if($results==null) return response()->json($results, Response::HTTP_NO_CONTENT);
        return response()->json($results, Response::HTTP_OK);
    }

    public function update(Request $request)
    {   
        $company = Company::first();

        if ($company) {
            $contacts = [];

            for ($i = 1; $i < 4; $i++) {
                $contactKey = 'contact' . $i;

                if ($request->has($contactKey)&&$request['contact' . $i]) {
                    $contacts[] = $request->input($contactKey);
                }
            }

            $contactsString = implode('-', $contacts);

            $company->contacts = $contactsString;
            $company->save();
            
            return response()->json(["message"=>"Updated successfully","data"=>$company], Response::HTTP_OK);
        }
        response()->json(["message" => "Faild to update"], 400); 
    }
    public function getCompanyRate(){
        $averageRate = User::where('rate', '>', -1)->avg('rate');

        if (!$averageRate) 
            return response()->json(["message" => "No rate found"], 400);

        $averageRate = round($averageRate, 2);
        return response()->json(["message"=>"Rate","data"=>$averageRate], Response::HTTP_OK);
    }
    public function getCalculatedInfo(){

        // cars count
        $carCount = Car::count();

        // returned today cars
        // $today = Carbon::now('Asia/Damascus')->format('Y-m-d');//->toDateString();//
        // $contracts = Contract::where('end_date', $today);//->pluck('fk_car_id');
        // $cars_name = [];
        // foreach ($contracts as $contract) {
        //     $cars_name[] = $contract->car->model;
        // }
        $today = Carbon::now('Asia/Damascus')->format('Y-m-d');
        $contracts = Contract::where('end_date', $today)->get();
        $cars_name = $contracts->pluck('car.model')->toArray();
        
        // currently rented cars
        $rentedCars = Contract::whereDate('receive_date', '>=', $today)
            ->whereDate('delivery_date', '<=', $today)->get();
        $cars = $rentedCars->pluck('car.model')->toArray();

        // this month's payment
        // $val = Carbon::parse($value->end_date)->diffInDays(Carbon::now('Asia/Damascus')->format('Y-m-d'),false);
        // $car = $value->car;
        // $diff = (Carbon::parse($value->end_date)->diffInDays($value->delivery_date));
        // $price = ( $car->daily_fee*($diff+($val > 0?$val:0)) ) + $value->additional_hour_fee + $value->additional_consumption_fee + $value->getAdditionalFees();

        $today = Carbon::now('Asia/Damascus')->format('Y-m-d');
        $firstDayOfMonth = Carbon::now('Asia/Damascus')->startOfMonth()->format('Y-m-d');
        $lastDayOfMonth = Carbon::now('Asia/Damascus')->endOfMonth()->format('Y-m-d');

        $contracts = Contract::whereBetween('end_date', [$firstDayOfMonth, $lastDayOfMonth])->get();

        $totalEarnings = 0;

        foreach ($contracts as $contract) {
            $val = Carbon::parse($contract->end_date)->diffInDays($today, false);
            $car = $contract->car;
            $diff = Carbon::parse($contract->end_date)->diffInDays($contract->delivery_date);
            $price = ($car->daily_fee * ($diff + ($val > 0 ? $val : 0))) + $contract->additional_hour_fee + $contract->additional_consumption_fee + $contract->getAdditionalFees();

            $totalEarnings += $price;
        }
                    
        return response()->json(["data"=>["cars count"=>$carCount,"return today cars"=>$cars,"this month's payment"=>$totalEarnings]], Response::HTTP_OK);

    }
}
