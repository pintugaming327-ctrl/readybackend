<?php

namespace App\Services\DataSync;

use App\Events\DigitalUserDataSyncStatus;
use App\Interfaces\DataSync\DataSyncInterface;
use Illuminate\Support\Facades\Http;
use SimpleXMLElement;

class BharatApiDataSyncService implements DataSyncInterface

{
    private $eventsArray = [];

    public function fetchData(): SimpleXMLElement|false
    {
        $this->broadcastStatus('fetching BharatAPI authentication token');

        $accessToken = Http::asForm()->withHeaders(['Authorization' => "Basic ".config('datasync.bharat_api_token')])
                        ->post("https://igw.bharatapi.gov.in/token",['grant_type'=>'client_credentials'])->json();

        $this->broadcastStatus('fetching OAD data via BharatAPI');

        $digitalDataResponse = Http::asForm()->timeout(200)->accept('application/xml')->withHeaders(['Authorization' => $accessToken['token_type']." ".$accessToken['access_token']])
                        ->get("https://igw.bharatapi.gov.in/t/digitalapi.nic.in/emd/v1/emdmaster.php?processid=FunctionalPost&var=ALL"); 
    
        $digitalData = simplexml_load_string( $digitalDataResponse->body() );
        
        return $digitalData;
    }

    public function setBroadcastEvents(array $events)
    {
        $this->eventsArray = $events;
    }

    private function broadcastStatus(string $message)
    {
        foreach($this->eventsArray as $event)
        {
            event(new $event($message));
        }
    }
}