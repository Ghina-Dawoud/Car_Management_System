<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Car_Image;
use App\Models\User_Reminder;
use App\Models\Contract;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class CarController extends Controller {

    private function getUserFromToken(String $access_token) {
        $auth_header = explode(' ', $access_token);
        $token = $auth_header[1];
        $token_parts = explode('.', $token);
        $token_header = $token_parts[0];
        $token_header_json = base64_decode($token_header);
        $token_header_array = json_decode($token_header_json, true);
        $user_token = $token_header_array['jti'];
        $user_id = DB::table('oauth_access_tokens')->where('id', $user_token)->first();
        $user = User::find($user_id->id);
        return $user->id ? $user->id : null;
    }

    public function all_Cars() { // for mobile app

        $user = auth('sanctum')->user();

        $all_cars = Car::with('car_images')
            ->get(['id', 'image', 'type', 'model', 'daily_fee', 'color', 'sunroof', 'seats_number', 'fuel_Type', 'guarantee_fee', 'four_wheel_drive', 'navigation_system', 'automatic']);
        $description_cars = Car::where('description', '!=', null)->get(['id', 'image', 'description']);
        $data = $all_cars->map(function ($car) use ($user) {
            $carState = $car->getState();
            $carData = $car;
            $carData['state'] = $carState['state'];
            $carData['availability_date'] = $carState['date'];
            //  $carData['images'] = $car->car_images->pluck('image')->toArray(); // Get the list of car images
            if ($user) {
                $reminder = User_Reminder::where(['fk_user_id' => $user->id, 'fk_car_id' => $car->id])->first();
                $carData['in_reminder'] = isset($reminder);
            } else {
                $carData['in_reminder'] = false;
            }
            return $carData;
        })->values();

        return response()->json([
            "message" => "Car data",
            "data" => $data,
            "description" => $description_cars,
        ], Response::HTTP_OK);

    }

    public function get_all_cars() { // for web dashboard

        $all_cars = Car::with('car_images')->get();

        // $all_cars = Car::all();

        // foreach ($all_cars as $car) {
        //     $car_images = CarImage::where('car_id', $car->id)->get();
        //     $car->car_images = $car_images;
        // }

        return response()->json([
            "message" => "Car data",
            "data" => $all_cars,
        ], Response::HTTP_OK);

    }

    public function filter_cars(Request $request) { // dashboard
        // $user = auth('sanctum')->user();
        $carQuery = Car::query();

        if ($request->has('model') && $request->query('model') != "") {
            $carQuery->where('model', 'like', '%' . strtolower($request->query('model')) . '%');
        }
        if ($request->has('color') && $request->query('color') != "") {
            $carQuery->where('color', 'like', '%' . strtolower($request->query('color')) . '%');
        }
        if ($request->has('fuel_Type') && $request->query('fuel_Type') != "") {
            $carQuery->where('fuel_Type', 'like', '%' . strtolower($request->query('fuel_Type')) . '%');
        }
        if ($request->has('type') && $request->query('type') != "") {
            $carQuery->where('type', 'like', '%' . strtolower($request->query('type')) . '%');
        }
        if ($request->has('sunroof') && ($request->query('sunroof') == "true" || $request->query('sunroof') == "false")) { //&&$request->query('sunroof')!=""
            $carQuery->where('sunroof', $request->query('sunroof') == "true");
        }
        if ($request->has('four_wheel_drive') && ($request->query('four_wheel_drive') == "true" || $request->query('four_wheel_drive') == "false")) {
            $carQuery->where('four_wheel_drive', $request->query('four_wheel_drive') == "true");
        }
        if ($request->has('navigation_system') && ($request->query('navigation_system') == "true" || $request->query('navigation_system') == "false")) {
            $carQuery->where('navigation_system', $request->query('navigation_system') == "true");
        }
        if ($request->has('automatic') && ($request->query('automatic') == "true" || $request->query('automatic') == "false")) {
            $carQuery->where('automatic', $request->query('automatic') == "true");
        }
        if ($request->has('seats_number') && $request->query('seats_number') != "") {
            $carQuery->where('seats_number', $request->query('seats_number'));
        }
        if ($request->has('daily_fee') && $request->query('daily_fee') != "") {
            $carQuery->where('daily_fee', $request->query('daily_fee'));
        }

        $all_cars = $carQuery->with('car_images')->get();

        return response()->json([
            "message" => $all_cars->isEmpty() ? "No cars found" : "Cars found",
            "data" => $all_cars,
        ], Response::HTTP_OK);
    }

    public function Filter(Request $request) { // mobile app
        $user = auth('sanctum')->user();
        $carQuery = Car::query();

        // if ($request->has(['daily_fee_from', 'daily_fee_to'])) {
        //     // $carQuery->whereBetween('daily_fee', [$daily_fee_from, $daily_fee_to]);
        //     $carQuery->where('daily_fee', '>=', $request->query('daily_fee_from'));
        //     $carQuery->where('daily_fee', '<=', $request->query('daily_fee_to'));
        // }
        // if ($request->has('seats_number_from') && $request->missing('seats_number_to')) {
        //     $carQuery->where('seats_number', '>=', $request->query('seats_number_from'));
        // }
        // if ($request->has('seats_number_to') && $request->missing('seats_number_from')) {
        //     $carQuery->where('seats_number', '<=', $request->query('seats_number_to'));
        // }
        // if ($request->has(['seats_number_from', 'seats_number_to'])) {
        //     // $carQuery->whereBetween('daily_fee', [$daily_fee_from, $daily_fee_to]);
        //     $carQuery->where('seats_number', '>=', $request->query('seats_number_from'));
        //     $carQuery->where('seats_number', '<=', $request->query('seats_number_to'));
        // }
        if ($request->has('model') && $request->query('model') != "") {
            $carQuery->where('model', 'like', '%' . strtolower($request->query('model')) . '%');
        }
        if ($request->has('color') && $request->query('color') != "") {
            $carQuery->where('color', 'like', '%' . strtolower($request->query('color')) . '%');
        }
        if ($request->has('fuel_Type') && $request->query('fuel_Type') != "") {
            $carQuery->where('fuel_Type', 'like', '%' . strtolower($request->query('fuel_Type')) . '%');
        }
        if ($request->has('type') && $request->query('type') != "") {
            $carQuery->where('type', 'like', '%' . strtolower($request->query('type')) . '%');
        }
        if ($request->has('sunroof') && ($request->query('sunroof') == "true" || $request->query('sunroof') == "false")) { //&&$request->query('sunroof')!=""
            $carQuery->where('sunroof', $request->query('sunroof') == "true");
        }
        if ($request->has('four_wheel_drive') && ($request->query('four_wheel_drive') == "true" || $request->query('four_wheel_drive') == "false")) {
            $carQuery->where('four_wheel_drive', $request->query('four_wheel_drive') == "true");
        }
        if ($request->has('navigation_system') && ($request->query('navigation_system') == "true" || $request->query('navigation_system') == "false")) {
            $carQuery->where('navigation_system', $request->query('navigation_system') == "true");
        }
        if ($request->has('automatic') && ($request->query('automatic') == "true" || $request->query('automatic') == "false")) {
            $carQuery->where('automatic', $request->query('automatic') == "true");
        }
        if ($request->has('seats_number') && $request->query('seats_number') != "") {
            $carQuery->where('seats_number', $request->query('seats_number'));
        }
        if ($request->has('daily_fee') && $request->query('daily_fee') != "") {
            $carQuery->where('daily_fee', $request->query('daily_fee'));
        }
        // if ($request->has('state')) {
        //     // $contracts = Contract::where('state', 'open');//->groupBy('fk_car_id');
        //     $carQuery->whereHas('contracts', function ($query) use ($request) { $query->where('state', $request->query('state')=='available'?'closed':'open'); });
        //     // return response()->json($carQuery);
        // }

        // if ($date_from) {
        //     $Dfrom = Carbon::createFromFormat('Y-m-d', $date_from)->format('Y');
        //     $carQuery->where('manufacture_year', '>=', $Dfrom);
        // }
        // if ($date_to) {
        //     $Dto = Carbon::createFromFormat('Y-m-d', $date_to)->format('Y');
        //     $carQuery->where('manufacture_year', '<=', $Dto);
        // }
        $cars = $carQuery->with('car_images')->get(['id', 'type', 'model', 'image', 'daily_fee', 'color', 'sunroof', 'fuel_Type', 'guarantee_fee', 'seats_number', 'four_wheel_drive', 'navigation_system', 'automatic']); //latest()->paginate(20);
        // if ($cars->isEmpty()) {
        //     return response()->json(["message" => "Sorry, there are no cars that match your search"], Response::HTTP_NO_CONTENT);
        // }
        // if($request->has('state')) {
        $data = $cars->map(function ($car) use ($request, $user) {
            $carState = $car->getState();
            if (($request->has('state') && ($request->query('state') == $carState['state'] || $request->query('state') == "")) || !($request->has('state'))) {
                // return $request->has('state');
                $carData = $car; //->toArray();
                $carData['state'] = $carState['state'];
                $carData['availability_date'] = $carState['date'];
                $carData['image'] = $carData['image']; //"http:/127.0.0.1:8000/images/cars/".
                if ($user) {
                    $reminder = User_Reminder::where(['fk_user_id' => $user->id, 'fk_car_id' => $car->id])->first();
                    $carData['in_reminder'] = isset($reminder);
                } else {
                    $carData['in_reminder'] = false;
                }

                return $carData; //array_values($carData);
            }
            return null;
        })->filter(function ($carData) {return !is_null($carData);})->values(); //->toArray();//->values();
        // }
        // foreach ($data as &$carData) {
        //     $carData = array_values($carData);
        // }

        return response()->json([
            "message" => $cars->isEmpty() ? "No cars found" : "Cars found",
            "data" => $data,
            // "data"=> json_encode($data),
            // "data" => $data->toJson(JSON_FORCE_OBJECT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ], Response::HTTP_OK);
    }

    public function getFilterInfo() {
        $cars = DB::table('cars')->select('color', 'model', 'type', 'seats_number', 'daily_fee')->distinct()->get();
        $colors = $cars->pluck('color')->unique()->values()->toArray();
        $models = $cars->pluck('model')->unique()->values()->toArray();
        $types = $cars->pluck('type')->unique()->values()->toArray();
        $daily_fee = $cars->pluck('daily_fee')->unique()->values()->toArray();
        $seatsNumbers = $cars->pluck('seats_number')->unique()->values()->toArray();
// $colors = array_values($colors);
        $colors = collect($colors)->map(function ($color, $index) {
            return ['index' => $index + 1, 'data' => $color];})->values()->toArray();
        $models = collect($models)->map(function ($models, $index) {
            return ['index' => $index + 1, 'data' => $models];})->values()->toArray();
        $types = collect($types)->map(function ($types, $index) {
            return ['index' => $index + 1, 'data' => $types];})->values()->toArray();
        $daily_fee = collect($daily_fee)->map(function ($daily_fee, $index) {
            return ['index' => $index + 1, 'data' => $daily_fee];})->values()->toArray();
        $seatsNumbers = collect($seatsNumbers)->map(function ($seatsNumbers, $index) {
            return ['index' => $index + 1, 'data' => $seatsNumbers];})->values()->toArray();
        $data = [
            "colors" => $colors,
            "models" => $models,
            "types" => $types,
            "daily_fee" => $daily_fee,
            "seatsNumbers" => $seatsNumbers,
        ];
        return response()->json([
            "message" => !$data ? "No filter info found" : "Filter info",
            "data" => $data,
        ], Response::HTTP_OK);
    }
    public function store(Request $request) {

        $request->validate([

            // 'image' => ['required', 'image', 'mimes:jpg,png,jpeg,svg,bmp', 'max:4096'], //4MB
            'key' => ['required', 'numeric', 'unique:cars'], //// 15 num //, 'digits:15'
            'type' => ['required', 'string'],
            'daily_fee' => ['required', 'min:100000', 'max:1000000000', 'numeric'],
            'color' => ['required', 'string'],
            'class' => ['required', 'string'],
            'model' => ['required', 'string'], 
            // 'owner' => ['string'],
            'fuel_Type' => ['required', 'string'],
            'vehicle_code' => ['required', 'numeric', 'unique:cars'], //// 10 num //, 'digits:10'
            'plate_number' => ['required', 'numeric', 'unique:cars'], //// 6 num //, 'digits:6'
            'seats_number' => ['required', 'digits:1', 'numeric'], //// 1 num
            'engine_number' => ['required', 'string', 'unique:cars'],//, 'regex:/^[A-Z0-9\s]{13}$/'], //// size 13
            'manufacture_year' => ['required', 'numeric', 'min:1940', 'max:' . Carbon::now()->year], //// 1940 > 2023
            'check_date' => ['required', 'date', 'before_or_equal:' . Carbon::now()->addYears(10)->format('Y-m-d'), 'after_or_equal:1950-01-01'], // 'date_format:yyyy-mm-dd',
            'chaseh_number' => ['required', 'string', 'unique:cars'],//, 'regex:/^[A-Z0-9]{11}\s?[A-Z0-9]{2,}$/'],
            'insurance_contract_number' => ['required', 'string'],//, 'digits:9'], //// num 9
            'insurance_contract_write_date' => ['required', 'date', 'before_or_equal:' . Carbon::now()->addDays(1)->format('Y-m-d'), 'after_or_equal:1950-01-01'], //->addYears(10)->format('Y-m-d') //, 'date_format:Y-m-d H:i:s'
            'insurance_company_name' => ['required', 'string'],
            'navigation_system' => ['required', 'numeric', 'in:0,1'], //// 0 or 1
            'sunroof' => ['required', 'numeric', 'in:0,1'], //// 0 or 1
            'four_wheel_drive' => ['required', 'numeric', 'in:0,1'], //// 0 or 1
            'need_maintenance' => ['required', 'numeric', 'in:0,1'], //// 0 or 1
            'automatic' => ['required', 'numeric', 'in:0,1'], //// 0 or 1
            // 'note' => ['string', 'min:0'],
            // 'description' => ['string', 'min:0'],
            'guarantee_fee' => ['required', 'min:100000', 'max:1000000000', 'numeric'], ////999,999,999
            // 'created_at' => ['required', 'date', 'date_format:Y-m-d H:i:s', 'before_or_equal:'.Carbon::now(), 'after_or_equal:1950-01-01'],
            // 'updated_at'=>;
        ]);

        $images = [];
        $imageUrl = '';
        $num = 0;

        if ($request->hasFile('images')) {
            foreach ($request->images as $key => $file) { //allFiles()
                // if ('image' === $key) {
                // return "test".$file;
                if (0 == $num) {
                    $num++;
                    $img = $file;
                    $randomNumber = rand(1, 999999999999999);
                    $imageName = $img->getClientOriginalName();
                    $extension = $file->getClientOriginalExtension();
                    $filename = pathinfo($imageName, PATHINFO_FILENAME);
                    $fullName = $filename . '_' . $randomNumber . '.' . $extension;
                    $img->move(public_path('images/cars/'), $fullName);
                    $imageUrl = $fullName; //asset('images/cars/' . $imageName);
                } else if ($num < 5) {
                    $num++;
                    $img = $file;
                    $randomNumber = rand(1, 999999999999999);
                    $imageName = $img->getClientOriginalName();
                    $extension = $file->getClientOriginalExtension();
                    $filename = pathinfo($imageName, PATHINFO_FILENAME);
                    $fullName = $filename . '_' . $randomNumber . '.' . $extension;
                    $img->move(public_path('images/cars/'), $fullName);
                    // $imageUrl = asset('images/cars/' . $imageName);
                    $images[] = $fullName; //$imageUrl;
                }
            }
        }

        // $carImage = new CarImage();
        // $carImage->fk_car_id = $car->id;
        // $carImage->image = $imageUrl;
        // $carImage->save();

        // if($request->has('note'))

        // $primary_img = "";
        // $urls = [];
        // // $image = $request->file('image');
        // // $images = collect($request->allFiles())->only(['image1', 'image2', 'image3']);

        // // $images = $request->allFiles()->only(['image1', 'image2', 'image3']);//collect($request->allFiles())->only(['image1', 'image2', 'image3']);

        // foreach ($request->allFiles() as $key => $file) {
        //     // $uploadedImages[] = $file->store('images');
        //     $image = $file; //$request->file('image');
        //     $imageName = $image->getClientOriginalName();
        //     $image->move(public_path('images/cars/'), $imageName);
        //     $imageUrl = asset('images/cars/' . $imageName);
        //     $urls[] = $imageUrl;
        // }

        // $car->carImages()->createMany($images);

        $car = Car::create([

            'image' => $imageUrl, //$request->file('image'),
            // 'images' => $images,
            'key' => $request->key,
            'type' => $request->type,
            'daily_fee' => $request->daily_fee,
            'color' => $request->color,
            'class' => $request->class,
            'model' => $request->model,
            'owner' => $request->has('owner') ? $request->owner : null,
            'fuel_Type' => $request->fuel_Type,
            'vehicle_code' => $request->vehicle_code,
            'plate_number' => $request->plate_number,
            'seats_number' => $request->seats_number,
            'engine_number' => $request->engine_number,
            'manufacture_year' => $request->manufacture_year,
            'check_date' => $request->check_date,
            'chaseh_number' => $request->chaseh_number,
            'insurance_contract_number' => $request->insurance_contract_number,
            'insurance_contract_write_date' => $request->insurance_contract_write_date,
            'insurance_company_name' => $request->insurance_company_name,
            'navigation_system' => $request->navigation_system,
            'sunroof' => $request->sunroof,
            'four_wheel_drive' => $request->four_wheel_drive,
            'need_maintenance' => $request->need_maintenance,
            'note' => $request->has('note') && $request->filled('note') ? $request->note : 'No Comment', //'No Comment', //$request->input('note', 'no comment'),//
            'description' => $request->has('description') ? $request->description : null,
            'guarantee_fee' => $request->guarantee_fee,
            'automatic' => $request->automatic,

        ]);

        foreach ($images as $img) {
            $carImage = new Car_Image();
            $carImage->fk_car_id = $car->id;
            $carImage->image = $img;
            $carImage->save();
        }

        // foreach ($images as $image) {
        //     $carImage = new Car_Image();
        //     $carImage->fk_car_id = $car->id;
        //     $carImage->image = $image->store('images', 'public');
        //     $carImage->save();
        // }

        // $car->car_images()->createMany($images);
        // $images = collect($request->allFiles())->only(['image1', 'image2', 'image3']);

        // $imageRecords = $images->map(function ($image) {
        //     return [
        //         'image_path' => $image->store('images', 'public'),
        //     ];
        // });

        // $car->car_images()->createMany($imageRecords->toArray());

        return response()->json([
            "message" => "Car created successfully",
            "data" => $car,
        ], Response::HTTP_OK);

        // $request->validate([
        //     'name' => ['required', 'min:2', 'max:255', ],//'unique:categories,name'],
        //     'description' => ['string'],
        //     'image' => ['image', 'mimes:jpg,png,jpeg,svg,bmp', 'max:4096'], //4MB
        // ]);
        // // $input = $request->all();
        // // if ($request->hasFile('image')) {
        //     // $destination_path = 'public/images/categories';
        //     // $image = $request->file('image');
        //     // $randomString = Str::random(50);
        //     // $image_name = $randomString . $image->getClientOriginalName();
        //     // $image->storeAs($destination_path, $image_name);
        //     // $input['img_url'] = $image_name;
        // // }
        // $urls=[] ;
        // foreach ($request->allFiles() as $key => $file) {
        //     // $uploadedImages[] = $file->store('images');
        //     $image = $file;//$request->file('image');
        //     $imageName = $image->getClientOriginalName();
        //     $image->move(public_path('images/cars/'), $imageName);
        //     $imageUrl = asset('images/cars/' . $imageName);
        //     $urls[]=$imageUrl;
        // }
        // return response()->json(['status' => true,'message' => 'Images uploaded successfully.','Data'=>$urls]);

    }

    public function update(Request $request, $id) {

        $request->validate([
            'daily_fee' => ['nullable', 'min:100000', 'max:1000000000', 'numeric'],
            'plate_number' => ['nullable', 'digits:6', 'numeric'], //// 6 num
            'engine_number' => ['nullable', 'string', 'regex:/^[A-Z0-9\s]{13}$/'], //// size 13
            'check_date' => ['nullable', 'date', 'before_or_equal:' . Carbon::now()->addYears(10)->format('Y-m-d'), 'after_or_equal:1950-01-01'], // 'date_format:yyyy-mm-dd',
            'insurance_contract_number' => ['nullable', 'string', 'digits:9'], //// num 9
            'insurance_contract_write_date' => ['nullable', 'date', 'before_or_equal:' . Carbon::now()->addDays(1)->format('Y-m-d'), 'after_or_equal:1950-01-01'], //->addYears(10)->format('Y-m-d') //, 'date_format:Y-m-d H:i:s'
            'insurance_company_name' => ['nullable', 'string'],
            'need_maintenance' => ['nullable', Rule::in([null, "false", "true"])], //// 0 or 1 'in:0,1'
            'note' => ['nullable', 'string', 'min:0'],
            'description' => ['nullable', 'string', 'min:0'],
            'guarantee_fee' => ['nullable', 'min:100000', 'max:1000000000', 'numeric'], ////999,999,999
        ]);

        $car = Car::find($id);

        if ($car) {

            if ($request['daily_fee']) {
                $car->daily_fee = $request['daily_fee'];
            }

            if ($request['plate_number']) {
                $car->plate_number = $request['plate_number'];
            }

            if ($request['engine_number']) {
                $car->engine_number = $request['engine_number'];
            }

            if ($request['check_date']) {
                $car->check_date = $request['check_date'];
            }

            if ($request['insurance_contract_number']) {
                $car->insurance_contract_number = $request['insurance_contract_number'];
            }

            if ($request['insurance_contract_write_date']) {
                $car->insurance_contract_write_date = $request['insurance_contract_write_date'];
            }

            if ($request['insurance_company_name']) {
                $car->insurance_company_name = $request['insurance_company_name'];
            }

            if ($request['guarantee_fee']) {
                $car->guarantee_fee = $request['guarantee_fee'];
            }

            if ($request->has('description')) {
                $car->description = $request['description'];
            }

            if ($request['need_maintenance']) {
                $car->need_maintenance = ("true" == $request['need_maintenance'] ? 1 : 0);
            }

            // if ($request['note']) $car->note = $request['note'];
            // if ($request->has('description'))//&& $request->query('description') != "")
            if ($request->has('note')) { //&& $request->query('description') != "")
                $note = 'No Comment';
                if ('' != $request->note) {
                    $note = $request->note;
                }
                $car->note = $note;
            }
            // $car->description = $request['description'];

            // {
            // $car->update([
            //     'daily_fee' => $request->daily_fee,
            // ]);
            // }
            // if ($request->description) {
            //     $desc = null;
            //     if ('' != $request->description) {
            //         $desc = $request->description;
            //     }

            //     $car->description = $desc;
            // }

            // return "answer".($request['need_maintenance'])."answer";

            // $car->save();

            // if ($request['need_maintenance']) $car->update(['need_maintenance' => $request['insurance_company_name']]);

            $car->save();

            return response()->json(['message' => "Updated successfully", 'data' => $car], 201);
        } else {
            $message = "can't be updated";
            return response()->json($message, 401);
        }
    }

    public function destroy($id) {

        $car = Car::find($id);

        if ($car) {

            // CarImage::where('fk_car_id', $id)->delete();

            // car's main image
            $imagePath = public_path('images/cars/' . $car->image);
            if (file_exists($imagePath)) {
                File::delete($imagePath);
            }

            // car's other images
            $carImages = $car->car_images;
            foreach ($carImages as $carImage) {
                $imagePath = public_path('images/cars/' . $carImage->image);
                if (file_exists($imagePath)) {
                    // unlink($imagePath);
                    File::delete($imagePath);
                }
                $carImage->delete();
            }
            // $car->car_images()->delete();
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            $car->delete();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            $message = "Car has been deleted successfuly";
            return response()->json($message, 200);

        } else {
            $message = "Car not found therefore can't be deleted";
        }
        return response()->json($message, 404);
    }
    
    public function rented_cars() {

        $today = Carbon::now('Asia/Damascus')->format('Y-m-d');
        $rentedCars = Contract::whereDate('receive_date', '>=', $today)
            ->whereDate('delivery_date', '<=', $today)->get();
        // $cars = $rentedCars->pluck('car.model')->toArray();

        return response()->json(["data"=>$rentedCars], Response::HTTP_OK);

    }
}
