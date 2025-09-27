<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //\App\Models\User::factory(20)->create();
        //creating a super admin, because the super admin should be already registerd

        User::create([
       'name'=>'Majd',
       'lastName'=>'Salit',
       'phoneNumber'=>'0940762515',
       'password'=>Hash::make('12345678'),
       'role'=>'admin',
       'government'=>'damascus',
       'locationDescription'=>'meow',
    ]);

        User::create([
       'name'=>'Majd',
       'lastName'=>'Salit',
       'phoneNumber'=>'0940762516',
       'password'=>Hash::make('12345678'),
       'role'=>'admin',
       'government'=>'damascus',
       'locationDescription'=>'meow',
    ]);

        User::create([
       'name'=>'Majd',
       'lastName'=>'Salit',
       'phoneNumber'=>'0940762517',
       'password'=>Hash::make('12345678'),
       'role'=>'admin',
       'government'=>'damascus',
       'locationDescription'=>'meow',
    ]);

        User::create([
       'name'=>'Majd',
       'lastName'=>'Salit',
       'phoneNumber'=>'0940762518',
       'password'=>Hash::make('12345678'),
       'role'=>'admin',
       'government'=>'damascus',
       'locationDescription'=>'meow',
    ]);
    
        User::create([
       'name'=>'Majd',
       'lastName'=>'Salit',
       'phoneNumber'=>'0940762519',
       'password'=>Hash::make('12345678'),
       'role'=>'admin',
       'government'=>'damascus',
       'locationDescription'=>'meow',
    ]);

        User::create([
       'name'=>'Majd',
       'lastName'=>'Salit',
       'phoneNumber'=>'0940762525',
       'password'=>Hash::make('12345678'),
       'role'=>'admin',
       'government'=>'damascus',
       'locationDescription'=>'meow',
    ]);

    User::create([
        'name'=>'Majd',
        'lastName'=>'Salit',
        'phoneNumber'=>'0940762500',
        'password'=>Hash::make('12345678'),
        'role'=>'customer',
        'government'=>'damascus',
        'locationDescription'=>'meow',
     ]);

    User::create([
        'name'=>'Majd',
        'lastName'=>'Salit',
        'phoneNumber'=>'0940762510',
        'password'=>Hash::make('12345678'),
        'role'=>'customer',
        'government'=>'damascus',
        'locationDescription'=>'meow',
     ]);

    User::create([
        'name'=>'Majd',
        'lastName'=>'Salit',
        'phoneNumber'=>'0940762520',
        'password'=>Hash::make('12345678'),
        'role'=>'customer',
        'government'=>'damascus',
        'locationDescription'=>'meow',
     ]);

    User::create([
        'name'=>'Majd',
        'lastName'=>'Salit',
        'phoneNumber'=>'0940762530',
        'password'=>Hash::make('12345678'),
        'role'=>'customer',
        'government'=>'damascus',
        'locationDescription'=>'meow',
     ]);

    User::create([
        'name'=>'Majd',
        'lastName'=>'Salit',
        'phoneNumber'=>'0940762540',
        'password'=>Hash::make('12345678'),
        'role'=>'customer',
        'government'=>'damascus',
        'locationDescription'=>'meow',
     ]);
     
     User::create([
         'name'=>'Majd',
         'lastName'=>'Salit',
         'phoneNumber'=>'0940762549',
         'password'=>Hash::make('12345678'),
         'role'=>'dilivery',
         'government'=>'damascus',
         'locationDescription'=>'meow',
      ]);

}
}

