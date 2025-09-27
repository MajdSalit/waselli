<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Store;
use App\Models\History;
use App\Models\Product;
use App\Models\Voucher;
use App\Models\UserCard;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Notifications\Notification;
use App\Notifications\LowStockNotification;
use Symfony\Component\CssSelector\Node\FunctionNode;


class CartController extends Controller
{
    public function addToCard(Request $request, $productId){
        try{
            
            $amount = $request->input('amount');
            $request->validate([ 
            'amount' => 'required|integer|min:1',
             ]);
       //check if the product is already exist in the user cart

       $existingUserCard = UserCard::where('productId', $productId) ->where('userId', Auth::id()) ->first();
       if ($existingUserCard) {
        $existingUserCard->amount=$existingUserCard->amount+$amount;
        $existingUserCard->save();
        return response()->json([
            'message' => 'Product has been added successfully to your cart'
        ], 200);
        }
   
       //get the product
           $product = Product::find($productId);
       //check the product if it is existing
           if (!$product){
             return response()->json([
               'message' => 'Product not found !!'], 404); 
         }

       //create the user card
           UserCard::create([ 
            'userId'=>Auth::id(),
            'productId' => $productId, 
            'name' => $product->name, 
            'description' => $product->description,
            'price' => $product->price,
            'photo' => $product->photo, 
            'store_id' => $product->storeId,
            'amount'=>$amount
            ]);
           
            return response()->json(['message' => 'Product added to your card successfully !!'], 200);
           }
       catch(\Throwable $th){
           return response()->json([
               'status'=>'false',
               'data'=>$th->getMessage()
           ],500);}
       
   }

   //=====================================update the amount in the user card================================

   public function updateCard(Request $request, $productId){
    try{
    //validation the user input
     
    $amount = $request->input('amount');
     $request->validate([
        'amount'=>'required|integer|min:1',
     ]);
    
     // finding the user card in the database then finding the product by using the id

     $userCard = UserCard::where('productId', $productId) ->where('userId', Auth::id()) ->first();

    //checking if the user card is exist or not

     if (!$userCard) { return response()->json(['message' => 'Product not found in your card'], 404); }

     //checking the amount

     $product = Product::find($productId);

     if ($product->amount < $amount) { return response()->json(['message' => 'unavailable amount !!'], 400); }

     //save the change in the user card

     $userCard->amount = $amount;
     $userCard->save();

     //the response message

     return response()->json([
        'message'=>'your card has been updated successfully !!!','data'=>$userCard
    ],200);
    }
    catch (\Throwable $th) { 
        return response()->json([ 
        'status' => 'false', 'data' => $th->getMessage()
         ], 500); }
    

   }

   //=====================================remove the product from the user cart=================

   public function removeFromCard($productId){

    try { 
    // Find the user card entry with the given product ID and user ID 

    $userCard = UserCard::where('productId', $productId) ->where('userId', Auth::id()) ->first();

     // Check if the entry exists 

     if (!$userCard) { return response()->json(['message' => 'Product not found in user card'], 404); } 
     
     // Delete the entry

     $userCard->delete(); 

     return response()->json([
    'message' => 'Product removed from user card successfully'
     ], 200); 
    }
    catch (\Throwable $th) { 
        return response()->json([ 
        'status' => 'false', 'data' => $th->getMessage()
     ], 500);
    }

   }
   //==========================delete the whole user cart=====================
   public function deleteCart(){
   try {
   //check if the user cart if already empty

   $userCards = UserCard::where('userId', Auth::id())->get();

   if ($userCards->isEmpty()) { return response()->json(['message' => 'User cart is already empty !!'], 404); }

   // else delete the cart simply

   UserCard::where('userId', Auth::id())->delete();

   return response()->json(['message' => 'your cart has been deleted successfully !!'], 200);
 

   } 
   catch (\Throwable $th) { 
    return response()->json([ 
    'status' => 'false', 'data' => $th->getMessage()
     ], 500); }
    }
 //======================submitting the order================================
 
