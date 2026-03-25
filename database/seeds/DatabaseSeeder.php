<?php

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\TypeTelephone;
use App\Models\TypeOfComponent;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(UsersTableSeeder::class);

        User::create([
            'id' => 1,
            'username' => "admin",
            'email' => "admin@WishesFountain.com",
            'password' => bcrypt("admin"),
            'name' => "Administrador",
            'last_name' => "General",
            'address' => "Dirección",
            'status' => 1
        ]);

        TypeTelephone::create([
            'name' => "Celular"
        ]);

    }
}
