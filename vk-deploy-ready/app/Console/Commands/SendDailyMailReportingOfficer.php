<?php

namespace App\Console\Commands;

use App\Mail\MailReportingOfficer;
use App\Http\Controllers\Backend\Admin\SendDailyMailController;
use App\Models\Auth\User;
use App\Models\Tabtrainingstatus;
use App\Models\Crttraining;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
//use Mail;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Transport\Dsn;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class SendDailyMailReportingOfficer extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:dailymail';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send daily mail to reporting officer';


    public function __construct()
    {
        parent::__construct();
    }

    // public function handle()
    // {
    //     $emails = ['vidya.kosh@nic.in', 'singhluckysingh2@gmail.com'];

    //     foreach ($emails as $email) {
    //         try {
    //             // Send a raw test email
    //             Mail::raw('This is a test email from Laravel 9.', function ($message) use ($email) {
    //                 $message->to($email)
    //                     ->subject('SMTP Test Email');
    //             });

    //             $this->info("Mail sent to: $email");
    //         } catch (TransportExceptionInterface $e) {
    //             $this->error("SMTP Transport Error for $email: " . $e->getMessage());
    //         } catch (\Exception $e) {
    //             $this->error("Failed to send to $email: " . $e->getMessage());
    //         }
    //     }
    // }

    /* public function handle()
    {
        Log::info('MAIL_ENCRYPTION: ' . config('mail.encryption'));
        Log::info('MAIL_USERNAME: ' . config('mail.mailers.smtp.username'));
        Log::info('MAIL_USERNAME: ' . config('mail.mailers.smtp.password'));
        Log::info('MAIL_ENCRYPTION: ' . config('mail.mailers.smtp.encryption'));
        $emails = ['vidya.kosh@nic.in', 'singhluckysingh2@gmail.com'];

        foreach ($emails as $email) {
            try {
                Mail::raw('This is a test email from Laravel 9.', function ($message) use ($email) {
                    $message->to($email)
                        ->subject('Test Mail from Laravel 9');
                });

                echo "Mail sent to: $email\n";
            } catch (\Exception $e) {
                echo "Failed to send to $email. Error: " . $e->getMessage() . "\n";
            }
        }
    }
        /

    /* try {
        $tabRecords = Tabtrainingstatus::whereIn('role_id', [3, 4])
            ->whereIn('status', [3, 4])
            ->whereHas('trainings', function ($query) {
                $query->where('lastnominne', '>', Carbon::now());
            })
            ->get();

        $groupedResults = $tabRecords->groupBy('reportingmanager_id');

        foreach ($groupedResults as $reportingManagerId => $items) {
            $userIds = $items->pluck('user_id')->unique()->toArray();

            $candidates = User::whereIn('id', $userIds)
                ->select(DB::raw("CONCAT(first_name, ' ', last_name, '(', emp_code, ')') AS user_name"))
                ->pluck('user_name')
                ->toArray();

            $candidateNamesString = implode(' and ', $candidates);

            $reportingManagerEmail = User::where('id', $reportingManagerId)->value('email');

            if ($reportingManagerEmail) {
                $subject = "You have training nomination request pending at Vidyakosh";
                $body = "Dear Sir/Ma'am,\n\nYou have pending training nomination(s) for: " . $candidateNamesString . ".\nPlease take necessary action.\n\nRegards,\nVidyakosh Team";

                Mail::raw($body, function ($message) use ($reportingManagerEmail, $subject) {
                    // $message->to($reportingManagerEmail)
                    $message->to('vidya.kosh@nic.in')
                            ->subject($subject);
                });

                $this->info("Plain text mail sent to: {$reportingManagerEmail}");
            }
        }

        return Command::SUCCESS;
    } catch (\Exception $e) {
        Log::error("Failed to send plain mail: " . $e->getMessage());
        $this->error("Command failed: " . $e->getMessage());
        return Command::FAILURE;
    }
        
} */

    /* * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
         
        try {
            // Fetch records with required conditions
            $tabRecords = Tabtrainingstatus::whereIn('role_id', [3, 4])
                ->whereIn('status', [3, 4])
                ->whereHas('trainings', function ($query) {
                    $query->where('lastnominne', '>', Carbon::now());
                })
                ->get();
            // Group by reporting manager
            $groupedResults = $tabRecords->groupBy('reportingmanager_id');
            $reportingManagerEmails = [];
            foreach ($groupedResults as $reportingManagerId => $items) {
                $userIds = [];
                foreach ($items as $item) {
                    $userIds[] = $item->user_id;
                }
                $uniqueUserIds = array_unique($userIds);
                // Fetch candidate names
                $candidates = User::whereIn('id', $uniqueUserIds)
                    ->select(DB::raw("CONCAT(first_name, ' ', last_name, '(', emp_code, ')') AS user_name"))
                    ->get();
                $candidateNames = $candidates->pluck('user_name')->toArray();
                $candidateNamesString = implode(' and ', $candidateNames);
                // Fetch reporting manager's email
                $reportingManagerEmail = User::where('id', $reportingManagerId)->pluck('email')->first();
                if ($reportingManagerEmail) {
                    $reportingManagerEmails[] = [
                        'email' => $reportingManagerEmail,
                        'content' => view('backend.trainings.mail.nominationMail', [
                            'candidate_name' => $candidateNamesString
                        ])->render(),
                    ];
                }
            }
            $subject = "You have training nomination request pending at Vidyakosh";
            foreach ($reportingManagerEmails as $emailData) {
                try {
                    $cc = ['uma.s@nic.in'];
                     Mail::to($emailData['email'])
                    //  ->cc($cc)
                   // Mail::to('vidya.kosh@nic.in','singhluckysingh2@gmail.com')
                        //->queue(new MailReportingOfficer($emailData['content'], $subject));
                        ->queue(new MailReportingOfficer($emailData['content'], $subject));
                    $this->info("Mail queued successfully for: {$emailData['email']}");
                } catch (\Exception $e) {
                    Log::error("Failed to send mail to {$emailData['email']}. Error: " . $e->getMessage());
                    $this->error("Mail failed to: {$emailData['email']}");
                }
            }
            return Command::SUCCESS;
        } catch (\Exception $e) {
            Log::error("SendDailyMailReportingOfficer failed: " . $e->getMessage());
            $this->error("Command failed: " . $e->getMessage());
            return Command::FAILURE;
        }
    }

    /*
     * Execute the console command.
     *
     * @return int
     
    public function handle()
    {

        // Fetch the records with the necessary conditions
        $tabRecords = Tabtrainingstatus::whereIn('role_id', [3, 4])
            ->whereIn('status', [3, 4])
            ->whereHas('trainings', function ($query) {
                $query->where('lastnominne', '>', Carbon::now());
            })
            ->get();

        // Group the results by reporting manager ID
        $groupedResults = $tabRecords->groupBy('reportingmanager_id');

        // Prepare arrays to store user IDs and reporting manager IDs
        $reportingManagerEmails = [];
        $reportingManagerIds = [];
        $userIds = [];

        // Iterate over the grouped results
        foreach ($groupedResults as $reportingManagerId => $items) {
            // Collect unique user IDs
            $reportingManagerIds[] = $reportingManagerId;
            foreach ($items as $item) {
                $userIds[] = $item->user_id;
            }

            // Process unique user IDs outside the loop
            $uniqueUserIds = array_unique($userIds);

            if (count($reportingManagerIds) > 0) {
                // Fetch user names in one query
                $candidates = User::whereIn('id', $uniqueUserIds)
                    ->select(DB::raw("CONCAT(first_name, ' ', last_name, ' (', emp_code, ')') AS user_name"))
                    ->get();

                // Prepare the candidate names
                $candidateNames = $candidates->pluck('user_name')->toArray();
                $candidateNamesString = implode(' and ', $candidateNames);

                // Fetch the reporting manager's email
                $reportingManagerEmail = User::where('id', $reportingManagerId)->pluck('email')->first();

                // Store email content for later sending
                $reportingManagerEmails[] = [
                    'email' => $reportingManagerEmail,
                    'content' => view('backend.trainings.mail.nominationMail', ['candidate_name' => $candidateNamesString])->render(),
                ];

                // Reset user IDs for the next reporting manager
                $userIds = [];
            }
        }
                 $subject = "You have training nomination request pending at Vidyakosh";
        // Send emails after processing all records
        foreach ($reportingManagerEmails as $emailData) {
            $cc = ['vidya.kosh@nic.in', 'uma.s@nic.in'];
            Mail::to($emailData['email'])
                ->cc($cc)
                ->queue(new MailReportingOfficer($emailData['content'],$subject));
        }

        return Command::SUCCESS;
    }*/
}
