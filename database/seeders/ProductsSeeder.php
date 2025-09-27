<?php

namespace Database\Seeders;

use App\Models\Store;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name'=>'meat',
            'description'=>'shaheya lazeeza',
            'price'=>'5000',
            //'photo'=>fake()->url(),
            'amount'=>'50',
            'storeId'=>'1',


        ]);
        Product::create([
            'name'=>'zaatar',
            'description'=>'shaheya lazeeza',
            'price'=>'2000',
            //'photo'=>fake()->url(),
            'amount'=>'50',
            'storeId'=>'1',


        ]);
        Product::create([
            'name'=>'cheese',
            'description'=>'shaheya lazeeza',
            'price'=>'2000',
            //'photo'=>fake()->url(),
            'amount'=>'50',
            'storeId'=>'1',


        ]);
        Product::create([
            'name'=>'iphone 14',
            'description'=>'الي اسس الشركة حومصي كمان',
            'price'=>'20.99',
            //'photo'=>fake()->url(),
            'amount'=>'50',
            'storeId'=>'4',


        ]);
        Product::create([
            'name'=>'samsung s24 ultra',
            'description'=>'flagship',
            'price'=>'10000000',
            //'photo'=>fake()->url(),
            'amount'=>'50',
            'storeId'=>'4',


        ]);
        Product::create([
            'name'=>"zaatar halabi",
            'description'=>'أصلو حومصي كمان',
            'price'=>'15000',
            //'photo'=>fake()->url(),
            'amount'=>'50',
            'storeId'=>'5',


        ]);
        Product::create([
            'name'=>"متة خارطة",
            'description'=>'يتقرقع',
            'price'=>'15000',
            //'photo'=>fake()->url(),
            'amount'=>'50',
            'storeId'=>'5',


        ]);
        Product::create([
            'name'=>'shawarma',
            'description'=>'very delecious و الي اخترعا حومصي',
            'price'=>'20.99',
            //'photo'=>fake()->url(),
            'amount'=>'50',
            'storeId'=>'3',


        ]);
        Product::create([
            'name'=>'burger',
            'description'=>'very delecious',
            'price'=>'30000',
            //'photo'=>fake()->url(),
            'amount'=>'50',
            'storeId'=>'2',


        ]);
        Product::create([
            'name'=>'french fries',
            'description'=>'very delecious',
            'price'=>'20000',
            //'photo'=>fake()->url(),
            'amount'=>'50',
            'storeId'=>'2',


        ]);
        Product::create([
            'name'=>'حلاوة جبن',
            'description'=>'حومصية',
            'price'=>'12000',
            //'photo'=>fake()->url(),
            'amount'=>'50',
            'storeId'=>'6',


        ]);
    }
}
