<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password as RulesPassword;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Illuminate\Auth\Events\Registered;


class AuthController extends Controller
{
        public function showRegister()
    {
        return view('auth.register');
    }
    public function showLogin()
    {
        return view('auth.login');
    }

    public function register(Request $request)
{
    // Validate form fields
    $request->validate([
        'f_name'=>'required|max:255|min:2',
        'l_name'=>'required|max:255|min:2',
        'username'=>'required|max:255|min:2',
        'email'=> 'required|email|unique:users',
        'phone_number' => 'string|min:10|max:20|regex:/^[\d\s\+\-]+$/',
        'password' => ['required', 'confirmed', RulesPassword::min(8)
            ->mixedCase()
            ->letters()
            ->numbers()
            ->symbols()
            ->uncompromised()],
    ]);

    // Validate captcha
    $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
        'secret' => config('services.recaptcha.secret_key'),
        'response' => $request->input('g-recaptcha-response'),
        'remoteip' => $request->ip(),
    ]);

    if (!$response->json('success')) {
        return back()->withErrors([
            'captcha' => 'Captcha verification failed'
        ])->withInput();
    }

    // Create user
    $user = User::create([
        'f_name' => $request->f_name,
        'l_name' => $request->l_name,
        'username' => $request->username,
        'email' => $request->email,
        'phone_number' => $request->phone_number,
        'password' => Hash::make($request->password) // HASH the password
    ]);

    Auth::login($user);

$user->sendEmailVerificationNotification();

return redirect()->route('verification.notice');
}



public function login(Request $request)
{
    $request->validate([
        'email'=> 'required|email',
        'password'=> 'required|string',
    ]);

    // Check if captcha exists
    if (!$request->has('g-recaptcha-response')) {
        return back()->withErrors(['captcha' => 'Please check the captcha.'])->withInput();
    }

    // Validate captcha with Google
    $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
        'secret' => config('services.recaptcha.secret_key'),
        'response' => $request->input('g-recaptcha-response'),
        'remoteip' => $request->ip(),
    ]);

    if (!$response->json('success')) {
        return back()->withErrors(['captcha' => 'Captcha verification failed'])->withInput();
    }

    if (Auth::attempt($request->only('email','password'))) {
        $request->session()->regenerate();

        if(Auth::user()->is_admin){
            return redirect()->route('admin.menu');
        } else {
            return redirect()->route('show.menu');
        }
    }

    return back()->withErrors([
        'login' => 'Invalid credentials. Please try again.',
    ])->withInput();
}




    public function logout(Request $request)
    {
         Auth::logout();

         $request->session()->invalidate();
         $request->session()->regenerateToken();

         return redirect()->route('show.menu');

        
    }






    
    public function registerApi(Request $request){
           $validate= Validator::make($request->all(),[
             'f_name'=>'required|max:255|min:2',
            'l_name'=>'required|max:255|min:2',
            'username'=>'required|max:255|min:2|unique:users',

            'email' => [
    'required',
    'email',
    'unique:users',
    'regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/'
    ],


            'address_line_1'=>'max:100|min:5',
            'address_line_2'=>'max:100|min:0',
            'city'=>'max:50|min:2',
            'state'=>'max:50|min:2',
            'postal_code'=>'max:10|min:5',
            'country'=>'max:50|min:2',

            'phone_number' => 'required|string|regex:/^09\d{9}$/|unique:users',


            'password' => ['required', 'confirmed', RulesPassword::min(8)
            ->mixedCase()
            ->letters()
            ->numbers()
            ->symbols()
            ->uncompromised(),
            
                        ],
            'accepted_terms' => 'required|boolean',
            'accepted_privacy' => 'required|boolean',
           ]);
         



        if($validate->fails()){
             return response()->json(
                ["Status"=>"error",
                "message" =>$validate->errors()->getMessages()
            ], status:200);
        }
       $validated=$validate->validated();
        


        $user= new User();
        $user->f_name= $validated['f_name'];
        $user->l_name= $validated['l_name'];
        $user->username= $validated['username'];
        $user->email= $validated['email'];
        $user->phone_number= $validated['phone_number'];
        $user->password= Hash::make($validated['password']);
        $user->accepted_terms = $validated['accepted_terms'];
        $user->accepted_privacy = $validated['accepted_privacy'];
     
        if ($user->save()) {

    event(new Registered($user)); // 🔥 SEND VERIFICATION EMAIL

     return response()->json([
        "Status" => "Success",
        "message" => "Success created"
    ], 200);
}

            return response()->json(
                ["Status"=>"error",
                "message" =>"Unknown Error"
            ], status:200);




    }



 
public function loginApi(Request $request)
{
    $validated = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    $user = User::where('email', $validated['email'])->first();

    if(!$user || !Hash::check($validated['password'], $user->password)){
        return response()->json([
            'Status' => 'error',
            'message' => 'Invalid credentials'
        ], 401);
    }

    if(!$user->hasVerifiedEmail()){
    return response()->json([
        'Status' => 'unverified',
        'message' => 'Please verify your email first'
    ], 403);
}

    $token = $user->createToken('mobile_token')->plainTextToken;

    return response()->json([
        'Status' => 'success',
        'data' => [
            'user' => $user,
            'token' => $token
        ],
        'message' => 'Logged in Successfully'
    ], 200);
}

public function resendVerification(Request $request)
{
    $request->validate([
        'email' => 'required|email'
    ]);

    $user = User::where('email', $request->email)->first();

    if(!$user){
        return response()->json([
            "message" => "User not found"
        ], 404);
    }

    $user->sendEmailVerificationNotification();

    return response()->json([
        "message" => "Verification email sent"
    ]);
}




}
