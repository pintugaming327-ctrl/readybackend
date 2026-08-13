<?php

namespace App\Jobs;

use App\Mail\MultipleAttachedEmail;
use App\Models\OfficeOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Log;
use Mail;

class SendMailInternalExternalJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    protected $recipients, $cc, $subject, $content, $attachedFiles, $fileAttendancePath, $fileParticipantsPath, $officeOrder;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($recipients, $cc, $subject, $content, $attachedFiles, $fileAttendancePath, $fileParticipantsPath, $officeOrder)
    {
        $this->recipients = $recipients;
        $this->cc = $cc;
        $this->subject = $subject;
        $this->content = $content;
        $this->attachedFiles = $attachedFiles;
        $this->fileAttendancePath = $fileAttendancePath;
        $this->fileParticipantsPath = $fileParticipantsPath;
        $this->officeOrder = $officeOrder;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            // Send the email
            Mail::to($this->recipients)
                ->cc($this->cc)
                ->send(new MultipleAttachedEmail($this->subject, $this->content, $this->attachedFiles));

            // After successful mail sending, delete the files
            // if (file_exists($this->fileAttendancePath)) {
            //     unlink($this->fileAttendancePath);
            // }
            // if (file_exists($this->fileParticipantsPath)) {
            //     unlink($this->fileParticipantsPath);
            // }

            // Update office order mail status
            // OfficeOrder::where('id', $this->officeOrderId)->update(['internal_external_mail_status' => 1]);
            $this->officeOrder->update(['coordinator_mail_status' => 1]);

            Log::info('Email sent and files deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error in SendMailAndDeleteFiles job: ' . $e->getMessage());
            throw $e; // Ensures the job is retried if it fails
        }
    }
}
