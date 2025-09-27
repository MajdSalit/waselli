<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Store;
use App\Models\Product;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\TryCatch;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class superAdminController extends Controller
{
   

public function showStores(){
    try {
//getting stores
        $stores=Store::all();
//returning stores
        return response()->json([
            'status'=>true,
            'data'=>$stores
        ]);
        }catch (\Throwable $th) { 
            return response()->json([ 
            'status' => 'false', 
            'data' => $th->getMessage()
            ], 500); 
        }
}

public function showStoreProducts($storeId){
    try {
    //getting products
    $products=Product::where('storeId',$storeId)->get();
    //returning products
    return response()->json([
    'status'=>true,
    'data'=>$products
    ]);
    }catch (\Throwable $th) { 
        return response()->json([ 
        'status' => 'false', 
        'data' => $th->getMessage()
        ], 500); 
    }
}

public function createStore(Request $request){
    try {
// entering the required fields by the super admin 
        $validatedData=$request->validate([
        'name'=>'required|string|max:255',
        'description'=>'nullable|string|max:255',
        'address'=>'required|string|max:255',
        'category'=>'nullable|string|max:255',
        'contact'=>'nullable|string|max:255',
        'photo'=>'image|mimes:jpeg,png,jpg,svg|max:20480',
        'adminName'=>'required|string|max:255|regex:/^[a-zA-Z]+$/',
        'adminLastName'=>'required|string|max:255|regex:/^[a-zA-Z]+$/',
        'adminPhoneNumber'=>'required|string|regex:/^\+?[0-9\s\-]{10,15}$/|unique:users,phoneNumber',
        'adminPassword'=>'required|string|min:8|confirmed',
        ]);

//handling the photo url
        if ($request->hasFile('photo')) { 
            $path = $request->file('photo')->store('photos','public'); 
            $validatedData['photo'] = url('/' . $path);
        }else { 
            $validatedData['photo'] = null; 
        }

//creating the store in the database
        $store =Store::create($validatedData);
//creating the admin
        $admin=User::create([
            'name' => $request->adminName,
            'lastName' => $request->adminLastName,
            'phoneNumber' => $request->adminPhoneNumber,
            'password' => Hash::make($request->adminPassword),
            'role'=>'admin'
        ]);
//returning a meassage
        return response()->json([ 
            'message' => 'Store created successfully!', 
            'store' => $store,
            'admin'=>$admin
            ], 201);
        }catch (\Throwable $th) { 
        return response()->json([ 
            'status' => 'false', 
            'data' => $th->getMessage()
        ], 500); 
        }
    }

public function updateStore(Request $request, $id){
    try {
        //find the store by its id
        $newData=Store::find($id);
        $request->validate([
            'name'=>'string|max:255',
            'description'=>'string|max:255',
            'address'=>'string|max:255',
            'category'=>'string|max:255',
            'contact'=>'string|max:255',
            'photo'=>'image|mimes:jpeg,png,jpg,svg|max:20480', 
        ]);
            
        if($request->hasFile('photo')){
            $path=$request->file('photo')->store('photos','public');
            $newData->photo=$path;
            //$newData->photo = url('storage/' . $path);
        }
        if ($newData->photo && !str_starts_with($newData->photo, 'http://') && !str_starts_with($newData->photo, 'https://')) {
            $newData->photo = url('/' . $newData->photo);
        }
        if($request->name){
            $newData->name=$request->name;
        }
        if($request->description){
            $newData->description=$request->description;
        }
        if($request->address){
            $newData->address=$request->address;
        }
        if($request->category){
            $newData->category=$request->category;
        }
        if($request->contact){
            $newData->contact=$request->contact;
        }
        if($request->location){
            $newData->location=$request->location;
        }
        //$newData->photo=$newData->photo ? url('storage/'.$newData->photo):null;
        $newData->save();

        return response()->json([ 
            'message' => 'Store updated successfully!', 
            'store' => $newData, 
        ], 201);
    }catch (\Throwable $th) { 
        return response()->json([ 
            'status' => 'false', 
            'data' => $th->getMessage()
        ], 500); 
    }

}

public function deleteStore($storeId){
    try {
        $store=Store::find($storeId);
        $store->delete();
        $storeProducts=Product::where('storeId',$storeId)->delete();
        $user=User::where('id',$store->adminId)->delete();
    return response()->json([
        'message' => 'store and its telated stuff got deleted from the system successfully !!!'
         ], 200); 

    }catch (\Throwable $th) { 
        return response()->json([ 
            'status' => 'false', 
            'data' => $th->getMessage()
        ], 500); 
    }
    
}

public function deleteUser($userId){
    try {
        $user=User::find($userId);
        $user->delete();

    return response()->json([
        'message' => 'user deleted from the system successfully !!!'
         ], 200); 
    }catch (\Throwable $th) { 
        return response()->json([ 
            'status' => 'false', 
            'data' => $th->getMessage()
        ], 500); 
    }
}
public function createDilivery(Request $request){
    try {
        //validation
        $validateUser=Validator::make($request->all(),
        [
            'name'=>'required|string|max:255|regex:/^[a-zA-Z]+$/',
            'lastName'=>'required|string|max:255|regex:/^[a-zA-Z]+$/',
            'phoneNumber'=>'required|string|regex:/^\+?[0-9\s\-]{10,15}$/|unique:users,phoneNumber',
            'password'=>'required|string|min:8|confirmed',
        ]);

        if($validateUser->fails()){
            return response()->json([
                'status'=>'false',
                'message'=>'validation error',
                'errors'=>$validateUser->errors()
            ],404);
        }
//creating user
        $user=User::create([
            'name' => $request->name,
            'lastName' => $request->lastName,
            'phoneNumber' => $request->phoneNumber,
            'password' => Hash::make($request->password),
            'role'=>'dilivery'
        ]);
//success message
    return response()->json([
        'message' => 'Dilvery has been created successfully'
         ], 200); 
    }catch (\Throwable $th) { 
        return response()->json([ 
            'status' => 'false', 
            'data' => $th->getMessage()
        ], 500); 
    }
}
}
