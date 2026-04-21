<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{User};
use Str;
use Auth;
use Hash;
use Session;
use App\Mail\SignUp;
use Carbon\Carbon; 
use DB; 
use App\Mail\MarkupMail;
use App\Mail\ForgetPassword;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // Validate the form data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:3|max:48',
            'email' => 'required|unique:users|max:100',
            'password' => 'required|string|min:3|max:32',
        ]);

        // If validation fails, return the errors
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role_id' => 2,
            ]);

            if($user){
                // Mail::to($request->email)->send(new SignUp());

                $credentials = $request->only('email', 'password');
                if (Auth::attempt($credentials)) {
                    return response()->json(['status' => 'true']);
                    // return redirect()->intended('/')->withSuccess('You have Successfully loggedin');
                }
            } 
            else{
                return response()->json(['status' => 'false']);
                // return redirect()->back();
            }
        }
        catch (\Exception $e) {
            // Return a JSON response with the validation errors
            return response()->json(['errors' => $e->getMessage()], 422);
        }
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            return response()->json(['status' => true]);
        }
        else{
            return response()->json(['status' => false]);
        }
    }

    public function logout(Request $request) 
    {
        Auth::logout();
        return redirect('/');
    }

    public function submitForgetPasswordForm(Request $request){
        
        $request->validate([
            'email' => 'required|email|exists:users',
        ]);
  
        $token = Str::random(64);

        DB::table('password_resets')->insert([
            'email' => $request->email, 
            'token' => $token, 
            'created_at' => Carbon::now()
        ]);

        // Mail::send('emails.forgetPassword', ['token' => $token], function($message) use($request){
        //     $message->to($request->email);
        //     $message->subject('Reset Password');
        // });
        try {
            Mail::to($request->email)->send(new ForgetPassword($token));
        } catch (\Exception $e) {
            Log::error('Failed to send forget password email: ' . $e->getMessage());
        }

        return back()->with('message', 'We have e-mailed your password reset link!');
    }

    public function showResetPasswordForm($token) { 
        return view('frontend.auth.resetpass', ['token' => $token]);
    }

    public function submitResetPasswordForm(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users',
            'email_token' => 'required',
            'password' => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required'
        ]);

        $updatePassword = DB::table('password_resets')
                            ->where([
                            'email' => $request->email, 
                            'token' => $request->email_token
                            ])
                            ->first();
       
        if(!$updatePassword){
            return back()->withInput()->with('error', 'Invalid token!');
        }

        $user = User::where('email', $request->email)
                    ->update(['password' => Hash::make($request->password)]);

        DB::table('password_resets')->where(['email'=> $request->email])->delete();
        return redirect('/')->with('password_changed', 'Your password has been changed!');
    }
}
