<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\DB;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class forgetPasswordOtp extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */

     public $verification_code;
     public $user_id;

    public function __construct($verification_code,$user_id)
    {
        $this->verification_code=$verification_code;
        $this->user_id=$user_id;
    }

  

    public function build(){

         //  $data = Company::where('id', $this->company_id)->get();
         $data = DB::table('users')->where('id',$this->user_id)->first();

        return $this->subject('Forget Password Request')
                    ->view('emails.forget-password')
                    ->with(['verification_code'=>$this->verification_code,'user_name'=>$data->name]);

    }

}
