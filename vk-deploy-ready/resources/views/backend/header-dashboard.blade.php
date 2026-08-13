@inject('request', 'Illuminate\Http\Request')
<!DOCTYPE>
@if(config('app.display_type') == 'rtl' || (session()->has('display_type') && session('display_type') == 'rtl'))
  <html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
  @else
  <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
@endif
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', app_name()) | Dashboard</title>
<meta name="description" content="@yield('meta_description', 'NIC LMS')">
<meta name="author" content="@yield('meta_author', 'Adg Online Solution')">
@if(config('favicon_image') != "")
  <link rel="shortcut icon" type="image/x-icon" href="{{asset('storage/logos/'.config('favicon_image'))}}"/>
@endif
<!---->
<link rel="stylesheet" href="{{asset('newdashboard/css/bootstrap.min.css')}}">
<link rel="stylesheet" href="{{asset('newdashboard/css/font-awesome.min.css')}}">
<link rel="stylesheet" type="text/css" href="{{asset('newdashboard/css/daterangepicker.css')}}" />
<link href="{{asset('newdashboard/css/datepicker.css')}}" rel="stylesheet" type="text/css" />
<link href="{{asset('newdashboard/carousel/owl.carousel.css')}}" rel="stylesheet">
<link href="{{asset('newdashboard/carousel/owl.theme.css')}}" rel="stylesheet">
<link rel="stylesheet" href="{{asset('assets/dashboard/js/datatable/dataTables.bootstrap4.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/dashboard/js/datatable/buttons.bootstrap4.min.css')}}">
<link rel="stylesheet" href="{{asset('newdashboard/css/style.css')}}">
<link rel="stylesheet" href="{{asset('newdashboard/css/responsive.css')}}">
<style>
td.details-control {
    background: url('{{asset('img/details_open.png')}}') no-repeat center center;
    cursor: pointer;
}
tr.shown td.details-control {
    background: url('{{asset('img/details_close.png')}}') no-repeat center center;
}	
</style>
</head>
	<?php
    $id = Auth::user()->id;

     $department_id = 0;
     $department = array();
     $logo = '';
	 if($id==1){
	 $logo = "nic1.png";
	 }
    $studentdetail = DB::table('user_details')->where('user_id', $id)->first();
    if (!empty($studentdetail)) {
        $department_id = $studentdetail->department_id;
           $department = DB::table('departments')->where('id', $department_id)->first();

        $logo = $department->logo;
        $userDeptRole = $studentdetail->organisationaldept_role;
        $deptRole = DB::table('department_role')->where('id', $userDeptRole)->first();
        $departmentRole = $deptRole->parent_id;
		
		
        ?>
       
<?php } else { ?>
<?php } ?>
<body class="introBg">
<div style="display: none;" >{!! App\Helpers\General\HtmlHelper::createUserLogs(); !!}</div>
	<div style="display: none;" >{!! App\Helpers\General\HtmlHelper::set_session_log(); !!}</div>
