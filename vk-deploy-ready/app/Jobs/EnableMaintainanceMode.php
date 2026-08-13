<?php

namespace App\Jobs;

use Artisan;
use Cache;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Storage;

class EnableMaintainanceMode implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = collect($data);
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {

        Artisan::call('down');

        $maintainance_mode = Storage::disk('framework')->exists('/down');

        Cache::forever('maintainance_mode',$maintainance_mode);
        
        if( isset($this->data['marquee_message']) && !empty($this->data['marquee_message']) ) 
        {
            Cache::forever('marquee_message',$this->data['marquee_message']);
        }else {
            Cache::forget('marquee_message');
        }
    }
}
