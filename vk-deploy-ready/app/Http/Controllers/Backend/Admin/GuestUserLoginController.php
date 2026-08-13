<?php
namespace App\Http\Controllers\Backend\Admin;
use App\Http\Controllers\Controller;
use App\Models\GuestUserLogin;
class GuestUserLoginController extends Controller
{

//    Get Guest User Login IP Adrress
   function gestUserIPaddress(){
      return GuestUserLogin::where('status',1)->pluck('ip_address')->toArray();
   }

}
