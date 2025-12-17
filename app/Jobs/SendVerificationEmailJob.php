<?php

namespace App\Jobs;

use Illuminate\Support\Str;
use App\Mail\SendVerifyEmailMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendVerificationEmailJob implements ShouldQueue
{
    use Queueable;


    private $email;
    /**
     * Create a new job instance.
     */
    public function __construct(String $email)
    {
        $this->email = $email;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $code = DB::table('verify_email')
            ->where('email', $this->email)
            ->where('expire_at', ">", now())->first();

        if (!$code) {
            $code = Str::random(8);
            DB::table('verify_email')->insert([
                'email' => $this->email,
                'code' => $code,
                'expire_at' => now()->addMinutes(10)
            ]);
        }

        Mail::to($this->email)->send(new SendVerifyEmailMail($code));
    }
}