<!--header Section-->
<div class="headerFixed">
  <div class="headerBars"> 
    <!--<img src="images/loginHeader.jpg">-->
    <div class="headercontent">
     <?php 
    $id = Auth::user()->id;
          $dgcount = DB::table('user_details')->join('designations', 'designations.id', '=', 'user_details.designation_id')->where('user_details.user_id', $id)->where('designations.parent_designation_id', '0')->count(); ?>
          
    @if($dgcount>0)
    <a href="{{ url('user/dashboard') }}">
      <img src="{{asset('newdashboard/images/logo.png')}}" class="Dashlogo">
    </a>
    @else      
    @if ($logged_in_user->is_admin == 1)
    <a href="{{ url('user/admin-dashboard') }}">
      <img src="{{asset('newdashboard/images/logo.png')}}" class="Dashlogo">
		</a>
    @else
    <a href="{{ url('user/user-dashboard') }}">
      <img src="{{asset('newdashboard/images/logo.png')}}" class="Dashlogo">
    </a>
    @endif
    @endif
		
		@if ($logged_in_user->isAdmin() || ($logged_in_user->is_admin == 1))
		<?php $attendencecount="0"; ?>
    	@else
		<?php $attendencecount = App\Helpers\General\HtmlHelper::trainingnotification();  ?>
		<?php $attendance = App\Helpers\General\HtmlHelper::trainingnotificationlist();  ?>
		@endif
		
      <ul class="navbar-nav navbar-right">
		   <li class="dropdown BckDashboard" style="margin-right:15px;">
       <a href="{{url('/')}}" title="Home" style="color:#fff;background:#60686f;display: inline-block;padding:9px 10px;border-radius:4px;"> <i class="fa fa-home"></i></a>  
      </li>
		<li class="dropdown BckDashboard" style="margin-right:15px;">
			@if ($logged_in_user->isAdmin() ) 
			
             @else
			 <a href="{{ url('user/mycourse') }}" class="nav-link" style="color:#fff;background:#60686f;padding:5px 10px;border-radius:4px;">
				  <i class="fa fa-tachometer"></i>
              <span>
                Vidyakosh </span> </a>

			 @endif
          </li>
		<li class="dropdown BckDashboard d-md-down-none" style="margin-right:25px;">
			<a class="nav-link" style="background-color: #da2d29;padding: 5px 10px;border-radius: 4px;color: #fff;">
                <strong>Welcome</strong> {{ $logged_in_user->name }} @if(!auth()->user()->isAdmin())  @endif
            </a>
        </li>   
        <li class="dropdown dropdown-list-toggle">
		@if($attendencecount>0)
		<a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle" aria-expanded="false"><i data-feather="mail"></i> <span class="badge headerBadge1" style="color:#fff;background-color:#da2d29;margin-right: 25px;"> {{$attendencecount}} </span> </a>
		@else
		@endif
		<div class="dropdown-menu dropdown-menu-right pullDown notificationdrop">
              @if ($logged_in_user->isAdmin() || ($logged_in_user->is_admin == 1 ))
			  @else
				  @if($attendencecount=="0")
				  <p style="padding-left: 20px;">  0 Notification </p> 
				  @else
					  @foreach($attendance as $feedback)
            <a href="{{url('user/notificationFeedback/'.$feedback->id) }}" class="dropdown-item">
            <!-- Message Start -->
            <div class="media">
              <div class="media-body">
                <h6 class="dropdown-item-title" style="font-weight: 350;">
                  <b>
                    @if(strlen(strip_tags($feedback->title))>26){{substr(strip_tags(ucwords($feedback->title)), 0, 29)}}...@else{{strip_tags(ucwords($feedback->title))}}@endif 
                  </b>
                </h6>
                <p class="text-sm text-muted" style="margin-bottom: 0.5rem;">Training Completed On : <?php echo date("d-m-Y", strtotime($feedback->end_date)); ?></p>
                <p class="text-sm" style="margin-bottom: 0.5rem;color: green;">Please submit your valuable feedback!!</p>
                
              </div>
            </div>
            <!-- Message End -->
          </a>
					  @endforeach
				  @endif
			  @endif
			</div>
        </li> 
        <li class="dropdown"><a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user" aria-expanded="false"> <img src="{{ $logged_in_user->getPicture() }}" class="user-img-radious-style" alt="{{ $logged_in_user->email }}"> <span class="d-sm-none d-lg-inline-block"></span></a>
          <div class="dropdown-menu dropdown-menu-right pullDown">
            <div class="dropdown-title">Welcome {{ $logged_in_user->full_name }}</div>          
            <a href="{{route('admin.messages')}}" class="dropdown-item has-icon"> <i class="fa fa-envelope"></i> @lang('navs.general.messages') <span class="badge unreadMessageCounter d-none badge-success">5</span> </a> 
			  <a href="{{ route('admin.account') }}" class="dropdown-item has-icon"> <i class="fa fa-user"></i> @lang('navs.general.profile') </a>
        <!--     <div class="dropdown-divider"></div> -->
            <a href="{{ route('frontend.auth.logout') }}" class="dropdown-item has-icon text-danger"> <i class="fa fa-sign-out"></i> @lang('navs.general.logout') </a> </div>
        </li>
      </ul>
    </div>
  </div>
  <a class="headerToggle" title="Menu" href="javascript:void(0)"><i class="fa fa-bars"></i></a> </div>
<!--./header Section-->