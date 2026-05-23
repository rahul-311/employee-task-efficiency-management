<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Models\Company;
use App\Mail\SendOtpMail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Routing\RedirectController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class CompanyController extends Controller
{
    
    public function create(){
        return view('auth.register-company');
    }


    public function store(Request $request)
    {
        // Validate the request data
        $data = $request->validate([
            'company_name' => 'required|max:255',
            'company_email' => 'required|max:255|unique:companies,email',
            'owner_name' => 'required|max:255',
            'password' => 'required|min:6|confirmed'
        ]);
    
        // Generate OTP for company verification
        $otp = Str::random(6);
    
        // Create company
        $company_create = Company::create([
            'name' => $data['company_name'],
            'email' => $data['company_email'],
            'otp' => $otp,
            'is_verified' => false,
        ]);
    
        // Get the role for 'Owner'
        $role = DB::table('roles')->where('name', 'Owner')->first();
    
       
        // Create user (owner)
       $insert = User::create([
            'company_id' => $company_create->id,
            'role_id' => $role->id,
            'name' => $data['owner_name'],
            'email' => $data['company_email'],
            'password' => bcrypt($data['password']), 
            'created_at' => now(),
        ]);

        if($insert){

              // Send OTP via email
        Mail::to($company_create->email)->send(new SendOtpMail($otp, $company_create->id));
    
        // Return response
        return redirect()->route('verify.company', ['company_id' => $company_create->id])
                         ->with('success', 'OTP sent to your email. Please verify.');

        }else{

            echo "Error Inserting user";
        }
    
      
    }
    


    public function verifyView($company_id){

        return view('auth.verify-company',compact('company_id'));

    }

    public function verifyOtp(Request $request){


       
        $data= $request->validate([
            'company_id' => 'required|exists:companies,id',
            'verification_code'=>'required|max:6'
        ]);

        $company_id=$request->company_id;


        $company_data = DB::table('companies')->where('id',$company_id)->first();

        if($data['verification_code']===$company_data->otp){

            DB::table('companies')->where('id',$company_id)->update([
                'email_verified_at'=>now(),
                'is_verified'=>true,
                'otp'=>null,
            ]);


            $role = DB::table('roles')->where('name','Owner')->first();
            $owner = User::where('company_id',$company_id)
                        ->where('role_id',$role->id)
                        ->first();

            Auth::login($owner);

            return redirect()->route('dashboard.index')->with('success', 'Email verified successfully! Welcome to your dashboard.');
            
        }else{

            return redirect()->back()->with('error','Wrong verification code entered.');

        }

    }




}
