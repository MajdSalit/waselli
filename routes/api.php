<?php

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\cart;
use PhpParser\Node\Stmt\Catch_;
use Google\Client as GoogleClient;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\adminController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\DiliveryController;
use App\Http\Controllers\api\StoreController;
use App\Http\Controllers\superAdminController;

//---------------------------------------------compulsary tasks----------------------------------------------//
    // Authentication routes
    //A route to set the language
    Route::post('/register',[UserController::class,'createUser']);//done 
    Route::post('/login',[UserController::class,'loginUser'])->middleware('EnsureSingleLogin');//done
    Route::post('/logout',[UserController::class,'logoutUser'])->middleware('auth:sanctum');//done

Route::middleware(['auth:sanctum','customer'])->group(function () {
    Route::controller(UserController::class)->group(function () {
        // Update profile routes
        Route::post('/updateProfile', 'updateProfile');//done
        Route::delete('/deleteProfile', 'deleteProfile');//done

        // getting the order status
        Route::get('getOrderStatus/{orderId}', 'getOrderStatus');//done

        //get notification on read
        Route::get('/getUserNotifications', 'getUserNotifications');//done

        //set notification on read
        Route::delete('/setNotificationsRead/{notificationId}', 'setNotificationsRead');//done
        
        //notification on read
        Route::delete('/NotificationsMarkAll', 'NotificationsMarkAll');//done

        // Order history route
        Route::get('/orderHistory', 'orderHistory');//done
});
});


//-----------------------------------------------basic tasks-------------------------------------------------//

Route::middleware(['auth:sanctum', 'setLocale'])->group(function () {
    Route::controller(StoreController::class)->group(function () {
        // Browse all stores
        Route::get('/home', 'listAllStores');//done

        // See a specific store by store ID
        Route::get('/store/{storeId}', 'showProducts');//done
        
        // Search stores by name
        Route::get('/searchStores/{storeName}', 'searchStores');//done

        // Search products by name
        Route::get('/searchProducts/{productName}', 'searchProducts');//done

        // See a specific product by product ID
        Route::get('/product/{productId}', 'getProductData');//done
    });
});



Route::middleware(['auth:sanctum','customer'])->group(function () {
    Route::controller(CartController::class)->group(function () {
        // Add a product to the user cart
        Route::post('/addToCart/{productId}', 'addToCard');//done

        // Updating the product amount, deleting one or more products manually, or deleting the whole user cart
        Route::put('/update-product-amount/{productId}', 'updateCard');//done
        Route::delete('/remove-product/{productId}', 'removeFromCard');//done
        Route::delete('/remove-user-cart', 'deleteCart');//done
        Route::get('/showCarts', 'getAllCarts');//done

        // Submit the order or cancel it
        Route::post('submit/{storeId}', 'makeOrder');//done
        Route::delete('cancel/{orderId}', 'cancelOrder');//done

        // apply a voucher
        Route::post('applyVoucher/{storeId}', 'applyVoucher');//done

    });
});



//-----------------------------------------------additional tasks---------------------------------------------//

