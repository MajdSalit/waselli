<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\Facades\Validator;


class DiliveryController extends Controller
{
    public function loginDilivirey(Request $request){
        try{
        //validation
        $validateUser=validator::make($request->all(),
        [
            'phoneNumber'=>'required|regex:/^\+?[0-9\s\-]{10,15}$/|string',
            'password'=>'required|string|min:8',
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
        $dilivery=User::where('phoneNumber',$request->phoneNumber)->first();
//checking user role
        if($dilivery->role != 'dilivery'){
            return response()->json([
                'status'=>false,
                'message'=>'Not Authorized'
            ],401);
        }
//returning data to front end
        return response()->json([
            'status'=>true,
            'message'=>'user logged in successfully',
            'token'=>$dilivery->createToken("API TOKEN")->plainTextToken,
            'data'=>$dilivery
        ],200);
        }catch(\THrowable $th){
            return response()->json([
                'status'=>false,
                'meassage'=>$th
        ],500);
    }
    }
    
    public function logoutDilivery(Request $request){
        try{
            //validation
            $validateUser=validator::make($request->all(),
            [
                'password'=>'required|string|min:8',
            ]);

            if($validateUser->fails()){
                return response()->json([
                    'status'=>false,
                    'message'=>'validation error',
                    'errors'=>$validateUser->errors()
                ],401);
            }
// Authenticate the user using the guard 
            $user = Auth::user();
        //echo $user->password;
        if (!$user || !Hash::check($request->password, $user->password)){
            return response()->json([ 
                'status' => false,
                'message' => 'password does not match with our records'
        ], 401);
        }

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
        }catch(\Throwable $th){
            return response()->json([
                'status'=>false,
                'meassage'=>$th
            ],500);
        }
    }

    public function getOrders(){
        try{
            $orders=Order::get();
            if($orders->isEmpty()){
            return response()->json([
                'status'=>false,
                'message'=>'there are no orders'
            ],400);}else{
                return response()->json([
                    'status'=>true,
                    'message'=>$orders
                ]);
            }
        }catch(\Throwable $th){
            return response()->json([
                'status'=>false,
                'meassage'=>$th
            ],500);
        }
    }

    public function getOrderStatus($orderId){
        try{
//getting the order
            $order = Order::find($orderId);
            return response()->json([
                'status'=>true,
                'data'=>$order->order_status
            ]);
        }catch(\THrowable $th){
            return response()->json([
                'status'=>false,
                'meassage'=>$th
        ],500);
    }
    }

    public function acceptOrder($orderId){
        try{
            //getting the order
            $order=Order::where('id',$orderId)->first();
            //checking the order status 
            if ($order->diliveryId	!= null){
                return response()->json([
                    'status'=>false,
                    'message'=>'this order already has a driver!'
                ]);
            }
            //setting the dilivery ID and saving
            $order->diliveryId=userId();
            $order->save();
            //returning a success message
            return response()->json([
                'status'=>true,
                'message'=>'The order is yours'
            ]);
        }catch(\Throwable $th){
            return response()->json([
                'status'=>false,
                'meassage'=>$th
        ],500);
    }
    }
}
/*
    try{
        
    }catch(\Throwable $th){
        return response()->json([
            'status'=>false,
            'meassage'=>$th
    ],500);
*/