<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class ReservationController extends Controller {
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index() {

        $reservations = Reservation::query()
            ->Where('state', 'انتظار')
            ->orderBy('created_at')
            ->get();
        return response()->json(['status' => true, 'message' => 'the all reservations', 'data' => $reservations], 200);

    }

    public function create(Request $request) {

        $validator = Validator::make($request->all(), [
            /*تسليم للزبون */'delivery_date' => "required|date|after_or_equal:today",
            // /*تسليم للزبون */'receive_date' => "required|numeric",//|after_or_equal:today",
            'delivery_location' => 'required|string|min:5|max:50',
            'daysToReceive' => "required|numeric|min:0|max:60", //|after_or_equal:today",
            //'license_image' => 'required|image',
            'driver_name' => 'string|max:150|min:2',
            'flight_ticket_or_passport_image' => 'required',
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
        $image->move(public_path('images/reservations/licenses'), $license_image);

        $image1 = $request->flight_ticket_or_passport_image;
        $imageticket = $image1->getClientOriginalName();
        $image1->move(public_path('images/reservations/tickets'), $imageticket);

        $file_name = "Null";
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $file_name = $file->getClientOriginalName();
            $file->move(public_path('images/reservations/additional files'), $file_name);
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

        $reservation = Reservation::create([

            'delivery_date' => $request->delivery_date,
            'receive_date' => $date,
            'license_image' => $license_image,
            'delivery_location' => ($request['delivery_location']) ? $request['delivery_location'] : "None",
            'flight_ticket_or_passport_image' => $imageticket,
            'fk_user_id' => $user->id,
            'fk_car_id' => $request->fk_car_id,
            'file' => $file_name,
            'note' => ($request['note']) ? $request['note'] : "No Comment",
            'driver_name' => ($request['driver_name']) ? $request['driver_name'] : "None",
        ]);

        if (null != $request->list_additionals) {
            foreach ($request->list_additionals as $reservation_additional) {
                $reservation->reservations_additionals()->create([
                    'fk_additional_id' => $reservation_additional['fk_additional_id'],

                ]);
            }

        }
        return response()->json(['status' => true, 'message' => 'Rservation added successfully.'], Response::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function Scheduler(Request $request) {
        $expiryTime = Carbon::now()->subHours(24);

        $expiredReservations = Reservation::where('updated_at', '<=', $expiryTime)
            ->where('state', 'قبول')
            ->whereDoesntHave('contract')
            ->get();

        $expiredReservationIds = $expiredReservations->pluck('id');

        //Reservation_Additional::whereIn('fk_reservation_id', $expiredReservationIds)->delete();

        // Reservation::whereIn('id', $expiredReservationIds)->delete();

        return response()->json(['status' => true, 'message' => 'Rent added successfully.', 'expired_reservations' => $expiredReservations], Response::HTTP_OK);
    }
    public function show(Reservation $reservation) {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Reservation  $reservation
     * @return \Illuminate\Http\Response
     */
    public function edit(Reservation $reservation) {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Reservation  $reservation
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id) {
        // $user = auth()->user();

        $user = auth('sanctum')->user();
        $reservation = Reservation::query()->find($id);
        if (is_null($reservation)) {
            return response()->json([
                "status" => false,
                'message' => 'error the reservation not found ']);
        }
        $validator = Validator::make($request->all(), [
            'state' => ['required', 'string', 'in:قبول,رفض'],
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false,
                'errors' => $validator->errors()], 422);
        }
        $reservation->update([
            'state' => $request->state,
            'fk_employee_id' => $user->id,
        ]);

        $this->sendReservationConfirmNotif($reservation->user->fcm_token, $reservation->fk_user_id, $request->state);

        return response()->json(['status' => true, 'message' => 'Rservation updated successfully.'], Response::HTTP_OK);

    }
    
    public function sendNotification($msg, $token) {

        // $token = "f_Qsiop8bjE:APA91bEas6nOkKbjnVZpGZhkS8Eww9PCb8qFmOOKzu6tw2NADOhYi7Zb8HV53JmSP7m0PoOabOEMosjl7iZ3ZmtZPdcyJCtEjpvqIVs-p91sORBbsPx9xBDmCrx3Q1qM5nV7zD5aR5Hy";
        // $token = "d1ImCGg-QrGaTwvNkH1YDX:APA91bFAvpTo_vcg7ONEMnEBfnji1EWCVIdknd83P5sMl-jfwfktVVgwXHLymbLL8O0UjZ6r9QA50RPvRVp_62KtcY0efjbPVSS2Kupp95QlQAsfsFFtU6lfzHxWkNWqJOvws89qLVlj";
        $from = "AAAAw5lsst4:APA91bEwFbltsRvI11p316fliXFDYAdM9ja5KQWVhy0o1f-peckLYiCICF5cBvfxXLuO-avMd95fLk7gtI36BNcgL8f4EiyEwZ-VrEqSDqZIonJANPkkBfbH43Oh4_XE2nlwSHHVHB9R";
        // $msg = array(
        //     'title' => "حالة الحجز",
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

    private function sendReservationConfirmNotif($token, $user_id, $state) {

        $body = ("قبول" == $state ? "تمت الموافقة على طلب حجزك" : "تم رفض طلب حجزك");

        $msg = array(
            'title' => "نتيجة طلب الحجز",
            'body' => $body,
            'receiver' => 'erw',
            // 'icon' => "https: //www.shutterstock.com/shutterstock/photos/1539151892/display_1500/stock-vector-software-testing-and-automation-logo-1539151892.jpg",//"https://image.flaticon.com/icons/png/512/270/270014.png", /*Default Icon*/
            'sound' => 'mySound', /*Default sound*/
        );

        Notification::create([
            "title" => $msg['title'],
            "message" => $msg['body'],
            "payment" => null,
            "rent_id" => null,
            "fk_user_id" => $user_id,
        ]);

        $this->sendNotification($msg, $token);

        // return $data = [$tokens,$msg,$reminders];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Reservation  $reservation
     * @return \Illuminate\Http\Response
     */
    public function destroy(Reservation $reservation) {
        //
    }
}