Route::middleware(['auth:sanctum', 'superAdmin'])->group(function () {
    Route::controller(SuperAdminController::class)->group(function () {
        // Show the stores and the products of each store by the store id to the super admin
        Route::get('/list-stores', 'showStores');//done
        Route::get('/store-products/{storeId}', 'showStoreProducts');//done

        // The super admin operations
        Route::post('/create-dilivery', 'createDilivery');//done
        Route::post('/create-store', 'createStore');//done
        Route::post('/update-store/{id}', 'updateStore');//done
        Route::delete('/delete-store/{id}', 'deleteStore');//done
        Route::delete('/delete-user/{id}', 'deleteUser');//done
    });
});

    //login Admin
    Route::post('/loginAdmin',[AdminController::class,'loginAdmin'])->middleware('EnsureSingleLogin');//done

Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::controller(AdminController::class)->group(function () {


        // log out admin
        Route::delete('/logoutAdmin', 'logoutAdmin');//done

        // Show the owner of the store his products
        Route::get('/showStoreProducts', 'showStoreProducts');//done

        // The operations of the admin
        Route::post('/createProduct', 'createProduct');//done
        Route::post('/updateProduct/{productId}', 'updateProduct');//done
        Route::delete('/deleteProduct/{productId}', 'deleteProducts');//done

        // Show the store stats for the admin's store
        Route::get('/storeStats', 'showStoreStats');//done

        //notification on read
        Route::post('/setNotificationsRead/{notificationId}', 'setNotificationsRead');//done

        //all notification on read
        Route::get('/getOrders', 'getOrders');//done

        // getting the order status
        Route::get('getOrderStatus/{orderId}', 'getOrderStatus');//done

        // getting the order in processing
        Route::get('getOrdersInProcessing', 'getOrdersInProcessing');//done

        // setting the order status
        Route::post('setOrderStatus/{orderId}', 'setOrderStatus');//done
        
        // creating a voucher
        Route::post('createVoucher', 'createVoucher');//done
        
        // deleting a voucher
        Route::delete('deleteVoucher/{voucherId}', 'deleteVoucher');//done
        


        //notifications
        //Route::get('/notifications', 'getNotifications');//done



    });
    });

Route::middleware(['auth:sanctum','customer'])->group(function () {
    Route::controller(UserController::class)->group(function () {
        // Add to favorites
        Route::post('/addToFavorites/{productId}', 'addToFavorites');//done

        // Get favorites
        Route::get('/getFavorites', 'getFavorites');//done

        // Delete a favorite
        Route::delete('/deleteFavorite/{productId}', 'deleteFavorite');//done

        //delete all favorites
        Route::delete('/deleteAllFavorites', 'deleteAllFavorites');//done
    });
});

    //for setting the language
    Route::post('/setLocale/{locale}', [UserController::class,'setLocale'])->middleware('auth:sanctum', 'customer','setLocale');//done

    //login dilivery
    Route::post('/loginDilivery',[DiliveryController::class,'loginDilivirey'])->middleware('EnsureSingleLogin');//done

Route::middleware(['auth:sanctum','dilivery'])->group(function () {
    Route::controller(DiliveryController::class)->group(function () {

        // log out dilivery
        Route::post('/logoutDilivery', 'logoutDilivery');//done
        
        //all notification on read
        Route::get('/getOrdersDilivery', 'getOrders');//done

        //getting the order status
        Route::get('getOrderStatus/{orderId}', 'getOrderStatus');//done

        //accept order
        Route::get('acceptOrder/{orderId}', 'acceptOrder');//done
        

    });
});

/*   Route::get('/testnotification', function () {

        $fcm = "c2LDxL_UQcWXhQQ6u6iO_O:APA91bEsbwv4VQ4yKnxsfk1m6SpMmSz9J32mKytHaIlzDbvvQ--g_1UeCKQWIJ1qHmvRi6jg1hkW0V2dtHhdFsILAkDdxHZaC_Vnmgx38GjURA93YUMI6nXjlTlw1dsbQYZSH-JpLFW9";
    
        $title = "اشعار جديد";
        $description = "تيست تيست تيست";
    
        $credentialsFilePath = "json/balawasta-7e4e3-f793e16aaf16.json";
        $client = new GoogleClient();
        $client->setAuthConfig($credentialsFilePath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $client->refreshTokenWithAssertion();
        $token = $client->getAccessToken();
    
        $access_token = $token['access_token'];
    
        $headers = [
            "Authorization: Bearer $access_token",
            'Content-Type: application/json'
        ];
    
        $data = [
            "message" => [
                "token" => $fcm,
                "notification" => [
                    "title" => $title,
                    "body" => $description,
                ],
            ]
        ];
        $payload = json_encode($data);
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/v1/projects/balawasta-7e4e3/messages:send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_VERBOSE, true); // Enable verbose output for debugging
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);
    
        if ($err) {
            return response()->json([
                'message' => 'Curl Error: ' . $err
            ], 500);
        } else {
            return response()->json([
                'message' => 'Notification has been sent',
                'response' => json_decode($response, true)
            ]);
        }
    })->name('testnotification');*/
/////////////////////////////////////////////////////////////100%////////////////////////////////////////////////////////////