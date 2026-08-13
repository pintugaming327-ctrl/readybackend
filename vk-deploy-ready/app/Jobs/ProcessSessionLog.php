<?php

namespace App\Jobs;

use App\Models\SessionLog;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessSessionLog implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    protected $data;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $data)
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

        $this->data['location'] = \Location::get($this->data['ip']);

        SessionLog::updateOrCreate(
            ['session_logs_type' =>  $this->data['session_logs_type'] , 'session_id' =>  $this->data['session_id'], 'session_logs_key' => $this->data['session_logs_key'] ],
            [
                'city' =>  $this->data['location'] ? $this->data['location']->cityName : '', 
                'country' => $this->data['location'] ? $this->data['location']->countryName : '',
                'user_agent' => $this->data['user_agent'],
                'updated_at' => $this->data['updated_at'],
            ]);
    }
}
