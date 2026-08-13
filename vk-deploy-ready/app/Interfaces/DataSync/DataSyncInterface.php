<?php

namespace App\Interfaces\DataSync;

interface DataSyncInterface
{
    public function fetchData();

    public function setBroadcastEvents(array $events);

}