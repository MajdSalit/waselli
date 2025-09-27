<?php

namespace Database\Seeders;
use App\Models\Store;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class StoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Store::create([
        'name'=>'wala atyab',
        'description'=>'الجودة شعارنا و الرخص في اسعارنا',
        'category'=>'bakery',
        'address'=>'jaramana',
        'contact'=>'123-456-7890',
        'adminId'=>'1',
    ]);
    Store::create([
        'name'=>'Road House',
        'description'=>'this is a fast food store',
        'category'=>'fast food',
        'address'=>'mazzeh',
        'contact'=>'123-456-7890',
        'adminId'=>'2',
    ]);
    Store::create([
        'name'=>'AL zain',
        'description'=>'this is a shawarma store',
        'category'=>'shawarma',
        'address'=>'jaramana',
        'contact'=>'123-456-7890',
        'adminId'=>'3',
    ]);
    Store::create([
        'name'=>'Hyper Market',
        'description'=>'this is a store',
        'category'=>'store',
        'address'=>'jaramana',
        'contact'=>'123-456-7890',
        'adminId'=>'4',
    ]);
    Store::create([
        'name'=>'Top Market',
        'description'=>'أرجل دكانة بسوريا',
        'category'=>'store',
        'address'=>'jaramana',
        'contact'=>'123-456-7890',
        'adminId'=>'5',
    ]);
    Store::create([
        'name'=>'Nabeel Nafeeseh',
        'description'=>'this is an arabic desserts store',
        'category'=>'arabic desserts',
        'address'=>'al qusor',
        'contact'=>'123-456-7890',
        'adminId'=>'6',
    ]);

    }
}
