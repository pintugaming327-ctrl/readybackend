<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class MultipleAttachedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $subject;
    public $content;
    public $attachments;


    protected $attachedFile;
    protected $attachmentName;
    protected $filePath;

    /**
     * Create a new message instance.
     *
     * @param string $subject
     * @param string $content
     * @param array $attachments
     */
    public function __construct($subject, $content, $attachments)
    {
        $this->subject = $subject;
        $this->content = $content;
        $this->attachments = $attachments;
    }


    //  for multiple mail

    public function build()
    {
        $email = $this->subject($this->subject)
            ->view('backend.officeorder.email.blank')
            ->with(['content' => $this->content]);

        // Attach files correctly
        if (!empty($this->attachments) && is_array($this->attachments)) {
            foreach ($this->attachments as $file) {
                if (isset($file['file']) && file_exists($file['file'])) {
                    $email->attach($file['file'], $file['options']);
                } else {
                    \Log::error('Attachment file missing: ' . ($file['file'] ?? 'Unknown path'));
                }
            }
        } else {
            \Log::error('No valid attachments found.');
        }

        return $email;
    }
}
