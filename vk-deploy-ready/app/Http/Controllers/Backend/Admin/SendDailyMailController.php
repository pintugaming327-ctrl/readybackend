<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Exceptions\GeneralException;
use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\MailReportingOfficer;
use App\Models\Auth\User;
use App\Models\Tabtrainingstatus;
use Carbon\Carbon;
use Mail;

class SendDailyMailController extends Controller
{
    public function sendDailyMail()
    {

        $Tab = Tabtrainingstatus::whereIn('role_id', [3, 4])->whereIn('status', [3, 4])
            ->whereHas('trainings', function ($query) {
                $query->where('lastnominne', '>', Carbon::now());
            })
            ->get();


        // Get user IDs grouped by reporting manager ID
        $groupedResults = $Tab->groupBy('reportingmanager_id');
        // Initialize arrays to store user IDs and reporting manager IDs
        $userIds = [];
        $reportingManagerIds = [];
        // dd($Tab,$groupedResults, $groupedResults->count());
        // Process the grouped results
        foreach ($groupedResults as $reportingManagerId => $items) {
            $reportingManagerIds[] = $reportingManagerId;
            foreach ($items as $item) {
                $userIds[] = $item->user_id;
            }
            $countTab = $groupedResults->count(); // Count of reporting manager IDs
            $uniqueUserIds = array_unique($userIds); // Unique user IDs
            if ($countTab  > 0) {
                $candidates = User::whereIn('id', $uniqueUserIds)->select(DB::raw("CONCAT(users.first_name, ' ', users.last_name,'(',users.emp_code,')') AS user_name"))->get();

                $candidate_name = array();
                foreach ($candidates as $candidate) {
                    $candidate_name[] = $candidate->user_name;
                }
                $candidate_name = implode(' and ', $candidate_name);
                $reportingmanagerEamilId = User::where('id', $reportingManagerId)->pluck('email')->first();

                $content = view('backend.trainings.mail.nominationMail', ['candidate_name' => $candidate_name])->render();
                unset($candidate_name);
                unset($userIds);
                $cc=array('vidya.kosh@nic.in','uma.s@nic.in');
                $reportingmanagerEamilId=array('vidya.kosh@nic.in');
                $subject="You have training nomination request pending at Vidyakosh";
                Mail::to($reportingmanagerEamilId)
                    ->cc($cc)
                    ->send(new MailReportingOfficer($content,$subject));
            }
        }
        return true;
    }
}
