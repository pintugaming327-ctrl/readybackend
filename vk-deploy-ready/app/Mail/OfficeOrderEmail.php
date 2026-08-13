<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Storage;

class OfficeOrderEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $subject;
    protected $content;
    protected $attachedFile;
    protected $attachmentName;
    protected $filePath;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($subject, $content,$attachedFile,$attachedFileName,$filePath)
    {
        $this->subject = $subject;
        $this->content = $content;
        $this->attachedFile=$attachedFile;
        $this->attachmentName=$attachedFileName;
        $this->filePath=$filePath;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: $this->subject,
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        return new Content(
             view: 'backend.officeorder.email.blank',
             with:[
                'content'=>$this->content
             ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    // public function attachments()
    // {
        
    //     // $filePath = storage_path("office_order_file/" .$this->attachedFile);
       
    //     $filePath =Storage::disk('custom_storage')->path('office_order_file/' .$this->attachedFile);
    //     //dd($path,$filePath);
    //     return [
    //         Attachment::fromStorage($filePath)
    //          //Attachment::fromPath($filePath.$this->attachedFile)
    //         ->as('name.pdf')
    //         ->withMime('application/pdf'),
    //     ];
    // }


    public function build()
    {
        
        return $this->subject($this->subject)
                 ->view('backend.officeorder.email.blank')
                    ->with(['content' => $this->content])
                    ->attach($this->filePath.$this->attachedFile,['as' => $this->attachmentName]);
                    
                    
    }
}
