<?php

namespace App\Providers;

use App\Interfaces\DataSync\DataSyncInterface;
use App\Jobs\DataSync\SyncApiDataWithDigitalUserData;
use App\Jobs\DataSync\SyncApiDataWithEmpUserFunction;
use App\Models\Config;
use App\Services\DataSync\BharatApiDataSyncService;
use App\Services\DataSync\NapixDataSyncService;
use Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class DataSyncServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {

    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        
        $provider = config('datasync.provider');

        if(app()->runningInConsole()){
            $provider = Cache::get('configs.datasync.provider') ?? config('datasync.provider');
        }

        switch ($provider) {
            case 'bharatapi':
                $this->app->bind(DataSyncInterface::class,BharatApiDataSyncService::class);
                break;
            default:
                $this->app->bind(DataSyncInterface::class,NapixDataSyncService::class);
                break;
        }

        $this->app->bindMethod([SyncApiDataWithEmpUserFunction::class,'handle'],function($job,$app){
            return $job->handle($app->make(DataSyncInterface::class));
        });
        $this->app->bindMethod([SyncApiDataWithDigitalUserData::class,'handle'],function($job,$app){
            return $job->handle($app->make(DataSyncInterface::class));
        });
    }
}
