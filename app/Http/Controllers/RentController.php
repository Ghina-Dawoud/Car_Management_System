<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Notification;
use App\Models\Rent;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class RentController extends Controller {

    public function index() {

        $rents = Rent::query()
            ->Where('state', 'انتظار')
            ->orderBy('created_at')
            ->get();
        return response()->json(['status' => true, 'message' => 'the all rents', 'data' => $rents], 200);

    }

    public function create(Request $request) {
        $validator = Validator::make($request->all(), [
            'delivery_date' => "required|date|after_or_equal:today",
            'daysToReceive' => "required|numeric|min:0|max:60", //|after_or_equal:today",
            'license_image' => 'required|image',
            'driver_name' => 'string|max:150|min:2',
            'note' => 'string',
            'file',
            'fk_car_id' => 'required|numeric|exists:cars,id',

        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false,
                'message' => 'validation error',
                'errors' => $validator->errors()], 422);
        }

        $image = $request->license_image;
        $license_image = $image->getClientOriginalName();
        $image->move(public_path('images/rents/rents/licenses'), $license_image);

        $file_name = "Null";
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $file_name = $file->getClientOriginalName();
            $file->move(public_path('images/rents/rents/additional files'), $file_name);
        }

        $daysToReceive = $request->daysToReceive;
        $delivery_date = $request->delivery_date;

        if ($daysToReceive > -1 && $daysToReceive < 60) {
            // convert delivery_date string to Carbon instance
            $date = Carbon::parse($delivery_date);

            // add the number of days to the date
            $date->addDays($daysToReceive);
        } else {
            return response()->json(['status' => false, 'message' => 'Invalid number of days.'], 402);
        }
        $user = Auth::user();

        $rent = Rent::create([

            'delivery_date' => $request->delivery_date,
            'receive_date' => $date,
            'license_image' => $license_image,
            'fk_user_id' => $user->id,
            'fk_car_id' => $request->fk_car_id,
            'file' => $file_name,
            'note' => ($request['note']) ? $request['note'] : "No Comment",
            'driver_name' => ($request['driver_name']) ? $request['driver_name'] : "None",
        ]);

        if (null != $request->list_additionals) {
            foreach ($request->list_additionals as $rent_additional) {
                $rent->rent_additionals()->create([
                    'fk_additional_id' => $rent_additional['fk_additional_id'],

                ]);
            }

        }
        return response()->json(['status' => true, 'message' => 'Rent added successfully.'], Response::HTTP_OK);
    }

    public function update(Request $request, $id) {
        // $user = auth()->user();
        $user = auth('sanctum')->user();

        $rent = Rent::query()->find($id);
        if (is_null($rent)) {
            return response()->json([
                "status" => false,
                'message' => 'error the rent not found ']);
        }
        $validator = Validator::make($request->all(), [
            'state' => ['required', 'string', 'in:قبول,رفض'],
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false,
                'errors' => $validator->errors()], 422);
        }
        $rent->update([
            'state' => $request->state,
            'fk_employee_id' => $user->id,
        ]);

        // return [$rent->calcAdditionalsFee()];
        $diff = (Carbon::parse($rent->receive_date)->diffInDays($rent->delivery_date));
        // return $rent->car->daily_fee;//$diff;
        // $payment = ( $car->daily_fee*($diff+($val > 0?$val:0)) ) + $value->getAdditionalFees();
        $payment = $rent->calcAdditionalsFee() + ($rent->car->daily_fee * $diff);

        $this->sendRentConfirmNotif($rent->user->fcm_token, $rent->fk_user_id, $rent->id, $payment, $request->state);

        return response()->json(['status' => true, 'message' => 'rent updated successfully.'], Response::HTTP_OK);

    }

    public function sendNotification($msg, $token) {

        // $token = "f_Qsiop8bjE:APA91bEas6nOkKbjnVZpGZhkS8Eww9PCb8qFmOOKzu6tw2NADOhYi7Zb8HV53JmSP7m0PoOabOEMosjl7iZ3ZmtZPdcyJCtEjpvqIVs-p91sORBbsPx9xBDmCrx3Q1qM5nV7zD5aR5Hy";
        // $token = "d1ImCGg-QrGaTwvNkH1YDX:APA91bFAvpTo_vcg7ONEMnEBfnji1EWCVIdknd83P5sMl-jfwfktVVgwXHLymbLL8O0UjZ6r9QA50RPvRVp_62KtcY0efjbPVSS2Kupp95QlQAsfsFFtU6lfzHxWkNWqJOvws89qLVlj";
        $from = "AAAAw5lsst4:APA91bEwFbltsRvI11p316fliXFDYAdM9ja5KQWVhy0o1f-peckLYiCICF5cBvfxXLuO-avMd95fLk7gtI36BNcgL8f4EiyEwZ-VrEqSDqZIonJANPkkBfbH43Oh4_XE2nlwSHHVHB9R";
        // $msg = array(
        //     'title' => "حالة الاستئجار",
        //     'body' => $msg,
        //     'receiver' => 'erw',
        //     // 'icon' => "https: //www.shutterstock.com/shutterstock/photos/1539151892/display_1500/stock-vector-software-testing-and-automation-logo-1539151892.jpg",//"https://image.flaticon.com/icons/png/512/270/270014.png", /*Default Icon*/
        //     'sound' => 'mySound', /*Default sound*/
        // );

        $fields = array(
            'to' => $token,
            'notification' => $msg,
        );

        $headers = array
            (
            'Authorization: key=' . $from,
            'Content-Type: application/json',
        );
        //#Send Reponse To FireBase Server
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        $result = curl_exec($ch);
        curl_close($ch);
    }

    private function sendRentConfirmNotif($token, $user_id, $rent_id, $payment, $state) {

        //($rent->user->fcm_token,$rent->fk_user_id,$rent->id,$payment,$request->state)

        $body = ("قبول" == $state ? "تمت الموافقة على طلب استئجارك" : "تم رفض طلب استئجارك ويجب عليك دفع مبلغ بقيمة " . $payment);

        $msg = array(
            'title' => "نتيجة طلب الإستئجار",
            'body' => $body,
            'receiver' => 'erw',
            // 'icon' => "https: //www.shutterstock.com/shutterstock/photos/1539151892/display_1500/stock-vector-software-testing-and-automation-logo-1539151892.jpg",//"https://image.flaticon.com/icons/png/512/270/270014.png", /*Default Icon*/
            'sound' => 'mySound', /*Default sound*/
        );

        Notification::create([
            "title" => $msg['title'],
            "message" => $msg['body'],
            "payment" => $payment,
            "rent_id" => $rent_id,
            "fk_user_id" => $user_id,
        ]);

        $this->sendNotification($msg, $token);

        // return $data = [$tokens,$msg,$reminders];
    }

    public function confirm_payment($id) {
        // $request->validate([
        //     'rent_id' => ['required', 'numeric', 'unique:rent,id']
        // ]);

        $user = auth('sanctum')->user();
        // $rent = Rent::find($id);

        $rent = $user->rents->where('id',$id)->first();

        if($rent->state != "قبول") return response()->json(['message' =>"Can't confirm rent because state is ".$rent->state],400);
        
        $rent->state = "مستكمل";
        $rent->save();

        return response()->json(['message' => 'Rent state updated to مستكمل successfully.'], Response::HTTP_OK);
    }
}
