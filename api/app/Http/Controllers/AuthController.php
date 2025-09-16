<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Jobs\SendQueueEmail;
use App\Models\Email;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Traits\ApiResponse;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTFactory;

class AuthController extends Controller
{
    use ApiResponse;

    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login', 'register']]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        $token = Auth::attempt($credentials);
        if (!$token) 
        {
            return $this->errorResponse('Unauthorized', 401);
        }

        $user = Auth::user();
        return $this->successResponse($this->getUser($token), 'User Login Successful!', 200);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|between:2,100',
            'email' => 'required|string|email|max:100|unique:users',
            'password' => 'required|string|confirmed|min:6',
            'password_confirmation' => 'required|string|min:6',
            'callback' => 'required|string'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = Auth::login($user);

        $user->update(['reset_token' => $token]);
        $reset_url = $request->callback. '?token=' .$token;
        $user['reset_url'] = $reset_url;

        $request['subject'] = 'User Registration Successful';
        $request['message'] =  "The user - ". $request->name ." - has been successfully registered on the Purpose Centre Portal.";

        $email_id = Email::create($request->all())->id;
        $email = Email::findOrFail($email_id);

        // send user registration email
        $response = $this->sendRegistrationEmail($user, $email, $request->callback);

        return $this->successResponse($this->getUser($token), 'User Registration Successful!', 200);
    }

    public function updateProfile(Request $request, $user_id)
    {
        if($request->password)
        {
            $request->validate([
                'name' => 'string|between:2,100',
                'email' => 'string|email|max:100',
                'password' => 'string|confirmed|min:6',
                'password_confirmation' => 'string|min:6',
                'callback' => 'string'
            ]);
        }
        else
        {
            $request->validate([
                'name' => 'string|between:2,100',
                'email' => 'string|email|max:100',
                'callback' => 'string'
            ]);
        }

        $user = User::findOrFail($user_id);

        if($request->password)
        {
            $password = Hash::make($request->password); 
            if(Hash::check($request->current_password, $user->password))
            {
                $user->update([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => $password,
                ]);
            }
            else
            {
                return $this->errorResponse('Current Password Incorrect!', 500, []);
            }
        }
        else
        {
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);
        }

        return $this->successResponse(new UserResource($user), 'Profile Updated Successfully!', 200);
    }

    public function sendRegistrationEmail($user, $email, $callback)
    {
        $details = [
            'type' => 1,
            'email' => $email,
            'user' => $user,
            'callback' => $callback
        ];

        $job = (new SendQueueEmail($details))->delay(now()->addSeconds(2));
        dispatch($job);
    }

    public function logout()
    {
        Auth::logout();
        return $this->successResponse([], 'User Successfully Logged Out!', 200);
    }

    public function refresh()
    {
        return $this->getUser(Auth::refresh());
    }
    
    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function getUser($token)
    {
        $userId = auth()->user()->id;
        $userData = User::findOrFail($userId);
        $userData->access_token = $token;
        
        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => JWTAuth::factory()->setTTL(60),
            'user' => new UserResource($userData)
        ];
    }
}
