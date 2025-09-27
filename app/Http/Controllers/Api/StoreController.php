<?php

namespace App\Http\Controllers\api;

use App\Models\Order;
use App\Models\Store;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class StoreController extends Controller
{
    
    public function createStore(Request $request){
        try{
//validation
        $validateStore=Validator::make($request->all(),
        [
            'name'=>'required|string|max:255',
            'description'=>'required|text',
            'contact'=>'required|string|regex:/^\+?[0-9\s\-]{10,15}$/',
            'address'=>'required|string|max:255',
        ]);

        if($validateStore->fails()){
            return response()->json([
                'status'=>'false',
                'message'=>'validation error',
                'errors'=>$validateStore->errors()
            ],401);
        }
//creating a store
        $user=Store::create([
            'name' => $request->name,
            'description' => $request->description,
            'contact' => $request->contact,
            'address' => $request->address
        ]);
//success message
        return response()->json([
            'status'=>true,
            'message'=>'user created successfully',
            'token'=>$user->createToken("API TOKEN")->plainTextToken
        ],200);
    }
    catch(\Throwable $th){
        return response()->json([
            'status'=>'false',
            'message'=>$th->getMessage()
        ],500);
    }
    }

    public function listAllStores(){
        try{
            $locale=App::getLocale();
//getting stores
            $stores=Store::with(['store_translations' => function($query) use($locale){
                $query->where('locale',$locale);
            }
        ])->get();
        //return $stores;
        //$stores=Store::all();
//returning stores
            return response()->json([
                'status'=>true,
                'data'=>$stores,
            ]);
        }
        catch(\Throwable $th){
            return response()->json([
            'status'=>false,
            'message'=>$th->getMessage()
            ],500);
        }
    }

    public function showProducts($storeId){
        try{
//getting products
        $products=Product::where('storeId',$storeId)->get();
//returning products
        return response()->json([
            'status'=>true,
            'data'=>$products
        ]);
        }
        catch(\throwable $th){
            return response()->json([
                'status'=>false,
                'message'=>$th->getMessage()
            ],500);
        }
    }

public function getProductData($productId)
{
    try {
        // Get the current locale
        $locale = App::getLocale();
        // Log the current locale 
        //Log::info('Current locale: ' . $locale);
        // Get the product by its id with its translations
        $product = Product::with(['product_translations' => function($query) use ($locale) {
            $query->where('locale', $locale);
        }])->findOrFail($productId);

        // return $product

        // Extract the translated fields or fallback to the default ones
        $translatedName = $product->product_translations->first()->name ?? $product->name;
        $translatedDescription = $product->product_translations->first()->description ?? $product->description;

        // Return the product data with translated fields
        return response()->json([
            'status' => true,
            'data' => [
                'id' => $product->id,
                'name' => $translatedName,
                'description' => $translatedDescription,
                'price' => $product->price,
                'photo' => $product->photo,
                'amount' => $product->amount,
                'storeId' => $product->storeId,
                'created_at' => $product->created_at,
                'updated_at' => $product->updated_at,
            ]
        ]);
    } catch (\Throwable $th) {
        return response()->json([
            'status' => false,
            'message' => $th->getMessage()
        ], 500);
    }
}


    public function searchStores($storeName){
        try{
        //getting the store
        $storesId=Store::where('name','like',"%{$storeName}%")->pluck('id');
        foreach($storesId as $Id){
            $storesName[]=Store::where('id',$Id)->pluck('name');
        }
        //returning the data
        return response()->json([
            'status'=>'true',
            'IDs'=>$storesId,
            'storesNames'=>$storesName
        ]);
    }catch(\Throwable $th){
        return response()->json([
            'status'=>'false',
            'data'=>$th->getMessage()
        ],500);
    }
    }

    public function searchProducts($productName){
        try{
        //getting the product
        $productsId=Product::where('name','like',"%{$productName}%")->pluck('id');
        foreach($productsId as $Id){
            $productsNames[]=Product::where('id',$Id)->pluck('name');
        }
        //returning the data
        return response()->json([
            'status'=>'true',
            'IDs'=>$productsId,
            'productsNames'=>$productsNames
        ]);
    }catch(\Throwable $th){
        return response()->json([
            'status'=>'false',
            'data'=>$th->getMessage()
        ],500);
    }
    }



}
