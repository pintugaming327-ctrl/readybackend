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
<link rel="stylesheet" href="{{asset('newdashboard/css/style2.css')}}">
<link rel="stylesheet" href="{{asset('newdashboard/css/responsive.css')}}">
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body class="introBg">
  <?php //dd($logged_in_user); ?>
<div style="display: none;" >{!! App\Helpers\General\HtmlHelper::createUserLogs(); !!}</div>
	<div style="display: none;" >{!! App\Helpers\General\HtmlHelper::set_session_log(); !!}</div>
<!--header Section-->
<div class="headerFixed">
  <div class="headerBars"> 
    <!-- <img src="images/loginHeader.jpg"> -->
    <div class="headercontent">
     <?php 
    $id = Auth::user()->id;
          $dgcount = DB::table('user_details')->join('designations', 'designations.id', '=', 'user_details.designation_id')->where('user_details.user_id', $id)->where('designations.parent_designation_id', '0')->count(); ?>
          
    @if($dgcount>0)
    
      <img src="{{asset('newdashboard/images/logo.png')}}" class="Dashlogo">
    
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
		
	
      <ul class="navbar-nav navbar-right">
		   <li class="dropdown BckDashboard" style="margin-right:15px;">
       <a href="{{url('user/mycourse')}}" title="Home" style="color:#fff;background:#60686f;display: inline-block;padding:9px 10px;border-radius:4px;"> <i class="fa fa-home"></i></a>  
      </li>
	  <!--<li class="dropdown BckDashboard" style="margin-right:15px;">
		
 
			 <a href="{{ url('user/dgdashboard') }}" class="nav-link btn graph_static" style="color:#fff;background:#60686f;padding:5px 10px;border-radius:4px;">
				  <i class='bx bxs-pie-chart-alt-2'></i>
              <span>Graphical View</span> </a>

   </li>-->

  <!--   <li class="dropdown BckDashboard" style="margin-right:15px;">
      <a href="{{ url('user/dashboard') }}" class="nav-link btn graph_static" style="color:#fff;background:#60686f;padding:5px 10px;border-radius:4px;">
          <i class="fa fa-tachometer"></i>
              <span>Tabular View</span> </a>
	
          </li>  -->
		<li class="dropdown BckDashboard d-md-down-none" style="margin-right:25px;">
			<a class="nav-link" style="background-color: #da2d29;padding: 5px 10px;border-radius: 4px;color: #fff;">
                <strong>Welcome</strong> {{ $logged_in_user->name }} @if(!auth()->user()->isAdmin())  @endif
            </a>
        </li>   
       
		  <?php 
			/*if($logged_in_user->avatar_type=="gravatar"){
               $imgpath = asset('default_user_profile/c2c2013d7281a632a75ad15b4cfd5e4b.png'); 
            }else{
                $profile=$logged_in_user->picture; 
                $path2=str_replace("public/","",$profile);
                $imgpath = str_replace("storage","storage/app/public",$path2);
            }*/
            $profile=$logged_in_user->picture; 
            $path2=str_replace("https://vidyakosh.nic.in/public/storage/","",$profile);
			?>
        <li class="dropdown"><a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user" aria-expanded="false"> <img src="{{ $path2 }}" class="user-img-radious-style" alt="{{ $logged_in_user->email }}"> <span class="d-sm-none d-lg-inline-block"></span></a>
          <div class="dropdown-menu dropdown-menu-right pullDown">
            <div class="dropdown-title">Welcome {{ $logged_in_user->full_name }}</div>          
			  <a href="{{ route('admin.account') }}" class="dropdown-item has-icon"> <i class="fa fa-user"></i> @lang('navs.general.profile') </a>
        <!--     <div class="dropdown-divider"></div> -->
            <a href="{{ route('frontend.auth.logout') }}" class="dropdown-item has-icon text-danger"> <i class="fa fa-sign-out"></i> @lang('navs.general.logout') </a> </div>
        </li>
      </ul>
    </div>
  </div>
  <!-- <a class="headerToggle" title="Menu" href="javascript:void(0)"><i class="fa fa-bars"></i></a> -->
   </div>
<!--./header Section-->