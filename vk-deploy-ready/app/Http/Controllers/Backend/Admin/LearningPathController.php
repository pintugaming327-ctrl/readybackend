<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\User;
use DB;
use Cache;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;

class LearningPathController extends Controller
{
	public function index()
    {
    	return view('backend.learning_path.index');
    }

    public function maintenance()
    {
        return view('backend.maintenance.index');
    }

    public function online()
    {
 
      //$onlineUserArr = array_merge(Redis::hgetall('live-users') ?? [],[auth()->user()->id]);

	  $mydatetime = date('Y-m-d H:i');;
	$onlineUserArr = DB::table('user_logs')->where('user_id','!=','')->where('updated_at','>=',$mydatetime)->groupBy('user_id')->pluck('user_id');
	
	  $users = DB::table('users')
      ->join('user_details','users.id','user_details.user_id')
      ->join('designations','designations.id','user_details.designation_id')
      ->select('first_name', 'last_name', 'email', 'city','designation')->whereIn('users.id',$onlineUserArr)->orderBy('users.city', 'ASC')->get();

      return view('backend.live-user', compact('users'));
    }


	public function onlineAjax()
	{
    //$onlineUserArr = array_merge(Redis::hgetall('live-users') ?? [],[auth()->user()->id]);

	$mydatetime = date('Y-m-d H:i');;
	$onlineUserArr = DB::table('user_logs')->where('user_id','!=','')->where('updated_at','>=',$mydatetime)->groupBy('user_id')->pluck('user_id');

		$users = DB::table('users')
		->join('user_details','users.id','user_details.user_id')
		->join('designations','designations.id','user_details.designation_id')
		->select('first_name', 'last_name', 'email', 'city','designation')->whereIn('users.id',$onlineUserArr)->orderBy('users.city', 'ASC')->get();

		$i="1";
		$datas = array();
		$totalData = count($users);
        $totalFiltered = $totalData; 

		foreach ($users as $val)
		{   
			$nestedDatas['sno'] = $i;
			$nestedDatas['full_name'] = $val->first_name." ".$val->last_name;
			$nestedDatas['email'] = $val->email;
			$nestedDatas['state'] = $val->city;
      $nestedDatas['designation'] = $val->designation;
			$nestedDatas['status'] = 'Online';
		
			$datas[] = $nestedDatas;
			$i++;

		}
		$json_data = array(
			"recordsTotal"    => intval($totalData),  
			"recordsFiltered" => intval($totalFiltered), 
			"data"            => $datas   
			);
	
		return json_encode($json_data);
	}

  public function generateWebsocketToken()
  {
    $token = Str::uuid();
    Redis::hmset('tokens',"$token",auth()->user()->id);
    return response()->json(['token' => $token]);
  }

}