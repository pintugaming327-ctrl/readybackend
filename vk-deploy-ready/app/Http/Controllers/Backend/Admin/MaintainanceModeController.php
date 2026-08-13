<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Events\SendMaintainanceNotification;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ToggleMaintainanceModeRequest;
use App\Jobs\DisableMaintainanceMode;
use App\Jobs\EnableMaintainanceMode;
use Artisan;
use Cache;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Storage;

class MaintainanceModeController extends Controller
{
    public function index()
    {           
        $maintainance_mode = Storage::disk('framework')->exists('/down');
        Cache::forever('maintainance_mode',$maintainance_mode);
        return view('backend.maintainance_mode.index');
    }

    public function toggleMaintainance(ToggleMaintainanceModeRequest $request)
    {   
        // clear existing maintainance calls from the queue
        Artisan::call('horizon:clear',['--queue' => 'maintainance','--force' => true]);

        if($request->has('delay') && $request->delay == 0)
        {
            EnableMaintainanceMode::dispatchSync($request->all());

        } elseif ($request->has('delay')){

            $message = "Vidyakosh will enter maintainance mode at ".Carbon::now()->addMinutes($request->delay)->format('g:i A');

            EnableMaintainanceMode::dispatch($request->all())->delay(now()->addMinutes($request->delay))->onQueue('maintainance');

            session()->flash('message',$message);
            SendMaintainanceNotification::dispatch($message);

        } else{
            DisableMaintainanceMode::dispatchSync($request->all());
        }

        return redirect()->back();    
    }
}
