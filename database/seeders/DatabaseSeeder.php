<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Additional;
use App\Models\Car;
use App\Models\Car_Image;
use App\Models\Company;
use App\Models\Contract;
use App\Models\Driver;
use App\Models\Employee;
use App\Models\Rent;
use App\Models\Rent_Additional;
use App\Models\Reservation;
use App\Models\Reservation_Additional;
use App\Models\User;
use App\Models\User_Reminder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder {
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run() {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        
$users = [
    [
        'email' => 'MohammadSaeed@gmail.com',
        'full_name' => ' محمد رياض  سراقبي   ',
        'address' => 'الزاهرة الجديدة ',
        'type' => 'Normal',
        'gender' => 'ذكر',
        // 'rate' => 4,
        'password' => Hash::make(12345678), //'$2y$10$vu.kfVLdlF/aCyVaPrKC4e96OS6VmFed.
        'birth_date' => "1991-1-1",
        'father_name' => "سعيد",
        'mother_name' => "قمر",
        'phone_number' => 6332748,
        'mobile_number' => 991166387,
        'license_expiry_date' => "2026-9-17",
        'driving_license_number' => 874900,
        'national_identity_number' => 10010400226,
    ],
    [
        'full_name' => 'محمد اسماعيل  بني عامر',
        'email' => 'MohammadEssmail@gmail.com',
        'address' => 'فندق الماجد',
        'type' => 'Normal',
        // 'rate' => 3.5,
        'gender' => 'ذكر',
        'password' => Hash::make(12373478), //'$2y$10$vu.kfVLdlF/aCyVaPrKC4e96OS6VmFed.
        'birth_date' => '1989-3-22',
        'father_name' => "عبد الله",
        'mother_name' => "ابتسام",
        'phone_number' => 2222229,
        'mobile_number' => 971052025,
        'license_expiry_date' => "2024-7-20",
        'driving_license_number' => 051367,
        'national_identity_number' => 798267325,
    ],
    [
        'full_name' => 'عبد القادرشعيب',
        'email' => 'Abd@gmail.com',
        'address' => 'ضاحية قادسيا',
        'type' => 'VIP',
        'gender' => 'ذكر',
        // 'rate' => 2,
        'password' => Hash::make(12345678), //'$2y$10$vu.kfVLdlF/aCyVaPrKC4e96OS6VmFed
        'birth_date' => '1967-5-13',
        'father_name' => "محمد",
        'mother_name' => "منيرة الشيخ",
        'phone_number' => 993361137,
        'mobile_number' => 893479,
        'license_expiry_date' => '2030-8-2',
        'driving_license_number' => 263200,
        'national_identity_number' => 10081601029,
    ],
    [
        'email' => 'Rafah@gmail.com',
        'full_name' => 'رفاه الحلبي',
        'address' => 'كفر سوسة',
        'type' => 'Normal',
        'gender' => 'أنثى',
        // 'rate' => 4,
        'password' => Hash::make(12345678), //'$2y$10$vu.kfVLdlF/aCyVaPrKC4e96OS6VmFed.
        'birth_date' => "1983-1-15",
        'father_name' => "محمد ياسر",
        'mother_name' => " ندى الكسم",
        'phone_number' => 6410144,
        'mobile_number' => 94466266,
        'license_expiry_date' => "2031-1-15",
        'driving_license_number' => 586716,
        'national_identity_number' => 01010103406,
    ],
    [
        'full_name' => 'أنس  الخيمي',
        'email' => 'Anas@gmail.com',
        'address' => 'الغزلانية',
        'type' => 'Normal',
        // 'rate' => 3.5,
        'gender' => 'ذكر',
        'password' => Hash::make(12373478), //'$2y$10$vu.kfVLdlF/aCyVaPrKC4e96OS6VmFed.
        'birth_date' => '1974-2-1',
        'father_name' => "فاروق",
        'mother_name' => "وفاء",
        'phone_number' => 9537886,
        'mobile_number' => 999537886,
        'license_expiry_date' => "2030-2-15",
        'driving_license_number' => 185263,
        'national_identity_number' => 010105431,
    ],
    [
        'full_name' => 'شادي  العدس',
        'email' => 'Shady@gmail.com',
        'address' => 'معظمية',
        'type' => 'VIP',
        'gender' => 'ذكر',
        // 'rate' => 2,
        'password' => Hash::make(12345678), //'$2y$10$vu.kfVLdlF/aCyVaPrKC4e96OS6VmFed
        'birth_date' => '1978-4-8',
        'father_name' => "نزار",
        'mother_name' => "هيام",
        'phone_number' => 21345674,
        'mobile_number' => 936089987,
        'license_expiry_date' => '2028-3-10',
        'driving_license_number' => 589942,
        'national_identity_number' => 11040229711,
    ],
    [ //////////////////////////////////////
        'email' => 'Adeeb@gmail.com',
        'full_name' => 'أديب  أشرف',
        'address' => 'شارع بغداد',
        'type' => 'Black_List',
        'gender' => 'ذكر',
        // 'rate' => 4,
        'password' => Hash::make(12345678), //'$2y$10$vu.kfVLdlF/aCyVaPrKC4e96OS6VmFed.
        'birth_date' => "1981-9-15",
        'father_name' => "علي",
        'mother_name' => "إيمان",
        'phone_number' => 6410144,
        'mobile_number' => 948880011,
        'license_expiry_date' => "2026-5-1",
        'driving_license_number' => 60467,
        'national_identity_number' => 10010201347,
    ],
    [
        'full_name' => 'وائل إسكاف',
        'email' => 'Wael@gmail.com',
        'address' => 'صحنايا',
        'type' => 'Normal',
        // 'rate' => 3.5,
        'gender' => 'ذكر',
        'password' => Hash::make(12373478), //'$2y$10$vu.kfVLdlF/aCyVaPrKC4e96OS6VmFed.
        'birth_date' => '1973-4-22',
        'father_name' => "محمد",
        'mother_name' => "فاطمة",
        'phone_number' => 2222229,
        'mobile_number' => 987654321,
        'license_expiry_date' => "2027-3-6",
        'driving_license_number' => 246810,
        'national_identity_number' => 10090800567,
    ],
    [
        'full_name' => 'عمر  العبد ',
        'email' => 'Omar@gmail.com',
        'address' => 'الزاهرة الجديدة',
        'type' => 'Normal',
        'gender' => 'ذكر',
        // 'rate' => 2,
        'password' => Hash::make(12345678), //'$2y$10$vu.kfVLdlF/aCyVaPrKC4e96OS6VmFed
        'birth_date' => '1978-7-26',
        'father_name' => "حسين",
        'mother_name' => "نهلة الحميدي",
        'phone_number' => 2345674,
        'mobile_number' => 96862020,
        'license_expiry_date' => '2028-3-3',
        'driving_license_number' => 213457,
        'national_identity_number' => 3245678909,
    ],
    [
        'full_name' => 'ناصر  الحميدي ',
        'email' => 'Naser@gmail.com',
        'address' => 'ميدان كورنيش',
        'type' => 'Normal',
        'gender' => 'ذكر',
        // 'rate' => 2,
        'password' => Hash::make(12345678), //'$2y$10$vu.kfVLdlF/aCyVaPrKC4e96OS6VmFed
        'birth_date' => '1988-9-3',
        'father_name' => "أحمد",
        'mother_name' => "ثناء حاجي",
        'phone_number' => 2345674,
        'mobile_number' => 933945535,
        'license_expiry_date' => '2026-4-6',
        'driving_license_number' => 301910,
        'national_identity_number' => 1033200251,
    ],
    [
        'full_name' => 'زهير حاحي',
        'email' => 'Zohar@gmail.com',
        'address' => 'مشروع دمر',
        'type' => 'Normal',
        // 'rate' => 3.5,
        'gender' => 'ذكر',
        'password' => Hash::make(12373478), //'$2y$10$vu.kfVLdlF/aCyVaPrKC4e96OS6VmFed.
        'birth_date' => '1978-3-5',
        'father_name' => "أحمد",
        'mother_name' => "نهلة الحميدي",
        'phone_number' => 2247229,
        'mobile_number' => 987654321,
        'license_expiry_date' => "2024-7-7",
        'driving_license_number' => 34567,
        'national_identity_number' => 9010101382,
    ],
    [
        'full_name' => 'ياسين  خلف ',
        'email' => 'yasein@gmail.com',
        'address' => 'ميدان كورنيش',
        'type' => 'Black_List',
        'gender' => 'ذكر',
        // 'rate' => 2,
        'password' => Hash::make(12345678), //'$2y$10$vu.kfVLdlF/aCyVaPrKC4e96OS6VmFed
        'birth_date' => '1999-4-8',
        'father_name' => "رشيد",
        'mother_name' => "ماجدةعواد",
        'phone_number' => 2345674,
        'mobile_number' => 995043351,
        'license_expiry_date' => '2030-8-2',
        'driving_license_number' => 110066,
        'national_identity_number' => 1010100989,
    ],
//
];
User::insert($users);


        $updatedDate = Carbon::now();

        // TODO: update created at values
        $cars = [
            [
                'image' => "car1-1.jpg",
                'key' => 357073299666343,
                'type' => 'تويتا',
                'daily_fee' => 500000,
                'color' => 'ابيض',
                'class' => 'عامة معدة للتأجير بدون سائق',
                'model' => 'كامري',
                'owner' => 'شركة الإرتقاء للتجارة',
                'fuel_Type' => 'بنزين',
                'vehicle_code' => 1100671571,
                'plate_number' => 499935,
                'seats_number' => 4,
                'engine_number' => 'G4FGHH 681843',
                'manufacture_year' => 2012,
                'check_date' => '2024-7-22',
                'chaseh_number' => 'JMYSRCY2A9U 706834',
                'insurance_contract_number' => '000812357',
                'insurance_contract_write_date' => Carbon::create(2022, 9, 4, 13, 37, 3),
                'insurance_company_name' => 'المؤسسة العامة السورية للتأمين',
                'automatic' => 1,
                'navigation_system' => 1,
                'sunroof' => 1,
                'four_wheel_drive' => 0,
                'need_maintenance' => 0,
                // 'note' => '',
                'description' => null,
                'guarantee_fee' => 500000,
                'created_at' => '2018-1-1',
                'updated_at'=> $updatedDate//'2018-1-1',//DB::raw('YEAR(CURRENT_TIMESTAMP)');
            ],
            [
                'image' => "car2-1.jpg",
                'key' => 357073293152352,
                'type' => 'كيا',
                'daily_fee' => 200000,
                'color' => 'فضي',
                'class' => 'عامة معدة للتأجير بدون سائق',
                'model' => 'سورينتو',
                'owner' => 'شركة الإرتقاء للتجارة',
                'fuel_Type' => 'بنزين',
                'vehicle_code' => 1100671852,
                'plate_number' => 499343,
                'seats_number' => 6,
                'engine_number' => 'K3LSJF 423689', //////////string
                'manufacture_year' => 2018,
                'check_date' => '2022-3-2',
                'chaseh_number' => 'JMYSRCY2A9U 706835',
                'insurance_contract_number' => '000812358', ////////////// wuuuut
                'insurance_contract_write_date' => Carbon::create(2023, 4, 20, 13, 37, 3),
                'insurance_company_name' => 'الاتحاد السوري لشركات التأمين',
                'automatic' => 1,
                'navigation_system' => 1,
                'sunroof' => 0,
                'four_wheel_drive' => 1,
                'need_maintenance' => 0,
                // 'note' => '',
                'description' => null,
                'guarantee_fee' =>  700000,
                'created_at' => '2019-11-11',
                'updated_at'=> $updatedDate//'2018-1-1',//DB::raw('YEAR(CURRENT_TIMESTAMP)');
            ],
            [
                'image' => "car3-1.jpg",
                'key' => 357073299666346,
                'type' => 'سوبارو',
                'daily_fee' => 300000,
                'color' => 'اسود',
                'class' => 'عامة معدة للتأجير بدون سائق',
                'model' => 'امبيراز',
                'owner' => 'شركة الإرتقاء للتجارة',
                'fuel_Type' => 'بنزين',
                'vehicle_code' => 1100671579,
                'plate_number' => 499937,
                'seats_number' => 3,
                'engine_number' => 'G4FGHH 681846', //////////string
                'manufacture_year' => 2010,
                'check_date' => '2024-7-22',
                'chaseh_number' => 'JMYSRCY2A9U 706837',
                'insurance_contract_number' => '000812360', ////////////// wuuuut
                'insurance_contract_write_date' => Carbon::create(2023, 10, 20, 13, 37, 3),
                'insurance_company_name' => 'المؤسسة العامة السورية للتأمين',
                'automatic' => 0,
                'navigation_system' => 1,
                'sunroof' => 1,
                'four_wheel_drive' => 1,
                'need_maintenance' => 0,
                // 'note' => '',
                'description' => 'a great car',
                'guarantee_fee' => 400000,
                'created_at' => '2020-6-21',
                'updated_at'=> $updatedDate//'2018-1-1',//DB::raw('YEAR(CURRENT_TIMESTAMP)');
            ],
            [
                'image' => "car4-1.jpg",
                'key' => 357073299666948,
                'type' => 'هونداي',
                'daily_fee' => 300000,
                'color' => 'رمادي',
                'class' => 'عامة معدة للتأجير بدون سائق',
                'model' => 'سيميك',
                'owner' => 'شركة الإرتقاء للتجارة',
                'fuel_Type' => 'بنزين',
                'vehicle_code' => 1100671865,
                'plate_number' => 499086,
                'seats_number' => 3,
                'engine_number' => 'G4FGHH 681853', //////////string
                'manufacture_year' => 2013,
                'check_date' => '2024-9-3',
                'chaseh_number' => 'JMYSRCY2A9U 706462',
                'insurance_contract_number' => '000812642', ////////////// wuuuut
                'insurance_contract_write_date' => Carbon::create(2023, 10, 20, 13, 37, 3),
                'insurance_company_name' => 'المؤسسة العامة السورية للتأمين',
                'automatic' => 0,
                'navigation_system' => 1,
                'sunroof' => 1,
                'four_wheel_drive' => 1,
                'need_maintenance' => 0,
                // 'note' => '',
                'description' => null,
                'guarantee_fee' => 600000,
                'created_at' => '2020-6-21',
                'updated_at'=> $updatedDate//'2018-1-1',//DB::raw('YEAR(CURRENT_TIMESTAMP)');
            ],
            [
                'image' => "car5-1.jpg",
                'key' => 357073299668748,
                'type' => 'شانجان',
                'daily_fee' => 200000,
                'color' => 'احمر',
                'class' => 'عامة معدة للتأجير بدون سائق',
                'model' => 'ايدو',
                'owner' => 'شركة الإرتقاء للتجارة',
                'fuel_Type' => 'بنزين',
                'vehicle_code' => 1140671865,
                'plate_number' => 495086,
                'seats_number' => 3,
                'engine_number' => 'G4FGHH 621853', //////////string
                'manufacture_year' => 2011,
                'check_date' => '2024-8-2',
                'chaseh_number' => 'JSBERCY2A9U 706462',
                'insurance_contract_number' => '000813642', ////////////// wuuuut
                'insurance_contract_write_date' => Carbon::create(2021, 10, 20, 13, 37, 3),
                'insurance_company_name' => 'المؤسسة العامة السورية للتأمين',
                'automatic' => 1,
                'navigation_system' => 1,
                'sunroof' => 0,
                'four_wheel_drive' => 0,
                'need_maintenance' => 0,
                // 'note' => '',
                'description' => null,
                'guarantee_fee' => 800000,
                'created_at' => '2020-6-21',
                'updated_at'=> $updatedDate//'2018-1-1',//DB::raw('YEAR(CURRENT_TIMESTAMP)');
            ],
            [
                'image' => "car6-1.jpg",
                'key' => 227073299668748,
                'type' => 'شوفرليه',
                'daily_fee' => 100000,
                'color' => 'فضي',
                'class' => 'عامة معدة للتأجير بدون سائق',
                'model' => 'كروز',
                'owner' => 'شركة الإرتقاء للتجارة',
                'fuel_Type' => 'بنزين',
                'vehicle_code' => 1149071865,
                'plate_number' => 498886,
                'seats_number' => 3,
                'engine_number' => 'K1FGHH 621853', //////////string
                'manufacture_year' => 2010,
                'check_date' => '2029-10-2',
                'chaseh_number' => 'KEBERCY2A9U 706462',
                'insurance_contract_number' => '000253642', ////////////// wuuuut
                'insurance_contract_write_date' => Carbon::create(2021, 10, 20, 13, 37, 3),
                'insurance_company_name' => 'المؤسسة العامة السورية للتأمين',
                'automatic' => 0,
                'navigation_system' => 1,
                'sunroof' => 0,
                'four_wheel_drive' => 0,
                'need_maintenance' => 0,
                // 'note' => '',
                'description' => 'a good car',
                'guarantee_fee' => 200000,
                'created_at' => '2020-6-21',
                'updated_at'=> $updatedDate//'2018-1-1',//DB::raw('YEAR(CURRENT_TIMESTAMP)');
            ],
            [
                'image' => "car7-1.jpg",
                'key' => 843073299668748,
                'type' => 'مازدا',
                'daily_fee' => 1200000,
                'color' => 'فضي',
                'class' => 'عامة معدة للتأجير بدون سائق',
                'model' => 'زوم',
                'owner' => 'شركة الإرتقاء للتجارة',
                'fuel_Type' => 'بنزين',
                'vehicle_code' => 1149641865,
                'plate_number' => 436886,
                'seats_number' => 3,
                'engine_number' => 'M3BGHH 621853', //////////string
                'manufacture_year' => 2019,
                'check_date' => '2031-10-2',
                'chaseh_number' => 'KNWERCY2A9U 706462',
                'insurance_contract_number' => '000623642', ////////////// wuuuut
                'insurance_contract_write_date' => Carbon::create(2021, 10, 20, 13, 37, 3),
                'insurance_company_name' => 'المؤسسة العامة السورية للتأمين',
                'automatic' => 0,
                'navigation_system' => 1,
                'sunroof' => 0,
                'four_wheel_drive' => 0,
                'need_maintenance' => 0,
                // 'note' => '',
                'description' => 'the best car',
                'guarantee_fee' => 600000,
                'created_at' => '2020-6-21',
                'updated_at'=> $updatedDate//'2018-1-1',//DB::raw('YEAR(CURRENT_TIMESTAMP)');
            ],
        ];
        Car::insert($cars);

        //Employee
        $employees = [
            [
                'type' => "secretary",
                'name' => 'أمل سالم',
                'gender' => 'أنثى',
                'password' => Hash::make(12345678), //'$2y$10$vu.kfVLdlF/aCyVaPrKC4e96OS6VmFed.
                'mobile_number' => 931444541,
                'national_identity_number' => 10031444541,
                'employment_date' => '2022-4-1',
                'employment_termination_date' => '2030-1-1',
            ],
            [
                'type' => "normal",//delivery_officer",
                'name' => 'وائل إسكاف',
                'gender' => 'ذكر',
                'password' => Hash::make("null"), //'$2y$10$vu.kfVLdlF/aCyVaPrKC4e96OS6VmFed.
                'mobile_number' => 981475634,
                'national_identity_number' => 12345678902,
                'employment_date' => '2020-4-22',
                'employment_termination_date' => '2027-4-22',
            ]
            ,
            [
                'type' => "normal",//delivery_officer",
                'name' => 'زاهر إسكاف',
                'gender' => 'ذكر',
                'password' => Hash::make("null"), //'$2y$10$vu.kfVLdlF/aCyVaPrKC4e96OS6VmFed.
                'mobile_number' => 981475634,
                'national_identity_number' => 12345678903,
                'employment_date' => '2020-9-4',
                'employment_termination_date' => '2029-4-22',
            ]
            ,
            [
                'type' => "secretary",//delivery_officer",
                'name' => 'لين محمد ',
                'gender' => 'أنثى',
                'password' => Hash::make(12345678), //'$2y$10$vu.kfVLdlF/aCyVaPrKC4e96OS6VmFed.
                'mobile_number' => 9999999999,
                'national_identity_number' => 12345678904,
                'employment_date' => '2020-4-22',
                'employment_termination_date' => '2031-1-1',
            ]
            ,
            [
                'type' => "admin",//"receiving_officer",
                'name' => 'مجد الأحمد',
                'gender' => 'ذكر',
                'password' => Hash::make(12345678), //'$2y$10$vu.kfVLdlF/aCyVaPrKC4e96OS6VmFed.
                'mobile_number' => 991031005,
                'national_identity_number' => 12345678905,
                'employment_date' => '2000-3-3',
                'employment_termination_date' => '2030-4-22',
            ],
        ];

        Employee::insert($employees);

        //Driver
        $drivers = [
            [
                'name' => 'مهند محمد',
                'driving_license_number' => 373220,
                'license_expiry_date' => '2026-6-25',
            ],
            [
                'name' => 'نضال حسين',
                'driving_license_number' =>187232,
                'license_expiry_date' => '2027-2-24',
            ],
            [
                'name' => ' بشار إيليا',
                'driving_license_number' =>564269,
                'license_expiry_date' => '2028-8-18',
            ],

        ];

        Driver::insert($drivers);


        //  User_Reminder
        $remanders = [
            [
                'fk_user_id' => 1,
                'fk_car_id' => 1,
            ],
            [
                'fk_user_id' => 1,
                'fk_car_id' => 2,
            ],
            [
                'fk_user_id' => 1,
                'fk_car_id' => 3,
            ],
        ];

        User_Reminder::insert($remanders);

        $reservations = [
            [
                'state' => 'قبول',
                'receive_date' => '2023-8-20',
                'delivery_date' => '2023-8-1',
                'delivery_location' => 'مزة جبل',
                'fk_user_id' => 6,
                'fk_car_id' => 3,
                'fk_employee_id' => 1,
                'license_image' => 'licenes.jpg', //
                'driver_name' => '',
                'flight_ticket_or_passport_image' => 'teickt2.jpg', //
                // 'file',
                // 'note',
            ],
            [
                'state' => 'انتظار',
                'receive_date' => '2023-5-22',
                'delivery_date' => '2023-6-1',
                'delivery_location' => 'مطار دمشق الدولي',
                'fk_user_id' => 1,
                'fk_car_id' => 2,
                'fk_employee_id' => 1,
                'license_image' => 'licenes.jpg', //
                'driver_name' => '',
                'flight_ticket_or_passport_image' => 'teickt2.jpg', //
                // 'file',
                // 'note',
            ],
            [
                'state' => 'رفض',
                'receive_date' => '2023-5-22',
                'delivery_date' => '2023-6-1',
                'delivery_location' => 'ميدان كورنيش',
                'fk_user_id' => 8,
                'fk_car_id' => 2,
                'fk_employee_id' => 1,
                'license_image' => 'licenes.jpg', //
                'driver_name' => '',
                'flight_ticket_or_passport_image' => 'teickt2.jpg', //
                // 'file',
                // 'note',
            ],
            [
                'state' => 'قبول',
                'receive_date' => '2023-8-29',
                'delivery_date' => '2023-8-6',
                'delivery_location' => '  ',
                'fk_user_id' => 3,
                'fk_car_id' => 2,
                'fk_employee_id' => 1,
                'license_image' => 'images (1).jpg', //
                'driver_name' => '',
                'flight_ticket_or_passport_image' => 'teickt2.jpg', //
                // 'file',
                // 'note',
            ],
            [
                'state' => 'انتظار',
                'receive_date' => '2023-5-22',
                'delivery_date' => '2023-6-1',
                'delivery_location' => '',
                'fk_user_id' => 5,
                'fk_car_id' => 4,
                'fk_employee_id' => 3,
                'license_image' => 'licenes.jpg', //
                'driver_name' => '',
                'flight_ticket_or_passport_image' => 'teickt2.jpg', //
                // 'file',
                // 'note',
            ],
        ];

        Reservation::insert($reservations);
        $rents = [
            [
                'fk_user_id' => 4,
                'fk_car_id' => 1,
                'fk_employee_id' => 1,
                'state' => 'قبول',
                'receive_date' => '2023-8-23',
                'delivery_date' => '2023-8-2',
                'license_image' => 'licenes.jpg', //
                'driver_name' => 'نضال حسين',
                // 'file',
                // 'note',
            ],
            [
                'fk_user_id' => 8,
                'fk_car_id' => 4,
                'fk_employee_id' => 1,
                'state' => 'مستكمل',
                'receive_date' => '2023-8-30',
                'delivery_date' => '2023-8-20',
                // 'file',
                // 'note',
                'license_image' => 'images (1).jpg',
                'driver_name' => null,
            ]
            ,
            [
                'fk_user_id' => 7,
                'fk_car_id' => 1,
                'fk_employee_id' => 1,
                'state' => 'رفض',
                'receive_date' => '2024-8-16',
                'delivery_date' => '2024-8-1',
                // 'file',
                // 'note',
                'license_image' => 'images (1).jpg',
                'driver_name' => ' ',
            ],
            [
                'fk_user_id' => 10,
                'fk_car_id' => 3,
                'fk_employee_id' => 1,
                'state' => 'انتظار',
                'receive_date' => '2023-6-2',
                'delivery_date' => '2023-6-24',
                // 'file',
                // 'note',
                'license_image' => 'licenes.jpg',
                'driver_name' => null,
            ],

        ];

        Rent::insert($rents);


        //Contract

        $contracts = [
            [
                'note' => 'احذر',
                'write_date' => '2023-8-1',
                'delivery_date' => '2023-8-1',
                'receive_date' => null,//'2023-8-2',
                'end_date' => '2023-8-20',
                'daily_limit' => 200,
                'state' => 1,
                'delivery_odometer' => 8524,
                'receive_odometer' => null,
                'additional_hour_fee' => null,
                'additional_consumption_fee' => null,
                'fk_car_id' => 3,
                'fk_rent_id' => null,
                'fk_reservation_id' => 1,
                'fk_delivery_emp_id' => 2,
                'fk_receive_emp_id' => null,
                'fk_create_emp_id' => 1,
                'fk_modify_emp_id' => null,
                'fk_driver_id' => null,
                'fk_user_id' => 6,
                // 'type' => "online",
            ],
            [
                'note' => 'No comment',
                'write_date' => '2023-8-6',
                'delivery_date' => '2023-8-6',
                'receive_date' => null,
                'end_date' => '2023-8-29',
                'daily_limit' => 200,
                'state' => 1,
                'delivery_odometer' => 6445,
                'receive_odometer' => null,
                'additional_hour_fee' => null,
                'additional_consumption_fee' => null,
                'fk_car_id' => 2,
                'fk_rent_id' => null,
                'fk_reservation_id' => 4,
                'fk_delivery_emp_id' => 2,
                'fk_receive_emp_id' => null,
                'fk_create_emp_id' => 1,
                'fk_modify_emp_id' => null,
                'fk_driver_id' => 1,
                'fk_user_id' => 1,
                // 'type' => "online",
            ],
            [
                'note' => 'No comment',
                'write_date' => '2023-6-2',
                'delivery_date' => '2023-6-2',
                'receive_date' =>  '2023-6-5',
                'end_date' => '2023-6-5',
                'daily_limit' => 200,
                'state' => 0,
                'delivery_odometer' => 9234,
                'receive_odometer' => 12984,
                'additional_hour_fee' => 100000,
                'additional_consumption_fee' => null,
                'fk_car_id' => 1,
                'fk_rent_id' => null,
                'fk_reservation_id' => null,
                'fk_delivery_emp_id' => 2,
                'fk_receive_emp_id' => 2,
                'fk_create_emp_id' => 1,
                'fk_modify_emp_id' => 1,
                'fk_driver_id' => 2,
                'fk_user_id' => 2,
                // 'type' => "offline",
            ],
            [
                'note' => 'No comment',
                'write_date' => '2023-8-20',
                'delivery_date' => '2023-8-20',
                'receive_date' => null,
                'end_date' => '2023-8-30',
                'daily_limit' => 200,
                'state' => 1,
                'delivery_odometer' => 6445,
                'receive_odometer' => null,
                'additional_hour_fee' => null,
                'additional_consumption_fee' => null,
                'fk_car_id' => 4,
                'fk_rent_id' => 2,
                'fk_reservation_id' => null,
                'fk_delivery_emp_id' => 2,
                'fk_receive_emp_id' => null,
                'fk_create_emp_id' => 1,
                'fk_modify_emp_id' => null,
                'fk_driver_id' => null,
                'fk_user_id' => 8,
                // 'type' => "offline",
            ],
        ];

        Contract::insert($contracts);

        $additionals = [
            [
                'name' => 'كرسي أطفال',
                'price' => 25000,
            ],
            [
                'name' => 'مطفأة حريق',
                'price' => 20000,
            ],
            [
                'name' => 'إطار احتياطي',
                'price' => 35000,
            ],
            [
                'name' => 'عدة إسعافات أولية ',
                'price' => 20000,
            ],
        ];

        Additional::insert($additionals);

        $rent_additionals = [
            ['fk_additional_id' => 1,
                'fk_rent_id' => 1,
            ]
            ,
            [
                'fk_additional_id' => 2,
                'fk_rent_id' => 1,
            ],
        ];

        Rent_Additional::insert($rent_additionals);

        $reservation_additionals = [
            [

                'fk_additional_id' => 1,
                'fk_reservation_id' => 1,
            ],
            [
                'fk_additional_id' => 2,
                'fk_reservation_id' => 1,
            ],
        ];

        Reservation_Additional::insert($reservation_additionals);

        $car_images = [
            [

                'fk_car_id' => 1,
                'image' => 'car1-2.jpg',
            ],
            [
                'fk_car_id' => 1,
                'image' => 'car1-3.jpg',
            ],
            [
                'fk_car_id' => 1,
                'image' => 'car1-4.jpg',
            ],
            [
                'fk_car_id' => 2,
                'image' => 'car2-2.jpg',
            ],
            [
                'fk_car_id' => 2,
                'image' => 'car2-3.jpg',
            ],
            [
                'fk_car_id' => 2,
                'image' => 'car2-4.jpg',
            ],
            [
                'fk_car_id' => 2,
                'image' => 'car2-5.jpg',
            ],
            [
                'fk_car_id' => 3,
                'image' => 'car3-2.jpg',
            ],
            [
                'fk_car_id' => 3,
                'image' => 'car3-3.jpg',
            ],
            [
                'fk_car_id' => 3,
                'image' => 'car3-4.jpg',
            ],
            [
                'fk_car_id' => 3,
                'image' => 'car3-5.jpg',
            ],
            [
                'fk_car_id' => 5,
                'image' => 'car5-2.jpg',
            ],
            [
                'fk_car_id' => 6,
                'image' => 'car6-2.jpg',
            ],
            [
                'fk_car_id' => 7,
                'image' => 'car7-2.jpg',
            ],
            [
                'fk_car_id' => 7,
                'image' => 'car7-3.jpg',
            ],
        ];
        Car_Image::insert($car_images);
    }
}
