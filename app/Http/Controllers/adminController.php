<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Store;
use App\Models\Product;
use App\Models\Voucher;
use App\Rules\AdminRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;
use App\Notifications\OrderStatusChanged;
use Illuminate\Support\Facades\Validator;


class adminController extends Controller
{
    public function showStoreProducts(){
        try{
//getting the the user
            //$admin=Auth::user();
            //$adminId=Auth::id();
            $storeId=Store::where('adminId',userId())->pluck('id');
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

    public function createProduct(Request $request){
        try{
//getting the the user
        //$admin=Auth::user();
        //$adminId = userId();
//validating the data
        $validateProduct=Validator::make($request->all(),
        [
            'name'=>'required|string|max:255',
            'description'=>'required|string|max:255',
            'price'=>'required|numeric|min:0',
            'amount'=>'required|integer|min:1',
            'photo'=>'nullable|image|mimes:jpeg,png,jpg,svg|max:20480'
        ]);

        if($validateProduct->fails()){
            return response()->json([
                'status'=>'false',
                'message'=>'validation error',
                'errors'=>$validateProduct->errors()
            ],401);
        }

//getting the admin store
        $adminStoreId=Store::where('adminId',userId())->pluck('id')->first();
//creating the product
        $product=Product::create([
            'name'=>$request->name,
            'description'=>$request->description,
            'price'=>$request->price,
            'amount'=>$request->amount,
            'storeId'=>$adminStoreId,
        ]);
//saving the photo
        if ($request->hasFile('photo')){ 
            $path = $request->file('photo')->store('photos','public');
            $product->photo= url('/' . $path); 
        }else{ 
            $path = null;
        }


        $product->save();
//returning the response
        return response()->json([
            'status'=>true,
            'data'=>$product,
            'message'=>'product has been added successfully!'
        ]);
    }catch(\Throwable $th){
        return response()->json([
            'status'=>false,
            'message'=>$th->getMessage()
        ],500);
    }
    }

    public function showStoreStats(){
        try{
//getting the the user
                $admin=Auth::user();
//getting the store ID of this admin and then getting all the orders that are rigistered in the Order table
                $adminStoreId=Store::where('adminId',userId())->pluck('id');
                $storeOrders=Order::where('storeId',$adminStoreId)->get();
                return response()->json([
                    'status'=>true,
                    'data'=>$storeOrders,
                ]);
            }catch(\Throwable $th){
                return response()->json([
                    'status'=>false,
                    'message'=>$th->getMessage()
                ],500);
            }
    }

    public function updateProduct(Request $request,$productId){
        try{
//getting the the user 
            //$admin=Auth::user();
            //$adminId = $admin->id;
//validating the data
            $validateProduct=Validator::make($request->all(),
            [
                'description'=>'required|string|max:255',
                'price'=>'required|numeric|min:0',
                'amount'=>'required|integer|min:1',
                'photo'=>'nullable|image|mimes:jpeg,png,jpg,svg|max:20480'
            ]);

            if($validateProduct->fails()){
                return response()->json([
                    'status'=>'false',
                    'message'=>'validation error',
                    'errors'=>$validateProduct->errors()
                ],401);
            }
//checking if the product belongs to this admin
            $adminStoreId=Store::where('adminId',userId())->pluck('id');
            $productStore=Product::where('id',$productId)->pluck('storeId');
            if($adminStoreId != $productStore){
                return response()->json([
                    'status'=>false,
                    'message'=>'this product doesnt belong to this admin!'
                ],401);
            }
            
//getting the product
            $product=Product::where('id',$productId)->first();
            if($request->description){
                $product->description=$request->description;
            }
            if($request->price){
                $product->price=$request->price;
            }
            if($request->amount){
                $product->amount=$request->amount;
            }
            //photo to komay

            if($request->hasFile('photo')){
                $path=$request->file('photo')->store('photos','public');
                $product->photo=$path;
            }

            if($product->photo && !str_starts_with($product->photo,'http://') && !str_starts_with($product->photo,'https://')){
                $product->photo=url('/'.$product->photo);
            }
            //saving the product
            $product->save();

            return response()->json([
                'status'=>true,
                'message'=>'product has been edited successfully!'
            ]);
            }catch(\Throwable $th){
                return response()->json([
                    'status'=>false,
                    'message'=>$th->getMessage()
                ],500);
            }
            }

    public function deleteProducts(Request $request, $productId){
        try{
//getting the the user
        $admin=Auth::user();
//checking if the product belongs to this admin
        $adminStoreId=Store::where('adminId',userId())->pluck('id');
        $productStore=Product::where('id',$productId)->pluck('storeId');
        if($adminStoreId != $productStore){
            return response()->json([
                'status'=>false,
                'message'=>'this product doesnt belong to this admin!'
            ],401);
        }
//deleting the product
        $product=Product::where('id',$productId)->delete();
//giving response
        return response()->json([ 
            'status' => 'true',
            'message'=>'Product deleted successfully!'
        ],200);
        }catch(\Throwable $th){
            return response()->json([
                'status'=>false,
                'message'=>$th->getMessage()
            ],500);
        }
    }

    public function loginAdmin(Request $request){
        try{
//validation
            $validateUser=validator::make($request->all(),
            [
                'phoneNumber'=>'required|regex:/^\+?[0-9\s\-]{10,15}$/|string',
                'password'=>'required|string|min:8',
                //'adminId' => ['required', new AdminRole],
            ]);

            if($validateUser->fails()){
                return response()->json([
                    'status'=>false,
                    'message'=>'validation error',
                    'errors'=>$validateUser->errors()
                ],401);
            }
//authentication attempt
            if(!Auth::attempt($request->only(['phoneNumber','password']))){
                return response()->json([
                    'status'=>false,
                    'message'=>'email & password does not match with our record'
                ],401);
            }
//putting data in avariable
            $admin=User::where('phoneNumber',$request->phoneNumber)->with('notifications')->first();
//unsures that f is admin
            if($admin->role != 'admin'){
                return response()->json([
                    'status'=>false,
                    'message'=>'Not Authorized'
                ],401);
            }
//getting admins notification

//retturning data to front end
            return response()->json([
                'status'=>true,
                'message'=>'admin logged in successfully',
                'token'=>$admin->createToken("API TOKEN")->plainTextToken,
                'data'=>$admin,
                //'notifications'=>$admin->notifications,
            ],200);
        }
        catch(\Throwable $th){
            return response()->json([
                'status'=>false,
                'messsage'=>$th->getMessage()
            ],500);
        }
    }

    public function logoutAdmin(Request $request){
        try{
        //destroying the token
        $token = PersonalAccessToken::findToken($request->bearerToken());
        if ($token){ 
            $user = $token->tokenable;
            $user->tokens()->delete();
        } else{
            return response()->json([ 
                'status' => false,
                'message' => 'Token not found'
            ], 404);
        }
        //success message
            return response()->json([
                'status'=>true,
                'message'=>'Logged out successfully'
            ],200);
        }
        catch(\Throwable $th){
            return response()->json([
                'status'=>false,
                'messsage'=>$th->getMessage()
            ],500);
        }
        
    }


    public function setNotificationsRead($notificationId){
        try{
//setting the notification on read
            //DB::table('notifications')->where('id',$notificationId)->update(['read_at'=>now()]);
            DB::table('notifications')->where('id',$notificationId)->delete();
//returning success message
            return response()->json([
                'status'=>true,
                'message'=>'the notication that has the id: ' . $notificationId . 'is been set to read'
            ]);
        }catch(\Throwable $th){
            return response()->json([
                'status'=>false,
                'messsage'=>$th->getMessage()
            ],500);
        }
    }

    public function getOrders(){
        try{
            $storeId=User::where('id',userId())->pluck('id');
            $orders=Order::where('storeId',$storeId)->get();
            return response()->json([
                'status'=>true,
                'data'=>$orders,
            ]);
        }catch(\Throwable $th){
            return response()->json([
                    'status'=>false,
                    'messsage'=>$th->getMessage()
            ],500);
        }
    }

    public function getOrderStatus($orderId){
        try {
    //getting the order
            $order = Order::find($orderId);
             return response()->json([
                'status'=>true,
                'data'=>$order
             ]);
        }
        catch (\Throwable $th) { 
           return response()->json([ 
           'status' => 'false',
            'data' => $th->getMessage()
           ], 500); }
     }
    
    public function setOrderStatus(Request $request,$orderId){
        try {
//validating data
            $validateStatus=validator::make($request->all(),
            [
                'status'=>'required|in:pending,processing,delivering,completed,cancelled',

            ]);

            if($validateStatus->fails()){
                return response()->json([
                    'status'=>false,
                    'message'=>'validation error',
                    'errors'=>$validateStatus->errors()
                ],401);
            }
            //checking if the order belongs to this admin
            //$admin=Auth::user();
            $adminStoreId=Store::where('adminId',userId())->pluck('id');
            //echo $adminStoreId;
            $storeId=Order::where('id',$orderId)->pluck('storeId');
            //echo $storeId;
            if($adminStoreId != $storeId){
                return response()->json([
                    'status'=>false,
                    'message'=>'this order doesnt belong to this admin'
                ],401);
            }
//getting the order and changing the status
            $order=Order::where('id',$orderId)->first();
            $order->order_status=$request->status;
//saving the new order
            $order->save();
//notifying the user
            $user=User::where('Id',$order->userId)->first();
            $user->notify(new OrderStatusChanged($order));
            return response()->json([
                'status'=>true,
                'message'=>'the order status has been set to ' . $request->status
            ]);

        }
        catch (\Throwable $th) { 
            return response()->json([ 
            'status' => 'false',
            'data' => $th->getMessage()
            ], 500); }
        }

        public function getOrdersInProcessing(){
            try{
                //$admin=Auth::user();
                $storeId=Store::where('adminId',userId())->pluck('id');
                $orders=Order::where('storeId',$storeId)->where('order_status','processing')->get();
                return response()->json([
                    'status'=>true,
                    'data'=>$orders
                ]);
            }catch(\Throwable $th){
                return response()->json([
                    'status'=>false,
                    'message'=>$th->getMessage()
                ]);
            }
        }

        public function createVoucher(Request $request)
        {
            try{
            $request->validate([
                'code' => 'required|string|unique:vouchers,code',
                'discount_amount' => 'required|numeric|min:0',
                'expiration_date' => 'nullable|date',
            ]);
            $storeId=Store::where('adminId',userId())->value('id');
            if(!$storeId){
                return response()->json([
                    'status'=>false,
                    'message'=>'there is an error with the admin and the store'
                ]);
            }
            $voucher = Voucher::create([
                'store_id' => $storeId,
                'code' => $request->input('code'),
                'discount_amount' => $request->input('discount_amount'),
                'expiration_date' => $request->input('expiration_date'),
            ]);

            return response()->json([
                'status' =>true, 
                'message' => 'Voucher created successfully', 
                'voucher' => $voucher
            ], 201);
        }catch(\Throwable $th){
            return response()->json([
                'status'=>false,
                'message'=>$th->getMessage()
            ]);
        }
        }

        public function deleteVoucher($voucherId)
        {
            try {
                $voucher = Voucher::find($voucherId);

                if (!$voucher) {
                    return response()->json([
                        'status' =>false, 
                        'message' => 'Voucher not found'
                    ], 404);
                }
                
                if($voucher->store_id != Store::where('adminId',userId())->value('id')){
                    return response()->json([
                        'status' =>false, 
                        'message' => 'this voucher doesnt belong to this admin'
                    ], 404);
                }

                $voucher->delete();

                return response()->json([
                    'status' =>true, 
                    'message' => 'Voucher deleted successfully'
                ], 200);
            } catch (\Throwable $th) {
                return response()->json([
                    'status' =>false, 
                    'error' => $th->getMessage()
                ], 500);
            }
        }
    
}