<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationCodeMail;

use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;

use Illuminate\Support\Facades\Log;

use App\Models\User;

class AuthController extends Controller
{
    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login','resetPassword','refresh','me','register','verify','newVerifyCode']]);
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
        $credentials = $request->only('email', 'password');

        $token = auth()->attempt($credentials);
        if (!$token) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized',
            ], 401);
        }

        $user = auth()->user();
        return response()->json([
                'status' => 'success',
                'user' => $user,
                'authorisation' => [
                    'token' => $token,
                    'type' => 'bearer',
                ]
            ]);
    }

    /**
     * Reset password and send it to the user's email.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => 'false',
            ]);
        }

        // Генерация нового пароля
        $newPassword = Str::random(10);

        // Обновление пароля пользователя
        $user->password = Hash::make($newPassword);
        $user->save();

        // Отправка нового пароля по электронной почте
        Mail::raw("Ваш новый пароль: $newPassword", function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('Это новый пароль');
        });

        return response()->json([
            'status' => 'true',
        ]);
    }

    // Регистрация
    public function register(Request $request)
    {
        // Check if the user already exists
        $existingUser = User::where('email', $request->email)->first();

        if ($existingUser) {
            return response()->json([
                'status' => 'userExists',
                'user' => $existingUser,
                'authorisation' => [
                    'token' => '',
                    'type' => 'bearer',
                ]
            ]);
        }

        // Создание пользователя
        $user = User::create([
            'first_name'=> $request->first_name,
            'otchestvo'=> $request->otchestvo,
            'name' => $request->name,
            'gender'=>'Мужской',
            'phone'=> $request->phone,
            'email' => $request->email,
            'country' => $request->country,
            'password' => Hash::make($request->password),
            'birthdate' => $request->birth_date,
            'email_verification_code' => Str::random(6),
            'email_verified_at' => null, // Помечаем email как неподтвержденный
        ]);

        // Отправка письма с кодом подтверждения
        Mail::to($user->email)->send(new VerificationCodeMail($user->email_verification_code));

        // Попытка входа с использованием email и password
        $credentials = ['email' => $request->email, 'password' => $request->password];
        $token = auth()->attempt($credentials);

        Excel::store(new UsersExport, 'users_export.xlsx', 'uploads');


        return response()->json([
            'status' => 'success',
            'user' => $user,
            'authorisation' => [
                'token' => $token,
                'type' => 'bearer',
            ]
        ]);

        // Ответ API
        // return response()->json(['message' => 'User registered successfully']);
    }

    // Верефикация
    public function verify(Request $request)
    {

        Log::error($request->email);

        Log::error($request->verification_code);
        // Проверка входных данных
        $request->validate([
            'email' => 'required|email',
            'verification_code' => 'required|string|min:5',
        ]);

        // Поиск пользователя по email и коду верификации
        $user = User::where('email', $request->email)
                    ->where('email_verification_code', $request->verification_code)
                    ->first();

        // Если пользователь не найден или код неверный
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'email_verified' => false,
                'message' => $request->email,
            ], 401);
            // return response()->json(['error' => $request->email], 400);
        }

        // Помечаем email как подтвержденный
        $user->email_verified_at = now();
        $user->email_verification_code = null; // Очищаем код верификации
        $user->save();

        return response()->json([
            'status' => 'success',
            'user' => $user,
            'email_verified' => true,
           
        ]);
    }

    public function newVerifyCode(Request $request)
    {

        Log::error($request->email);

        Log::error('----');
        // Проверка входных данных
        $request->validate([
            'email' => 'required|email',
        ]);

        // Поиск пользователя по email и коду верификации
        $user = User::where('email', $request->email)
                    ->first();

        $user->email_verification_code = Str::random(6);
        $user->save();

        

        // Если пользователь не найден или код неверный
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => $request->email,
            ], 401);
            // return response()->json(['error' => $request->email], 400);
        }

         // Отправка письма с кодом подтверждения
         Mail::to($user->email)->send(new VerificationCodeMail($user->email_verification_code));

        return response()->json([
            'status' => 'success',
        ]);
    }


    public function checkTokenValidity(Request $request)
    {
        try {
            // Получаем токен из запроса
            $token = $request->bearerToken();
            
            // Проверяем токен на действительность и получаем пользователя
            $user = JWTAuth::setToken($token)->authenticate();
            
            return response()->json([
                'status' => 'success',
                'message' => 'Token is valid',
                'user' => $user // Возвращаем пользователя вместе с ответом
            ], 200);
        } catch (TokenExpiredException $e) {
            // Если токен истек, возвращаем сообщение об ошибке
            return response()->json(['error' => 'Token has expired'], 401);
        } catch (TokenInvalidException $e) {
            // Если токен недействителен, возвращаем сообщение об ошибке
            return response()->json(['error' => 'Token is invalid'], 401);
        } catch (JWTException $e) {
            // Если возникла другая ошибка JWT, возвращаем сообщение об ошибке
            return response()->json(['error' => 'Error validating token'], 500);
        }
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me()
    {
        $user = Auth::user();

        if ($user) {
            return response()->json($user);
        } else {
            // Проверяем, истек ли срок действия токена
            $token = Auth::getToken();
            if ($token && Auth::payload()->get('exp') < time()) {
                return response()->json(['error' => 'Token has expired'], 401);
            } else {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
        }
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth()->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->respondWithToken(auth()->refresh());
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60
        ]);
    }
}