 public function makeOrder(Request $request, $storeId)
{
    DB::beginTransaction();

    try {
        $user = Auth::user();
        $request->validate([
            'location' => 'required|string|max:255',
            'payment_info' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $userCartItems = UserCard::where('userId', $user->id)->get();

        if ($userCartItems->isEmpty()) {
            return response()->json(['message' => 'Your cart is empty !!'], 400);
        }

        $orderIdentifier = $userCartItems->map(function ($item) {
            return $item->productId . ':' . $item->amount;
        })->sort()->implode(',');

        $existingOrder = Order::where('userId', $user->id)->where('order_identifier', $orderIdentifier)->first();

        if ($existingOrder) {
            return response()->json(['message' => 'The order has already been submitted !!'], 400);
        }

        $totalAmount = 0;
        $unavailableProducts = [];
        $unavailableProductsAmounts = [];

        foreach ($userCartItems as $item) {
            if ($item->store_id == $storeId) {
                $product = Product::find($item->productId);
                if ($item->amount > $product->amount) {
                    $unavailableProducts[] = $product->id;
                    $unavailableProductsAmounts[] = $product->amount;
                } else {
                    $totalAmount += $item->price * $item->amount;
                }
            }
        }
        
        if (!empty($unavailableProducts)) {
            DB::rollBack();
            return response()->json([
                'message' => 'Unavailable amount for the following product IDs',
                'product_ids' => $unavailableProducts,
                'products_amounts' => $unavailableProductsAmounts,
            ], 400);
        }

        $order = Order::create([
            'userId' => $user->id,
            'order_number' => uniqid('Order-'),
            'total_amount' => $totalAmount,
            'location' => $request->input('location'),
            'payment_info' => $request->input('payment_info'),
            'description' => $request->input('description'),
            'first_name' => $user->name,
            'last_name' => $user->lastName,
            'phone_number' => $user->phoneNumber,
            'order_identifier' => $orderIdentifier,
            'storeId' => $storeId,
        ]);

        foreach ($userCartItems as $item) {
            if ($item->store_id == $storeId) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'productId' => $item->productId,
                    'quantity' => $item->amount,
                    'price' => $item->price,
                ]);

                $product = Product::find($item->productId);
                $product->amount -= $item->amount;

                // Check if product amount is below 20 and send notification
                if ($product->amount < 20) {
                    $store = Store::where('id', $storeId)->first();
                    $admin = User::where('id', $store->adminId)->first();
                    if ($admin) {
                        $admin->notify(new LowStockNotification($product));
                    }
                }

                $product->save();
            }
        }

        UserCard::where('userId', $user->id)->where('store_id', $storeId)->delete();

        DB::commit();

        return response()->json(['message' => 'the order has been made successfully !!'], 200);
    } catch (\Throwable $th) {
        DB::rollBack();
        return response()->json(['status' => 'false', 'data' => $th->getMessage()], 500);
    }
}

 
 //===========================cancel the order======================================

 public function cancelOrder($orderId){
    DB::beginTransaction();
    try {
        $user = Auth::user(); 
        //find the order
        $order = Order::where('id', $orderId)->where('userId', $user->id)->first();
        //if the order is not exist
        if (!$order) { 
        return response()->json(['message' => 'Order not found'], 404); }
        //getting the order items
        $orderItems = OrderItem::where('order_id', $order->id)->get();
        //restore the amounts after canceling
        foreach ($orderItems as $item){
                $product = Product::find($item->productId);
                $product->amount += $item->quantity;
                $product->save();
        }
        OrderItem::where('order_id', $order->id)->delete();
        $order->delete();
        DB::commit();

        return response()->json([ 
            'message'=>'the order has been canceled successfully !!'
        ], 200); 


        }
        catch (\Throwable $th) { 
        DB::rollBack();
        return response()->json([ 
        'status' => 'false', 'data' => $th->getMessage()
        ], 500); }
    }

 public function getAllCarts(Request $request){
    try {
        $userId = $request->user()->id;
        $carts=UserCard::where('userId', $userId)->get();

        return response()->json([ 
            'status' => 'true',
             'data' => $carts
            ], 200);
    }
    catch (\Throwable $th) { 
       return response()->json([ 
       'status' => 'false',
        'data' => $th->getMessage()
       ], 500); }
 }

    public function applyVoucher(Request $request,$storeId)
    {
        try{
        $request->validate([
            'voucher_code' => 'required|string',
        ]);

        $voucher = Voucher::where('code', $request->input('voucher_code'))->first();

        if (!$voucher || $voucher->expiration_date < now()) {
            return response()->json([
                'status'=>true,
                'message' => 'Invalid or expired voucher code'
            ], 400);
        }

        $cartProducts=UserCard::where('userId',userId())->where('store_id',$storeId)->get();
        //print_r($cartProducts);
        foreach($cartProducts as $product){
            if($product->Voucher==null){
                $product->Voucher=$request->input('voucher_code');
                //echo $product;
            }
            $product->save();
        }

        return response()->json([
            'status'=>true,
            'message'=>'the voucher has been applied successfully'
        ]);
        }catch(\Throwable $th){
            return response()->json([
                'status'=>false,
                'message'=>$th->getMessage()
            ]);
        }
        // $discountAmount = $voucher->discount_amount;
        // // Apply the discount to the total order amount...
    }



}

