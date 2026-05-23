<?php

namespace App\Mail;

use App\Models\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class SendOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */

    public $verification_code;
    public $company_id;

    public function __construct($verification_code,$company_id)
    {
        $this->verification_code = $verification_code;
        $this->company_id = $company_id;
    }

   
    public function build(){


        //  $data = Company::where('id', $this->company_id)->get();
         $data = DB::table('companies')->where('id',$this->company_id)->first();

        return $this->subject('Verification Of Your E-mail')
                    ->view('emails.verify-company')
                    ->with(['verification_code'=>$this->verification_code,'owner_name'=>$data->name]);

    }

}
