<?php

namespace App\Console\Commands;

use App\Mail\MailReportingOfficer;
use App\Models\Auth\User;
use App\Models\Auth\UserDetails;
use App\Models\EmpUserFunction;
use App\Models\UserTrack;
use Carbon\Carbon;
use DB;
use Illuminate\Console\Command;
use Mail;

class SendWeeklyMailSio extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:weeklymailtosio';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command is used to send a weekly email to the SIO for STC officers who are retiring within the next month';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $dataMail=[];
        $allStateCorIds = UserTrack::where('state_id', '!=', 44)
        ->distinct()
        ->pluck('user_id')
        ->toArray();
        
            $users=User::whereIn('id',$allStateCorIds)->where('is_admin',1)->where('active',1)->select('id','last_name','first_name','superannuation_date','email','emp_code')->get();
            
            $getUserId=array();
            // $retirementDate = $user->retirement_date; // Replace with your actual retirement date field
            foreach ($users as $user) {
                $retirementDate = $user->superannuation_date; // Replace with your actual retirement date field
                // Check if the retirement date is in the current month
                if (Carbon::parse($retirementDate)->isCurrentMonth()) {
                            // Check if the retirement date is in the current month
                        $isRetirementThisMonth = Carbon::parse($retirementDate)->isCurrentMonth();
                        $getUserId[]=$user->id;

                        $repotingManegercode= UserDetails::where('user_id',$user->id)->pluck('reportingmanager_id')->first();
                        $repotingManegerEmail=EmpUserFunction::where('empcode',$repotingManegercode)->where('function_as_id',6)->pluck('email')->first();
                        
                        $dataMail[]=[
                            'sio_email'=>$repotingManegerEmail,
                            'state_admin_name' => $user->first_name.' '.$user->last_name.'('.$user->emp_code.')',
                            'state_email'=>$user->email,
                            'returment_date'=>Carbon::parse($retirementDate)->format('d-m-Y'),

                        ];
                    }
            }
                
              
        $subject="Notification of State Coordinator Retirement and Request for Update on Vidyakosh Portal";
        foreach ($dataMail as $emailData) {
           $content= view('backend.trainings.mail.sioNotificationMail', ['candidate_name' => $emailData['state_admin_name']])->render();
             $cc = ['uma.s@nic.in'];
             array_push($cc,$emailData['state_email']);
            Mail::to($emailData['sio_email'])
            // Mail::to('vidya.kosh@nic.in')
                //  ->cc($cc)
                ->queue(new MailReportingOfficer($content,$subject));
                $cc=[];
            }
           return Command::SUCCESS;
    }
    
}
