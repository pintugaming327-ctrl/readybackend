<?php

namespace App\Jobs;

use App\Models\UserLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessUserLog implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * 
     * 
     * 
     */

    protected $data;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        /**
         * 
         * 1. Update last user log if the user simply refreshes otherwise create a new entry
         * 2. The Identifying column can be User Id if authenticated otherwise IP
         *  
        */ 
        $lastUserLog = UserLog::where($this->data['Identifier'],$this->data[ $this->data['Identifier'] ])->where('session_logs_key',$this->data['session_logs_key'])->latest()->first();

        if (isset($lastUserLog) && $this->data['pageurl'] == $lastUserLog->pageurl) {

            $lastUserLog->update(['updated_at' => $this->data['updated_at']]);

        } else {
            UserLog::create([
                'user_id' => $this->data['user_id'],
                'pageurl' => $this->data['pageurl'],
                'session_logs_key' => $this->data['session_logs_key'],
                'ip' => $this->data['ip'],
                'created_at' => $this->data['created_at'],
                'updated_at' => $this->data['updated_at']
            ]);

        }
    }
}
