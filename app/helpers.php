<?php 

use Illuminate\Session\Store;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

if (!function_exists('formatDate')) {
    function formatDate($date, $format = 'd-m-Y') {
        return \Carbon\Carbon::parse($date)->format($format);
    }
}

if (!function_exists('calculatePercentage')) {
    function calculatePercentage($number, $total) {
        return ($number / $total) * 100;
    }
}

if(! function_exists('userName')){
    function userName(){
        return Auth::User()->name;
    }
}

if(! function_exists('userId')){
    function userId(){
        return Auth::User()->id;
    }
}

if(! function_exists('adminStoreId')){
    function adminStoreId(){
        $storeId=Store::where('adminId',userId())->value('id');
        return $storeId;
    }
}

