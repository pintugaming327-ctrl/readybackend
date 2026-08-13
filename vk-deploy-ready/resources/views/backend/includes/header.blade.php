<style type="text/css">
	* {
  box-sizing: border-box;
}

/* Style the search field */
form.example input[type=text] {
  padding: 10px;
  border-radius:0 !important;
  float: left;
  width: 80%;
  background: #f1f1f1;
}

.dropdown-item.has-icon:hover,
.dropdown-item.has-icon:hover * {
  color: red !important;
}
/* Style the submit button */
form.example button {
  float: left;
  width: 15%;
  padding: 6px;
  background: #8ac24a;
  color: white;
  font-size: 14px;
  border: 1px solid grey;
  border-left: none; /* Prevent double borders */
  cursor: pointer;
}

form.example button:hover {
  background: #0b7dda;
}

/* Clear floats */
form.example::after {
  content: "";
  clear: both;
  display: table;
}
.marq-text {
    color: red !important;
    font-size: 20px;
    font-weight: 900;
    position: fixed;
    z-index: -1;
}
ul.navbar-nav.navbar-right {
    background: white;
    margin-right: -15px;
}
</style>
<header class="app-header navbar">
  
  <button class="navbar-toggler sidebar-toggler d-lg-none mr-auto" type="button" data-toggle="sidebar-show">
    <span class="navbar-toggler-icon"></span>
  </button>
  <button class="navbar-toggler sidebar-toggler d-md-down-none" type="button" data-toggle="sidebar-lg-show">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div style="display: none;" >
    {!! App\Helpers\General\HtmlHelper::createUserLogs(); !!}
  </div>
    <div style="display: none;" >
      {!! App\Helpers\General\HtmlHelper::set_session_log(); !!}
    </div>
    @php
    $marqueeText = DB::table('marquees')->where('status', 1)->where('showpage','!=', 0)->first('title');
  @endphp
     @if($marqueeText)
     <marquee class="marq-text"> {{$marqueeText ? $marqueeText->title : ''}}</marquee>
   @endif
   
    
    <?php //dd(microtime(true) -  LARAVEL_START); ?>
      <ul class="nav navbar-nav d-md-down-none">
        {{--@if(config('locale.status') && count(config('locale.languages')) > 1)--}}
            {{--<li class="nav-item px-3 dropdown">--}}
                {{--<a class="nav-link dropdown-toggle nav-link" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">--}}
                    {{--<span class="d-md-down-none">@lang('menus.language-picker.language') ({{ strtoupper(app()->getLocale()) }})</span>--}}
                {{--</a>--}}

                {{--@include('includes.partials.lang')--}}
            {{--</li>--}}
        {{--@endif--}}
        @if(config('locale.status') && count($locales) > 1)
        @endif
      </ul>
      <ul class="navbar-nav navbar-right">
        
        @php
          $route = "";
          if(isset(auth()->user()->id)){
           $route = route('admin.mycourse.index');
          } else {
            $route = url('/');
          }
        @endphp

        <li class="nav-item" style="margin-right: 10px;">
          <a href="{{$route}}" title="Home" style="color:#fff;background:#da2d29;padding:5px 10px;border-radius:4px;" title="Home"> Home</a>
        </li>
        @if ($logged_in_user->isAdmin())
        @else
        <li class="dropdown dropdown-list-toggle">
          <?php $attendencecount = App\Helpers\General\HtmlHelper::trainingnotification();  ?>
          @if($attendencecount>0)
             <a href="#" data-toggle="dropdown"
              class="nav-link nav-link-lg message-toggle" aria-expanded="true">
              <span class="badge headerBadge1" style="color:#fff;background-color:red;padding:9px;margin-right: 0px; font-size:12px;font-weight: 600;" title="New Notification"> Feedback ({{$attendencecount}}) 
                 </span> </a>
          @else
          @endif
          <div class="dropdown-menu dropdown-menu-right pullDown notificationdrop" x-placement="bottom-end" style="position: absolute; will-change: transform; top: 0px; left: 12px; transform: translate3d(-283px, 34px, 0px);">
            <?php $attendence = App\Helpers\General\HtmlHelper::trainingnotificationlist();  ?>
            @if ($logged_in_user->isAdmin() )
            @else
            @foreach($attendence as $feedback)
 @php
      $url= route('admin.trainings.create-training-feedback',['crt'=>$feedback->id]);                  
              @endphp
            <!--<a href="{{url('user/notificationFeedback/'.$feedback->id) }}" class="dropdown-item">-->
				<a href="{{$url}}" class="dropdown-item"
              <!-- Message Start -->
              <div class="media">
                <div class="media-body">
                  <h6 class="dropdown-item-title">
                    <b>
                      @if(strlen(strip_tags($feedback->title))>32){{substr(strip_tags(ucwords($feedback->title)), 0, 35)}}...@else{{strip_tags(ucwords($feedback->title))}}@endif 
                    </b>
                  </h6>
                  <p class="text-sm text-muted" style="margin-bottom: 0.5rem;">Training Completed On : <?php echo date("d-m-Y", strtotime($feedback->end_date)); ?></p>
                  <p class="text-sm" style="margin-bottom: 0.5rem;">Please submit your valuable feedback!!</p>
                </div>
              </div>
              <!-- Message End -->
            </a>
            @endforeach
            @endif
          </div>
        </li>
        @endif
        
        <li class="nav-item  d-md-down-none" style="margin-right: 10px;">
          <form method="get" action="../search" class="example">
            <input class="form-control" type="text" name="q" placeholder="Search for Courses..">
            <button type="submit"><i class="fa fa-search"></i></button>
          </form>
        </li>
       
 <?php 
        $id = Auth::user()->id;
        $admindata = DB::table('users')
                    ->join('user_tracks', 'user_tracks.user_id', '=', 'users.id')
                    ->where('users.id', $id)->select('user_tracks.track_id','user_tracks.state_id')->first(); 
        
        if($admindata!=""){
          $track_data = DB::table('tracks')->where('id',$admindata->track_id)->first();
          if($admindata->state_id==44){
            $track_name = "( HQ Admin )";
          }else{
            $track_name = "(State Admin )";
          }
        }else{
          $track_name = "";
        }

         $residential = DB::table('attendances_history')
        ->join('attendances', 'attendances_history.attendance_id', '=', 'attendances.id')
        ->where('attendances_history.user_id', $id)
        ->where('attendances_history.present', 1)
        ->distinct('attendances.training_id')
        ->count('attendances.training_id');

        $certificates = DB::table('certificates')->where('user_id', $id)->count();

        ?>
        <li class="dropdown">
          <a href="#" data-toggle="dropdown"
              class="nav-link nav-link-lg nav-link-user" style="cursor: default;"> <img src="{{ $logged_in_user->getPicture() }}" class="user-img-radious-style" alt="{{ $logged_in_user->email }}"> <span class="d-sm-none d-lg-inline-block"></span>
          </a>
          </li>
        <li class="dropdown">
          <a href="#" data-toggle="dropdown"
              class="nav-link dropdown-toggle nav-link-lg nav-link-user maywelcome" style="padding-left: 10px !important;"> <strong>Welcome</strong> {{ $logged_in_user->name }} @if(!auth()->user()->isAdmin()) {{$track_name}} @endif <span class="d-sm-none d-lg-inline-block"></span>
          </a>
          <div class="dropdown-menu dropdown-menu-right pullDown" style="width:23rem; position:absolute; transform:translate3d(-10px, 44px, 0px); top:0px; right:0px; will-change:transform; padding:0; border-radius:8px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.15); font-family:'Segoe UI', sans-serif;">
  
          <div class="dropdown-title" style="font-size:14px; background-color:#db2d2e; color:#fff !important; font-weight:bold; padding:10px 15px; margin:0;">Welcome {{ $logged_in_user->full_name }}</div>
            <a href="{{ route('admin.account') }}" class="dropdown-item has-icon" style="display:flex; align-items:center; padding:10px 15px; text-decoration:none; color:#333; border-bottom:1px solid #eee;">
            <i class="fa fa-user" style="margin-right:10px;"></i> @lang('navs.general.profile')
          </a>
                <a href="{{ route('admin.residential') }}" class="dropdown-item has-icon" style="display:flex; justify-content:space-between; align-items:center; padding:10px 15px; text-decoration:none; color:#333; border-bottom:1px solid #eee;">
            <span><i class="fa fa-home" style="margin-right:10px;"></i>Residential Programs</span>
            <span style="font-size:13px; color:#666;">Attended: ({{ $residential }})</span>
          </a>
          
          <a href="{{ route('admin.online') }}" class="dropdown-item has-icon" style="display:flex; justify-content:space-between; align-items:center; padding:10px 15px; text-decoration:none; color:#333; border-bottom:1px solid #eee;">
            <span><i class="fa fa-graduation-cap" style="margin-right:10px;"></i>Online Courses</span>
            <span style="font-size:13px; color:#666;">Completed: ({{ $certificates }})</span>
          </a>

          

                 <a href="{{ route('frontend.auth.logout') }}" class="dropdown-item has-icon text-danger" style="display:flex; align-items:center; padding:10px 15px; text-decoration:none; color:#db2d2e; font-weight:bold;">
            <i class="fas fa-sign-out-alt" style="margin-right:10px;"></i> @lang('navs.general.logout')
          </a>
            </div>
          <!-- <div class="dropdown-menu dropdown-menu-right pullDown" style="width:unset;position: absolute;min-width: 12rem; transform: translate3d(-15px, 44px, 0px); top: 0px; right: 0px; will-change: transform;" x-placement="bottom-end">
              <div class="dropdown-title">Welcome {{ $logged_in_user->full_name }}</div>
                <a href="{{ route('admin.account') }}" class="dropdown-item has-icon"> <i class="fa fa-user"></i>
                  @lang('navs.general.profile')
                </a>
                <a href="{{ route('frontend.auth.logout') }}" class="dropdown-item has-icon text-danger"> <i class="fas fa-sign-out-alt"></i>
                  @lang('navs.general.logout')
                </a>
            </div> -->
          </li>
        <!--message code comment-->
       
        <li class="nav-item" style="margin-right: 10px;">
          <a href="{{ route('training-calendar') }}" title="Home" style="color:#fff;background:#da2d29;padding:5px 10px;border-radius:4px;" title="Training Calendar"> Training Calendar</a>
        </li>
        </ul>
</header>

<?php

  //echo "browserId".session()->get('browserId');
  //echo "sessionId".session()->get('sessionId');
  if(Session::has('sessionId'))
  {
    $sessionId = session()->get('sessionId');
  }
  if(isset($_REQUEST["string"]))
  {
      $string_param = trim($_REQUEST["string"]);
  }
  
  if(Session::has('sessionId'))
  {
  
  #echo "1. Parichay Post Authentication Handshaking Successfull, Decrypting String and Starting Client Service Session Variables"."</br>";
  #echo "2. All Client service Session Variable Set"."</br>";
  $tokenId = session()->get('tokenId');
  $browserId = session()->get('browserId');//trim($_SESSION["browserId"]);
  $user_name = session()->get('userName');//trim($_SESSION["user_name"]);
  $P_sessionId = session()->get('sessionId');
  #echo "UserName: ".$user_name."</br>";
  #echo '<pre>';print_r($_SESSION['parameters']);
  //$token_validation_url = "http://10.122.34.117:8081/Accounts/openam/login/isTokenValid?localTokenId=".$tokenId."&userName=".$user_name."&service=vidyakosh&browserId=".$browserId."&sessionId=".$P_sessionId;
  $token_validation_url = "https://parichay.nic.in:8081/Accounts/openam/login/isTokenValid?localTokenId=".$tokenId."&userName=".$user_name."&service=vidyakosh&browserId=".$browserId."&sessionId=".$P_sessionId;
  
  $ch = curl_init();
  curl_setopt($ch, CURLOPT_URL, $token_validation_url);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $validate_response = curl_exec ($ch); // Send the request & save response to $server_output
  curl_close ($ch); // close cURL resource, and free up system resources
  // "handshaking response: ".$validate_response."\n";

  $response = array(json_decode($validate_response));
  
  if(strcmp($response[0]->status,"success")==0)
  {
      //$logger = $env; 
    
      //syslog(LOG_INFO, $logger."IsToken Validation Called from HEADER PAGE");
    
  }
  elseif(strcmp($response[0]->status,"failure")==0)
  {
    //echo $logger = $env."Token Validation Failed, Redirecting Back to Parichay for Authentication from HEADER";
    //syslog(LOG_INFO, $logger);

      /*unset($_COOKIE['sessionId']);
        setcookie("sessionId", "",time()-3600, '/', false);
        if(isset($_SESSION['user_name'])) {
            unset($_SESSION['user_name']);
        }
        if(isset($_SESSION['tokenId'])) {
            unset($_SESSION['tokenId']);
        }
        if(isset($_SESSION['browserId'])) {
            unset($_SESSION['browserId']);
        }
        if(isset($_SESSION['P_sessionId'])) {
            unset($_SESSION['P_sessionId']);
        }
        if(isset($_SESSION['sessionId'])) {
            unset($_SESSION['sessionId']);
        }
       if(isset($_SESSION['last_action'])) {
            unset($_SESSION['last_action']);
        }

          session_destroy();*/
        Session::flush();
        return redirect('https://vidyakosh.nic.in/public/logout');
          
    #header('Location: '.$logout);die;
  }
  else
  {
    Session::flush();
    return redirect('https://vidyakosh.nic.in/public/logout');
    /*echo $logger = $env."Token Validation Failed with Invalid Response. Response: ".$validate_response."\n";
    syslog(LOG_INFO, $logger);*/
        //header('Location: https://vidyakoshtest.nic.in/public/logout');
  
  }
}
  //echo "session".$_SESSION["tokenId"];
  
?>
