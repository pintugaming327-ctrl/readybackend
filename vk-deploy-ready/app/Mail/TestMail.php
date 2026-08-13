<?php 
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class TestMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $testMessage;

    public function __construct($testMessage)
    {
        $this->testMessage = $testMessage;
    }

    public function build()
    {
        // Log mail config to verify what's being used inside the queued job
        Log::info('MAIL_USERNAME: ' . config('mail.username'));
        Log::info('MAIL_PASSWORD: ' . config('mail.password'));
        Log::info('MAIL_ENCRYPTION: ' . config('mail.encryption'));
        Log::info('MAIL_USERNAME: ' . config('mail.mailers.smtp.username'));

        return $this->from('vidya.kosh@nic.in')
                    ->subject('Test Queue Email')
                    ->view('backend.emails.test')
                    ->with([
                        'testMessage' => $this->testMessage,
                    ]);
    }
}
