<?php

namespace App\Http\Controllers;

use App\Models\Ip;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\forgetPasswordOtp;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    

    public function showLoginForm(){

        return view('auth.company-login');

    }


    // public function login(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email|exists:users,email',
    //         'password' => 'required|min:6'
    //     ]);

    //     if (Auth::attempt($request->only('email', 'password'))) {
    //         return redirect()->route('dashboard.index')->with('success', 'Welcome back!');
    //     }

    //     return back()->withErrors(['email' => 'Invalid credentials.']);
    // }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6'
        ]);


            // Step 1: Get public IP
        // $ip = Http::get('https://api.ipify.org')->body();

        // // Step 2: Check if IP is allowed
        // $isAllowed = \App\Models\Ip::where('ip_address', $ip)->exists();

        // if (!$isAllowed) {
        //     return redirect()->back()->with('error','Sorry! System is not accessible with unverified network.');
        // }

        if (Auth::attempt($request->only('email', 'password'))) {
            return redirect()->route('dashboard.index')->with('success', 'Welcome back!');
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }


    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'You have logged out.');
    }


    
    public function forgetPassword(){

        return view('auth.forget-password');

    }

    public function checkEmailToVerify(Request $request){

        $check_verify = $request->validate([
            'email'=>'required|max:255|exists:users,email'
        ]);

        $user = User::where('email', $check_verify['email'])->first();
        $verification_code = Str::random(6);

        User::where('email', $check_verify['email'])->update([
            'forget_pass_code'=>$verification_code,
            'is_verified'=>false,

        ]);

        // Send OTP via email
        Mail::to($user->email)->send(new forgetPasswordOtp($verification_code, $user->id));

        // Return response
        return redirect()->route('verify.useremail', ['user_id' => $user->id])
                        ->with('success', 'Verification Code sent to your email. Please verify.');

        
    }


    public function verifyUserEmail($user_id){

        return view('auth.verify-usersemail',compact('user_id'));

    }

    public function verifyUsermailWithOtp(Request $request){

        $data= $request->validate([
            'user_id' => 'required|exists:users,id',
            'verification_code'=>'required|max:6'
        ]);

        $user_id=$request->user_id;


        $user_data = DB::table('users')->where('id',$user_id)->first();

        if($data['verification_code']==$user_data->forget_pass_code){

            DB::table('users')->where('id',$user_id)->update([
                'forget_pass_code'=>null,
            ]);

            return redirect()->route('set.new.password',['user_id'=>$user_data->id])->with('success', 'Email verified successfully! Create New Password.');
            
        }else{

            return redirect()->back()->with('error','Wrong verification code entered.');

        }

    }


    public function setNewPassword($user_id){

        return view('auth.set-new-password', compact('user_id'));

    }

    public function updateNewPassword(Request $request){

        $request->validate([
           'user_id' => 'required|exists:users,id',
           'password' => 'required|min:6|confirmed'
        ]);

       $users = User::where('id',$request->user_id)->first();

       if($users){

        User::where('id',$request->user_id)->update([
            'password'=>bcrypt($request->password),
        ]);

        return redirect()->route('login')->with('success','Successfully! Your new password is set.');

       }else{

        return redirect()->back()->with('error','User Not Found.');

       }


    }


    public function loginIP(){

        $whitelistIps= Ip::all();
        return view('dashboard.ip.ip-list',compact('whitelistIps'));

    }
    

    public function storeIp(Request $request){

        $check_already_exist = Ip::where('ip_address',trim($request->ip))->first();

        if($check_already_exist){

             return redirect()->back()->with('error','Sorry! This Ip is already exist');

        }

        
        $store_ip = Ip::create([
            'ip_address'=>trim($request->ip),
        ]);

        return redirect()->back()->with('success','Ip Successfully Added');  

    }


    public function destroyIp($id){

        $ip = Ip::find($id);
        $ip->delete();
        
        return redirect()->back()->with('success','Ip Deleted Successfully');

    }


}
