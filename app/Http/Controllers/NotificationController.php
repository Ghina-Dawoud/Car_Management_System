<?php

namespace App\Http\Controllers;
use App\Models\Notification;
use Symfony\Component\HttpFoundation\Response;

class NotificationController extends Controller {
    public function index() {
        return view("firebase");
    }

    public function getNotification(){

        $user = auth('sanctum')->user();

        // $notifications = Notification::where('fk_user_id',$user->id)->latest()->limit(15)->get();
        $notifications = Notification::where('fk_user_id', $user->id)->orderBy('id', 'desc')->limit(15)->get();
        
        return response()->json([
            "message" => "Notifications",
            "data" => $notifications,
        ], Response::HTTP_OK);
    }

    public function send() {

        // $token = "f_Qsiop8bjE:APA91bEas6nOkKbjnVZpGZhkS8Eww9PCb8qFmOOKzu6tw2NADOhYi7Zb8HV53JmSP7m0PoOabOEMosjl7iZ3ZmtZPdcyJCtEjpvqIVs-p91sORBbsPx9xBDmCrx3Q1qM5nV7zD5aR5Hy";
        $token = "d1ImCGg-QrGaTwvNkH1YDX:APA91bFAvpTo_vcg7ONEMnEBfnji1EWCVIdknd83P5sMl-jfwfktVVgwXHLymbLL8O0UjZ6r9QA50RPvRVp_62KtcY0efjbPVSS2Kupp95QlQAsfsFFtU6lfzHxWkNWqJOvws89qLVlj";
        $from = "AAAAw5lsst4:APA91bEwFbltsRvI11p316fliXFDYAdM9ja5KQWVhy0o1f-peckLYiCICF5cBvfxXLuO-avMd95fLk7gtI36BNcgL8f4EiyEwZ-VrEqSDqZIonJANPkkBfbH43Oh4_XE2nlwSHHVHB9R";
        $msg = array(
            'title' => "تنبيه للجميع",
            'body' => "رنيم العظيمة عملتلكم الاشعارات فعليكم الفطور الجاي D:",
            'receiver' => 'erw',
            // 'icon' => "https: //www.shutterstock.com/shutterstock/photos/1539151892/display_1500/stock-vector-software-testing-and-automation-logo-1539151892.jpg",//"https://image.flaticon.com/icons/png/512/270/270014.png", /*Default Icon*/
            'sound' => 'mySound', /*Default sound*/
        );

        $fields = array (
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
        dd($result);
        curl_close($ch);
    }
}
