<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{User, UserVerify};
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Http\Resources\UserResource;
use App\Http\Requests\{ProfileRequest, RegisterRequest, UserRequest};
use App\Repositories\{FileRepository};
use Mail;
use DB; 
use Carbon\Carbon; 
use App\Mail\ForgetPassword;
use Illuminate\Support\Facades\Log;


class ApiAuthController extends Controller
{
    protected $file;
    public function __construct(FileRepository $file)
    {
        $this->file = $file;
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:6',
        ]);
        if ($validator->fails()) {
            return response(['errors' => $validator->errors()->all()], 422);
        }
        $user = User::where('email', $request->email)->first();
        if ($user) {
            if ($user->is_email_verified == 1) {
                if (Hash::check($request->password, $user->password)) {
                    $token = $user->createToken('BeerGoggles Token Grant')->accessToken;
                    $response = ['token' => $token, 'user' => $user];
                    return response($response, 200);
                } else {
                    $response = ["message" => "Password mismatch"];
                    return response($response, 422);
                }
            } else {
                if (Hash::check($request->password, $user->password)) {
                    $token = $user->createToken('BeerGoggles Token Grant')->accessToken;
                    $response = ['token' => $token, 'user' => $user];
                    return response($response, 200);
                }
                $response = ["message" => "Password doesn't match"];
                return response($response, 422);
            }
        } else {
            $response = ["message" => 'User does not exist'];
            return response($response, 422);
        }
    }

    public function logout(Request $request)
    {
        $token = $request->user()->token();
        $token->revoke();
        $response = ['message' => 'You have been successfully logged out!'];
        return response($response, 200);
    }

    public function updateprofile(ProfileRequest $request)
    {
        $arr = [
            'name' => $request->name,
            'email' => $request->email,
        ];
        if (isset($request->password)) {
            if (strlen($request->password) < 60) {
                $arr['password'] = Hash::make($request->password);
            }
        }

        $data = User::where('id', $request->user()->id)->update($arr);
        if ($request->file) {
            $this->file->create([$request->file], 'users', $request->user()->id, 1);
        }
        return new UserResource(User::find($request->user()->id));
    }
    public function sendOtp(Request $request)
    {
        $otp = random_int(1000, 9999);
        $token = request()->bearerToken();
        UserVerify::create([
            'user_id' => $request->user()->id,
            'token' => $token,
            'otp' => $otp
        ]);
        Mail::send('emails.emailVerificationEmail', ['token' => $token, 'otp' => $otp], function ($message) use ($request) {
            $message->to($request->user()->email);
            $message->subject('Email Verification Mail');
        });
        $user_detail = User::where('id', $request->user()->id)->first();

        $response = ['token' => $token, 'user' => $user_detail];
        return response($response, 200);
    }


    public function register(UserRequest $request)
    {
        $attributes = $request->only(
            'first_name',
            'username',
            'phone',
            'email',
            'password',
            'last_active',
            'last_name',
            'legal_business_name',
            'dba_name',
            'address',
            'address_optional',
            'country',
            'state',
            'city',
            'zip',
            'how_do_here_about_us',
            'ref_by_sale_rep',
            'business_license_no',
            'otp_vape_license_no',
            'federal_ein_no',
            'driving_license_no',
            'bank_name',


        );
        $attributes['password'] = Hash::make($request->password);
        $attributes['role_id'] = 2;
        $attributes['name'] = $request->first_name . ' ' . $request->last_name;
        $user = User::create($attributes);
        $user->save();
        $user = User::where('email', $request->email)->first();
        if ($request->hasFile('dba_name_image')) {
            $this->file->create([$request->file('dba_name_image')], 'dba_names', $user->id, 1);
        }
    
        if ($request->hasFile('otp_vape_license_image')) {
            $this->file->create([$request->file('otp_vape_license_image')], 'otp_vape_licenses', $user->id, 1);
        }
    
        if ($request->hasFile('federal_ein_document')) {
            $this->file->create([$request->file('federal_ein_document')], 'federal_ein_documents', $user->id, 1);
        }
    
        if ($request->hasFile('void_check')) {
            $this->file->create([$request->file('void_check')], 'void_checks', $user->id, 1);
        }

        $user_id = encrypt($user->id);

Mail::send('emails.user_registration', ['user' => $user, 'user_id' => $user_id], function ($message) use ($request) {
    $message->from(env('MAIL_FROM_ADDRESS')); // Set sender email & name
    $message->to($request->email); // Send email to the registered user
    $message->bcc('pspatel2392@gmail.com'); // Add BCC
    $message->subject('Signup Successful'); // Set meaningful subject
});

        
        
        if ($user) {
            if (Hash::check($request->password, $user->password)) {
                $token = $user->createToken('beerGooglesApi Token Grant')->accessToken;
                $response = ['token' => $token, 'user' => $user];
                return response($response, 200);
            }
            $response = ["message" => "Password doesn't match"];
            return response($response, 422);
        } else {
            $response = ["message" => 'User does not exist'];
            return response($response, 422);
        }

    }


   public function verifyEmail(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::findOrFail($request->user_id);

        if ($user->is_email_verified == 1) {
            return response()->json([
                'success' => false,
                'message' => 'Email is already verified'
            ], 200);
        }

        $user->is_email_verified = 1;
        $user->email_verified_at = now();
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Email verified successfully',
            'user' => $user
        ], 200);
    }
    // public function verifyAccount(Request $request, $otp)
    // {
    //     $token = $request->bearerToken();
    //     $verifyUser = UserVerify::where('user_id', $request->user()->id)->where('otp', $otp)->first();
    //     $date = date('Y/m/d H:i:s');
    //     $message = 'Sorry your email cannot be identified.';
    //     if (!is_null($verifyUser)) {
    //         $user = $verifyUser->user;
    //         if (!$user->is_email_verified) {
    //             $verifyUser->user->is_email_verified = 1;
    //             $verifyUser->user->email_verified_at = $date;
    //             $verifyUser->user->save();
    //             $message = "Your e-mail is verified. You can now login.";
    //         } else {
    //             $message = "Your e-mail is already verified. You can now login.";
    //         }
    //     }

    //     $user_detail = User::where('id', $request->user()->id)->first();

    //     return response(['token' => $token, 'user' => $user_detail, 'message' => $message], 200);

    public function apiForgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $token = Str::random(64);

        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email], 
            ['token' => $token, 'created_at' => Carbon::now()]
        );

        try {
            Mail::to($request->email)->send(new ForgetPassword($token));
        } catch (\Exception $e) {
            Log::error('Failed to send forget password email: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to send reset email. Please try again later.'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'A password reset link has been sent to your email.'
        ], 200);
    }



    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'email_token' => 'required',
            'password' => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $updatePassword = DB::table('password_resets')
            ->where([
                'email' => $request->email,
                'token' => $request->email_token
            ])
            ->first();

        if (!$updatePassword) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid token!'
            ], 400);
        }

        User::where('email', $request->email)
            ->update(['password' => Hash::make($request->password)]);

        // Delete the reset token after password change
        DB::table('password_resets')->where(['email' => $request->email])->delete();

        return response()->json([
            'success' => true,
            'message' => 'Your password has been changed successfully!'
        ]);
    }
}
