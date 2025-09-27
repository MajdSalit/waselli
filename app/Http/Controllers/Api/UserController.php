<?php

namespace App\Http\Controllers\Api;

use Exception;
use throwable;
use App\Models\User;
use App\Models\Order;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\Facades\Validator;


class UserController extends Controller
{
    public function createUser(Request $request){
        try{
//validation
            $validateUser=Validator::make($request->all(),
            [
                'name'=>'required|string|max:255|regex:/^[a-zA-Z]+$/',
                'lastName'=>'required|string|max:255|regex:/^[a-zA-Z]+$/',
                'phoneNumber'=>'required|string|regex:/^\+?[0-9\s\-]{10,15}$/|unique:users,phoneNumber',
                'password'=>'required|string|min:8|confirmed',
                'government'=>'required|string|in:damascus,homs,lattakia,tartus,suweida',
                'locationDescription'=>'required|string|max:512',
            ]);

            if($validateUser->fails()){
                return response()->json([
                    'status'=>false,
                    'message'=>'validation error',
                    'errors'=>$validateUser->errors()
                ],404);
            }
//creating user
            $user=User::create([
                'name' => $request->name,
                'lastName' => $request->lastName,
                'phoneNumber' => $request->phoneNumber,
                'government' => $request->government,
                'locationDescription' => $request->locationDescription,
                'password' => Hash::make($request->password)
            ]);
//success message
            return response()->json([
                'status'=>true,
                'message'=>'user created successfully',
                'token'=>$user->createToken("API TOKEN")->plainTextToken
            ],200);

        }
        catch(Throwable $th){
            return response()->json([
                'status'=>false,
                'messsage'=>$th->getMessage()
            ],500);
        }
    }

