<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\HttpFoundation\Response;

class EnsureSingleLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try{
        $userId=User::where('phoneNumber',$request->phoneNumber)->pluck('id');
        $existingToken=PersonalAccessToken::where('tokenable_id',$userId)->first();

        if($existingToken){
            PersonalAccessToken::where('tokenable_id',$userId)->delete();
        }
        return $next($request);
        
    }catch(\Throwable $th){
        return response()->json([
            'status'=>false,
            'messsage'=>$th->getMessage()
        ],500);
    }
    }
    
}
