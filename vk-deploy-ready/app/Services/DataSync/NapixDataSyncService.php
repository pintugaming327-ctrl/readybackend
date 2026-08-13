<?php

namespace App\Services\DataSync;

use App\Events\DigitalUserDataSyncStatus;
use App\Interfaces\DataSync\DataSyncInterface;
use Illuminate\Support\Facades\Http;
use SimpleXMLElement;

class NapixDataSyncService implements DataSyncInterface

{
    private $eventsArray = [];

    public function fetchData(): SimpleXMLElement|false
{
    
    $this->broadcastStatus('fetching OAD data via Napix');

    $digitalDataResponse = Http::asForm()->timeout(200)->accept('application/xml')->withHeaders([
        'client_id' => config('datasync.napix_client_id'),
        'client_secret' => config('datasync.napix_client_secret'),
    ])->get("https://bigateway.napix.gov.in:443/nic/digitalnic/emd?processid=FunctionalPost&var=ALL");

    // Log the raw response body for debugging
    $responseBody = $digitalDataResponse->body();

    \Log::info($responseBody); // Log the response for debugging

    // Sanitize the XML response to prevent invalid character issues
    $sanitizedResponse = preg_replace('/&(?!(?:[a-zA-Z0-9]+;|#\d+;|#x[0-9A-Fa-f]+;))/', '&amp;', $responseBody);

    // Suppress XML parsing errors
    libxml_use_internal_errors(true);
    $digitalData = simplexml_load_string($sanitizedResponse);

    // Check for errors during XML parsing
    if ($digitalData === false) {
        foreach (libxml_get_errors() as $error) {
            \Log::error("XML Error: {$error->message}");
        }
        return false; // or handle the error as needed
    }
       
    return $digitalData;
}

    // public function fetchData(): SimpleXMLElement|false
    // {
    //     $this->broadcastStatus('fetching OAD data via Napix');

    //     $digitalDataResponse = Http::asForm()->timeout(200)->accept('application/xml')->withHeaders([
    //         'client_id' => config('datasync.napix_client_id'),
    //         'client_secret' => config('datasync.napix_client_secret')
    //         ])
    //     ->get("https://bigateway.napix.gov.in:443/nic/digitalnic/emd?processid=FunctionalPost&var=ALL"); 
   
    //     $digitalData = simplexml_load_string( $digitalDataResponse->body() );
        
    //     return $digitalData;

    // }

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