    public function loginUser(Request $request){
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
            $user=User::where('phoneNumber',$request->phoneNumber)->first();
            if($user->role != 'customer'){
                return response()->json([
                    'status'=>false,
                    'message'=>'Not Authorized'
                ],401);
            }
//retturning data to front end
            return response()->json([
                'status'=>true,
                'message'=>'user logged in successfully',
                'token'=>$user->createToken("API TOKEN")->plainTextToken,
                'data'=>$user
            ],200);
        }
        catch(Throwable $th){
            return response()->json([
                'status'=>false,
                'messsage'=>$th->getMessage()
            ],500);
        }
    }

    public function logoutUser(Request $request){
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
        }
        catch(Throwable $th){
            return response()->json([
                'status'=>false,
                'messsage'=>$th->getMessage()
            ],500);
        }
        
    }

    public function updateProfile(Request $request){
        try{
//getting the user who made the request by the token
            $user=$request->user();
//validation
            $request->validate([
                'name'=>'string|max:255|regex:/^[a-zA-Z]+$/',
                'lastName'=>'string|max:255|regex:/^[a-zA-Z]+$/',
                'photo'=>'image|mimes:jpeg,png,jpg,svg|max:20480',
                'government'=>'string|in:damascus,homs,lattakia,tartus,suweida',
                'locationDescription'=>'string|max:512',
            ]);

            if($request->hasFile('photo')){
                $path=$request->file('photo')->store('photos','public');
                $user->photo=$path;
            }

            if($user->photo && !str_starts_with($user->photo,'http://') && !str_starts_with($user->photo,'https://')){
                $user->photo=url('/'.$user->photo);
            }

            if($request->name){
                $user->name=$request->name;
            }

            if($request->lastName){
                $user->lastName=$request->lastName;
            }

            if($request->location){
                $user->location=$request->location;
            }

            if($request->government){
                $user->government=$request->government;
            }

            if($request->locationDescription){
                $user->locationDescription=$request->locationDescription;
            }

            //$user->photo=$user->photo ? url('storage/'.$user->photo):null;
            $user->save();

            return response()->json([
                'message'=>'the profile has been updated successfully','data'=>$user
            ],200);
        }catch(Throwable $th){
            return response()->json([
                'status'=>false,
                'message'=>$th->getMessage()
            ],500);
        }
    }

    public function orderHistory(Request $request){
        try{
//getting the orders ny the user id
        //$userId = $request->user()->id;
        $orders = Order::where('userId', userId())->with('orderItems.product')->get();
//returning data
        return response()->json([ 
            'status' => 'true',
            'orders' => $orders
        ],200);
    }catch(\Throwable $th){
        return response()->json([
            'status'=>'false',
            'data'=>$th->getMessage()
        ],500);
    }
    }

    public function deleteProfile(Request $request){
        try{
//getting the user id that requested the delete
            //$userId = $request->user()->id;
//deleting the row from the DB
            User::where('id',userId())->delete();
//returning response
            return response()->json([ 
                'status' => 'true',
                'message'=>'deleted successfully!'
            ],200);
        }catch(\Throwable $th){
            return response()->json([
                'status'=>'false',
                'data'=>$th->getMessage()
            ],500);
        }
    }

    public function addToFavorites(Request $request,$productId){
        try{
//getting the user
        //$user=Auth::user();
        $existingFavorite=Favorite::where('userId',userId())->where('productId',$productId)->first();
        if($existingFavorite){
            return response()->json([
                'status'=>false,
                'meassge'=>'favorite already existing'
            ],400);
        }
//creating a row in the favorite
        Favorite::create([
            'productId'=>$productId,
            'userId'=>userId()
        ]);
        return response()->json([
            'status'=>true,
            'message'=>'favorite created successfully!'
        ]);
    }catch(\Throwable $th){
        return response()->json([
            'status'=>false,
            'message'=>$th->getMessage()
        ]);
    }
    }
    
    public function getFavorites(Request $request){
        try{
        //$user=Auth::user();
        $favorites=Favorite::where('userId',userId())->get();
        return response()->json([
            'status'=>true,
            'message'=>$favorites
        ]);
    }catch(\Throwable $th){
        return response()->json([
            'status'=>false,
            'message'=>$th->getMessage()
        ]);
    }
    }

    public function deleteFavorite($productId){
        try{
        //deleting the product
        Favorite::where('productId',$productId)->delete();

        return response()->json([
            'status'=>true,
            'message'=>'favorite has been deleted successfully!'
        ]);
        }catch(\Throwable $th){
            return response()->json([
                'status'=>false,
                'message'=>$th->getMessage()
            ]);
        }
    }

    public function deleteAllFavorites(){
        try{
//getting the user
        //$user=Auth::user();
//deleting all the favorites from the table
        Favorite::where('userId',userId())->delete();
//returning response
        return response()->json([
            'status'=>true,
            'message'=>'all favorites are deleted successfully!'
        ]); 
        }catch(\Throwable $th){
            return response()->json([
                'status'=>false,
                'message'=>$th->getMessage()
            ]);
        }
    }

    public function setLocale($locale) { 
        try { 
            App::setLocale($locale);
            $locale=App::getLocale();
            //Log::info('Locale set in controller: ' . $locale); 
            return response()->json([
                'status' => true,
                'message' => 'Locale set to ' . $locale 
            ]);
            } catch (\Throwable $th) {
                return response()->json([ 
                    'status' => false, 
                    'message' => $th->getMessage() 
                ], 500);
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
           ], 500); 
        }
    }
    
    public function setNotificationsRead($notificationId){
        try{
//setting the notification on read
        DB::table('notifications')->where('id',$notificationId)->delete();
//returning success message
        return response()->json([
            'status'=>true,
            'message'=>'the notication that has the id: ' . $notificationId . ' is been set to read'
        ]);
        }catch(\Throwable $th){
            return response()->json([
                'status'=>false,
                'messsage'=>$th->getMessage()
            ],500);
        }
    }

    public function NotificationsMarkAll(){
        try{
//getting the user
        $user=User::find(userId());
//mark as read
        foreach($user->unreadNotifications as $notification){
            DB::table('notifications')->where('notifiable_id',userId())->delete();
        }
//returning message
        return response()->json([
            'status'=>true,
            'message'=>'all notifications has been marked as read'
        ]);
        }catch(\Throwable $th){
            return response()->json([
                'status'=>false,
                'messsage'=>$th->getMessage()
            ],500);
        }
    }

    public function getUserNotifications(){
        try{
            $notifications=DB::table('notifications')->where('notifiable_id',userId())->get();
            return response()->json([
                'status'=>true,
                'data'=>$notifications
            ]);
        }catch(\Throwable $th){
            return response()->json([
                'status'=>false,
                'messsage'=>$th->getMessage()
            ],500);
        }
    }
}