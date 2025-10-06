<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Address;

class ProfileController extends Controller
{
    public function updateProfile(Request $request){

        $user = Auth::user();

        if($user){

            if($user->country != $request->input('country')){
                $user->whishlists()->delete();
            }
            
            $user->name = $request->input('name');
            $user->first_name = $request->input('firstName');
            $user->phone = $request->input('phone');
            $user->gender = $request->input('gender');
            $user->country = $request->input('country');
            $user->otchestvo = $request->input('otchestvo');
            $user->birthdate = $request->input('birth_date');
            
            $user->save();

            

            return response()->json([
                'status' => 'success',
                'user' => $user,
            ]);
        }else{
            // Если пользователь не аутентифицирован, возвращаем сообщение об ошибке
            return response()->json(['error' => 'Unauthenticated'], 401);
        }
    }

    public function updatePassword(Request $request){

        $user = Auth::user();

        if($user){
            
            $user->password = Hash::make($request->input('newPassword'));
            $user->save();

            return response()->json([
                'status' => 'success',
                'user' => $user,
            ]);
        }else{
            // Если пользователь не аутентифицирован, возвращаем сообщение об ошибке
            return response()->json(['error' => 'Unauthenticated'], 401);
        }
    }

    public function deleteProfile(Request $request)
    {

        $user = Auth::user();

        if($user){
            try {
                // Удаление пользователя
                $user->delete();
        
                // Завершение сессии
                auth()->logout();
        
                return response()->json([
                    'status' => 'success',
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'status' => 'error',
                ]);
            }
        }else{
            return response()->json(['error' => 'Unauthenticated'], 401);
        }
    }

    public function deleteAddress(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            try {
                 
                $address = Address::where([
                    ['id', $request->input('id_address')],
                    ['user_id', $user->id]
                ])->first();

                if ($address) {
                    // Удаление адреса
                    $address->delete();
                    return response()->json([
                        'status' => 'success',
                    ]);
                } else {
                    // Адрес не найден
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Address not found'
                    ]);
                }
            } catch (\Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => $e->getMessage()
                ]);
            }
        } else {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }
    }

}
