<?php

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

// Broadcast::channel('App.User.{id}', function ($user, $id) {
//     return (int) $user->id === (int) $id;
// });

use App\Models\Auth\User;

Broadcast::channel('presence',function(){
    return auth()->check();
});

Broadcast::channel('admin',function(){
    return auth()->user()->isAdmin();
});


Broadcast::channel('test',function(User $user){
    // if(auth()->check() && $user->isAdmin()){
    //     return ['id' => $user->id, 'name' => $user->last_name];
    // }elseif (auth()->check()){
    //     return true;
    // }else{
    //     return false;
    // }
    if(auth()->check())
    {
        // $online_users = Cache::pull('online_users');
        // isset($online_users) ? $online_users = $online_users : $online_users = array();

        // $online_users[$user->id] = $user->last_name;

        // Cache::put('online_users',$online_users);

        // return true;
        return ['id' => $user->id, 'name' => $user->last_name];
    }
});
