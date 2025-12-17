<?php

namespace App\Jobs;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Mail\SendResetPasswordMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendResetPasswordJob implements ShouldQueue
{
    use Queueable;
    private $email;
    /**
     * Create a new job instance.
     */
    public function __construct($email)
    {
        $this->email = $email;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $code = DB::table('reset_email_password')
            ->where('email', $this->email)
            ->where('expire_at', ">", now())->first();
        if (!$code) {
            $code = Str::random(6);
            DB::table('reset_email_password')->insert([
                'email' => $this->email,
                'code' => $code,
                'expire_at' => now()->addMinutes(10)
            ]);
        }
        Mail::to($this->email)->send(new SendResetPasswordMail($code));
    }
}
