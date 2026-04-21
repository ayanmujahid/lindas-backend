<?php

namespace App\Http\Controllers;

use App\Models\{User, UserVerify};
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\UserRequest;
use App\Repositories\{FileRepository};
use Mail;

class UserController extends Controller
{
    protected $file;
    public function __construct(FileRepository $file)
    {
        $this->file = $file;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny',User::class);
        $user = User::leftJoin('roles','users.role_id','=','roles.id');
        if(isset($_GET['sortCol'])){
            $user = $user->orderBy($_GET['sortCol'],($_GET['sortByDesc']==1?'desc':'asc'));
        }else{
            $user = $user->orderBy('users.id','desc');
        }
        if(!empty($_GET['search'])){
            $user = $user->Where(
                function($query) {
                $q = $_GET['search'];
                $query->orWhere('users.name', 'like', '%'.$q.'%')->orWhere('users.email', 'like', '%'.$q.'%')
                ->orWhere('users.phone', 'like', '%'.$q.'%')
                ->orWhere('roles.title', 'like', '%'.$q.'%')->orWhere('roles.name', 'like', '%'.$q.'%');
            });
        }
        if(!empty($_GET['role_id'])){
            $user = $user->where('role_id',$_GET['role_id']);
        }
        $user=$user->select('users.id', 'users.phone','users.email','users.name','users.role_id','roles.title as role_name', 'users.is_email_verified');
        $user=$user->where('users.id','<>',$request->user()->id);
        if(isset($_GET['perpage'])&&intval($_GET['perpage'])>0){
            $user=$user->paginate($_GET['perpage']);
        }else{
            $user=$user->get();
        }
        return UserResource::collection($user);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserRequest $request)
    {
        Gate::authorize('create',User::class);
        $user = User::create($request->only('name','is_email_verified', 'first_name', 'last_name', 'username', 'phone', 'email', 'password', 'role_id', 'last_active', 'meeting_url', 'legal_business_name', 'dba_name', 'address', 'address_optional', 'country', 'state', 'city', 'zip', 'how_do_here_about_us', 'ref_by_sale_rep', 'business_license_no', 'otp_vape_license_no', 'federal_ein_no', 'driving_license_no', 'bank_name'));
        $user->password = Hash::make($user->password);
        $user->save();
        if($request->image){
            $this->file->create([$request->image], 'sailing_permits', $user->id, 1);
        }

        // Handling multiple image uploads with separate folders using FileRepository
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
    
        return new UserResource($user);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        Gate::authorize('view',$user);
        return new UserResource($user);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(UserRequest $request, User $user)
    {
        Gate::authorize('update',$user);
        $user->update($request->only('name', 'is_email_verified', 'first_name', 'last_name', 'username', 'phone', 'email', 'password', 'role_id', 'last_active', 'meeting_url', 'legal_business_name', 'dba_name', 'address', 'address_optional', 'country', 'state', 'city', 'zip', 'how_do_here_about_us', 'ref_by_sale_rep', 'business_license_no', 'otp_vape_license_no', 'federal_ein_no', 'driving_license_no', 'bank_name'));
       
        if($request->password!=''){
            $user->password = Hash::make($request->password);
            $user->save();
        }
        $user_id = encrypt($user->id);

        Mail::send('emails.user_verification', ['user' => $user, 'user_id' => $user_id], function ($message) use ($request) {
            $message->from(env('MAIL_FROM_ADDRESS')); // Set sender email & name
            $message->to($request->email); // Send email to the registered user
            $message->subject('Your Account Is Verified'); // Set meaningful subject
        });

        if($request->image){
            $this->file->create([$request->image], 'users', $user->id, 1);
        }
        return new UserResource($user);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        Gate::authorize('delete',$user);
        $user->delete();
        return response()->json(null, 204);
    }
}
