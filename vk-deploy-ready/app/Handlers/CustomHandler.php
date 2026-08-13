<?php

namespace App\Handlers;

use BeyondCode\LaravelWebSockets\QueryParameters;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Ratchet\ConnectionInterface;
use Ratchet\RFC6455\Messaging\MessageInterface;
use Ratchet\WebSocket\MessageComponentInterface;

class CustomHandler implements MessageComponentInterface
{

    public function onOpen(ConnectionInterface $connection)
    {
       

        $this->generateSocketId($connection);
        if ($this->verifyToken($connection)) {
            $this->establishConnection($connection);
        } else {
            $connection->close();
        }
    }

    public function onClose(ConnectionInterface $connection)
    {
        $users = Redis::hgetall('live-users');
        if (!empty($users) && isset($users["$connection->socketId"])) {
            Redis::hdel('live-users',"$connection->socketId");
        }

        // TODO: Implement onClose() method.
    }

    public function onError(ConnectionInterface $connection, \Exception $e)
    {
        // TODO: Implement onError() method.
        Log::info($e->getMessage());
        $connection->close();
    }

    public function onMessage(ConnectionInterface $connection, MessageInterface $msg)
    {
        // TODO: Implement onMessage() method.
    }

    protected function verifyToken(ConnectionInterface $connection)
    {
        $token = QueryParameters::create($connection->httpRequest)->get('token');

        $allTokens = Redis::hgetall('tokens') ?? [];
        if (isset($allTokens["$token"])) {
            $connection->user = $allTokens["$token"];
            Redis::hdel('tokens',"$token");
            return true;
        }
        return false;
    }

    protected function generateSocketId(ConnectionInterface $connection)
    {
        $socketId = sprintf("%d.%d", random_int(1, 1000000), random_int(1, 1000000000));

        $connection->socketId = $socketId;

        return $this;
    }

    protected function establishConnection(ConnectionInterface $connection)
    {
        
        Redis::hmset('live-users',"$connection->socketId",$connection->user);

        $connection->send(json_encode([
            'event' => 'connection_succesful',
            'data' => json_encode([
                'socket_id' => $connection->socketId,
            ])
        ]));

        return $this;
    }
}