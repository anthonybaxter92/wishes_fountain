<?php

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ProfilePicturesByUser;
use App\Models\TelephoneByUser;
use App\Models\TypeTelephone;
class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user1 = User::create([
            'username' => "LuisG",
            'email' => "luis_gallegos80@hotmail.com",
            'password' => bcrypt("LuisG_8029"),
            'name' => "Luis",
            'last_name' => "Gallegos",
            'address' => "México",
            'description' => "Módulos: ABAP",
            'status' => 1
        ]);

        ProfilePicturesByUser::create([
            'id_user' => $user1->id,
            'picture_path' => 'dashboard/assets/img/profile_pictures/128.jpg'
        ]);

        TelephoneByUser::create([
            'id_user' => $user1->id,
            'id_type_telephone' => 1,
            'number' => "8114980056"
        ]);

        $user2 = User::create([
            'username' => "EricaS",
            'email' => "Eryckasuga29@gmail.com",
            'password' => bcrypt("EricaS-2902"),
            'name' => "Erica",
            'last_name' => "Suarez",
            'address' => "México",
            'description' => "Módulos: MM, WM y EWM",
            'status' => 1
        ]);

        TelephoneByUser::create([
            'id_user' => $user2->id,
            'id_type_telephone' => 1,
            'number' => "81 1790 7573"
        ]);

        $user3 = User::create([
            'username' => "JorgeG",
            'email' => "jorge.aniver28@gmail.com",
            'password' => bcrypt("JorgeG_2829"),
            'name' => "Jorge",
            'last_name' => "Gutierrez",
            'address' => "México",
            'description' => "Módulos: FI",
            'status' => 1
        ]);

        TelephoneByUser::create([
            'id_user' => $user3->id,
            'id_type_telephone' => 1,
            'number' => "81 1633 6783"
        ]);

        $user4 = User::create([
            'username' => "TadeoZ",
            'email' => "jtadeo.zavala@outlook.com",
            'password' => bcrypt("TadeoZ-0602"),
            'name' => "Tadeo",
            'last_name' => "Zavala",
            'address' => "México",
            'description' => "Módulos: FI (GL,AA,AP) FM, CO",
            'status' => 1
        ]);

        ProfilePicturesByUser::create([
            'id_user' => $user4->id,
            'picture_path' => 'dashboard/assets/img/profile_pictures/6.jpg'
        ]);

        TelephoneByUser::create([
            'id_user' => $user4->id,
            'id_type_telephone' => 1,
            'number' => "(81) 1212 5706"
        ]);

        $user5 = User::create([
            'username' => "VictorC",
            'email' => "lic.victor.castro.rodriguez@hotmail.com",
            'password' => bcrypt("VictorC_1402"),
            'name' => "Victor",
            'last_name' => "Castro",
            'address' => "México",
            'description' => "Módulos: FI (GL,AP,AR,TR,AA)",
            'status' => 1
        ]);

        ProfilePicturesByUser::create([
            'id_user' => $user5->id,
            'picture_path' => 'dashboard/assets/img/profile_pictures/134.jpg'
        ]);

        TelephoneByUser::create([
            'id_user' => $user5->id,
            'id_type_telephone' => 1,
            'number' => "(81) 8704 6214"
        ]);

        $user6 = User::create([
            'username' => "FranciscoH",
            'email' => "Francisco.herrerag@hotmail.com",
            'password' => bcrypt("FranciscoH-1702"),
            'name' => "Francisco",
            'last_name' => "Herrera",
            'address' => "México",
            'description' => "Módulos:  FI,FM",
            'status' => 1
        ]);

        ProfilePicturesByUser::create([
            'id_user' => $user6->id,
            'picture_path' => 'dashboard/assets/img/profile_pictures/132.jpg'
        ]);

        TelephoneByUser::create([
            'id_user' => $user6->id,
            'id_type_telephone' => 1,
            'number' => "(81) 1323 1217"
        ]);

        $user7 = User::create([
            'username' => "VictorM",
            'email' => "victor.martinezloz10@gmail.com",
            'password' => bcrypt("VictorM_9510"),
            'name' => "Victor",
            'last_name' => "Martinez",
            'address' => "México",
            'description' => "Módulos: FM,FI",
            'status' => 1
        ]);

        ProfilePicturesByUser::create([
            'id_user' => $user7->id,
            'picture_path' => 'dashboard/assets/img/profile_pictures/170.jpg'
        ]);

        TelephoneByUser::create([
            'id_user' => $user7->id,
            'id_type_telephone' => 1,
            'number' => "(81) 1484 8795"
        ]);

        $user8 = User::create([
            'username' => "ChristianV",
            'email' => "cvalerio9@hotmail.com",
            'password' => bcrypt("ChristianV-3429"),
            'name' => "Christian",
            'last_name' => "Valerio",
            'address' => "México",
            'description' => "Módulos: AS, PS,MM",
            'status' => 1
        ]);

        ProfilePicturesByUser::create([
            'id_user' => $user8->id,
            'picture_path' => 'dashboard/assets/img/profile_pictures/159.jpg'
        ]);

        TelephoneByUser::create([
            'id_user' => $user8->id,
            'id_type_telephone' => 1,
            'number' => "(81) 8163 6234"
        ]);

        $user9 = User::create([
            'username' => "RobertoB",
            'email' => "Roberto_mbr89@hotmail.com",
            'password' => bcrypt("RobertoB_5402"),
            'name' => "Roberto",
            'last_name' => "Bañales",
            'address' => "México",
            'description' => "Módulos: GL, AP, AR, AA, TR",
            'status' => 1
        ]);

        ProfilePicturesByUser::create([
            'id_user' => $user9->id,
            'picture_path' => 'dashboard/assets/img/profile_pictures/83.jpg'
        ]);

        TelephoneByUser::create([
            'id_user' => $user9->id,
            'id_type_telephone' => 1,
            'number' => "(81) 1321 2354"
        ]);

        $user10 = User::create([
            'username' => "MiguelE",
            'email' => "m_elizalde_mo36@hotmail.com",
            'password' => bcrypt("MiguelE-4136"),
            'name' => "Miguel",
            'last_name' => "Elizalde",
            'address' => "México",
            'description' => "Módulos: FI(AP, AR, AF,GL, BANCOS)",
            'status' => 1
        ]);

        TelephoneByUser::create([
            'id_user' => $user10->id,
            'id_type_telephone' => 1,
            'number' => "(55) 4511 3241"
        ]);

        $user11 = User::create([
            'username' => "NancyV",
            'email' => "nancyjoey.vazquez@gmail.com",
            'password' => bcrypt("NancyV_2829"),
            'name' => "Nancy",
            'last_name' => "Vazquez",
            'address' => "México",
            'description' => "Módulos: FI,TRM",
            'status' => 1
        ]);

        ProfilePicturesByUser::create([
            'id_user' => $user11->id,
            'picture_path' => 'dashboard/assets/img/profile_pictures/91.jpg'
        ]);

        TelephoneByUser::create([
            'id_user' => $user11->id,
            'id_type_telephone' => 1,
            'number' => "(81) 1082 7328"
        ]);

        $user12 = User::create([
            'username' => "BillW",
            'email' => "billwest002@gmail.com",
            'password' => bcrypt("BillW-3702"),
            'name' => "Bill",
            'last_name' => "West",
            'address' => "USA",
            'description' => "Módulos: FIORI,QM,ABAP",
            'status' => 1
        ]);

        TelephoneByUser::create([
            'id_user' => $user12->id,
            'id_type_telephone' => 1,
            'number' => "811 498 0056"
        ]);
        
    }
}
