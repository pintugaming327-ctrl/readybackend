@inject('request', 'Illuminate\Http\Request')
<div class="sidebar">
    <?php
        $id = Auth::user()->id;
        $empcode = Auth::user()->emp_code;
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
            //$deptRole = DB::table('department_role')->where('id', $userDeptRole)->first();
            //$departmentRole = $deptRole->parent_id;
    	} else {  } 
    ?>
    <div class="sidebar-brand">
		      <?php 
          $dgcount = DB::table('user_details')
						->join('designations', 'designations.id', '=', 'user_details.designation_id')
						->where('user_details.user_id', $id)->where('designations.parent_designation_id', '0')
						->count(); 

          $hogcount = DB::table('user_details')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->where('user_details.user_id', $id)
                    ->where('user_details.hog_id', $id)
                    ->where('user_details.hod_id', $id)
                    ->where('locations.parent_office_id', '0')
                    ->orderBy('user_details.id','desc')
                    ->count();

          $siocount = DB::table('user_details')
                    ->join('locations', 'locations.id', '=', 'user_details.office_id')
                    ->where('user_details.user_id', $id)
                    ->where('user_details.hog_id', $id)
                    ->where('user_details.hod_id', $id)
                    ->where('locations.parent_office_id', '!=','0')
                    ->orderBy('user_details.id','desc')
                    ->count();  

        //   $certificate_count = DB::table('felicitation_certificate')
        //             ->where('felicitation_certificate.empcode', $empcode)
        //             ->where('felicitation_certificate.fetch_status', 1)
        //             ->count();

        //    $tech_quiz_participant_count = DB::table('felicitation_certificate')
        //             ->where('felicitation_certificate.empcode', $empcode)
        //             ->where('felicitation_certificate.fetch_status', 2)
        //             ->count();  

        //        $tech_quiz_winner_count = DB::table('felicitation_certificate')
        //             ->where('felicitation_certificate.empcode', $empcode)
        //             ->where('felicitation_certificate.fetch_status', 3)
        //             ->count();

			$uptoscientistf = DB::table('user_details')
				->where('user_details.user_id', $id)
				->whereIn('designation_id',[1,2,3,4,5,6,7,8])
				->count();					
          ?>
        @if($hogcount>0)
          <a class="navbar-brand" href="{{ url('user/maintenance') }}">
        @elseif($siocount>0)
          <a class="navbar-brand" href="{{ url('user/maintenance') }}">
        @else
				@if($dgcount>0)
				     <a class="navbar-brand" href="{{ url('user/maintenance') }}">
				@else
  				@if ($logged_in_user->is_admin == 1 ) 
     				   <a class="navbar-brand" href="{{ url('user/maintenance') }}">
  	   		@elseif($logged_in_user->isAdmin())
  				    <a class="navbar-brand" href="{{ url('user/superadmin-dashboard') }}">	
  				@else
  	   			    <a class="navbar-brand" href="{{ url('user/maintenance') }}">
  	   		@endif
				@endif
        @endif
                        @if(isset($logo))
                        <img class="navbar-brand-full" src="{{asset('assets/images/'.$logo)}}" alt="Square Logo">
                        @else
                        <img class="navbar-brand-full" src="{{asset('storage/logos/'.config('logo_popup'))}}"  alt="Square Logo">
                        @endif
                        <img class="navbar-brand-minimized" src="{{asset('storage/logos/'.config('logo_popup'))}}"  alt="Square Logo">
                    </a>
    </div>
     <nav class="sidebar-nav sidebar-offcanvas">
        <ul class="nav">
           <!-- @if(auth()->user()->id==1996)-->
          <!--  <li class="nav-title hdPanel">
                Other Features 
            </li>
            <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'courses' ? 'active' : '' }}"
                               href="{{ route('admin.trainings.attendance') }}">
                                <i class="nav-icon icon-badge"></i> @lang('menus.backend.sidebar.attendance.title')
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                               href="{{ route('admin.trainings.view-attendance') }}"> <i class="fa fa-info-circle"></i>
                                @lang('menus.backend.sidebar.settings.training-attends')

                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'section' ? 'active' : '' }}"
                               href="{{ route('admin.trainings.training_list') }}">
                              <i class="fa fa-street-view"></i>
                               @lang('menus.backend.sidebar.crt.nominate')
                            </a>
                        </li>-->

          <!--  @endif-->
            <?php
            $officeLocation = 1;
            if (isset($logged_in_user->id)) {
                $user = DB::table('user_details')->where('user_id', $logged_in_user->id)->select('office_id')->get();
                if (count($user) > 0) {
                    $location = DB::table('locations')->where('id', $user[0]->office_id)->select('parent_office_id')->get();
                                $officeLocation = $location[0]->parent_office_id;
                            }
                        }
                        ?>
            @if($logged_in_user->isAdmin())
            <li class="nav-title hdPanel">
                Super Admin Features
            </li>
            <?php $dgcount = DB::table('user_details')
							->join('designations', 'designations.id', '=', 'user_details.designation_id')
							->where('user_details.user_id', $id)->where('designations.parent_designation_id', '0')
							->count(); ?>
			<?php if($dgcount>0){ ?>
			<li class="nav-item">
                <!-- <a class="nav-link"
                   href="{{ url('user/dashboard') }}">
                   <i class="fa fa-dashboard"></i>  @lang('menus.backend.sidebar.dashboard')
                </a> -->
                <a class="nav-link"
                   href="{{ url('user/maintenance') }}">
                   <i class="fa fa-dashboard"></i>  @lang('menus.backend.sidebar.dashboard')
                </a>
            </li>
			<?php }else{ ?>
			@if ($logged_in_user->is_admin == 1 ) 
            <li class="nav-item">
                <a class="nav-link"
                   href="{{ url('user/maintenance') }}">
                   <i class="fa fa-dashboard"></i>  @lang('menus.backend.sidebar.dashboard')
                </a>
            </li>
			@elseif($logged_in_user->isAdmin())
				<li class="nav-item">
                <a class="nav-link"
                   href="{{ url('user/superadmin-dashboard') }}">
                   <i class="fa fa-dashboard"></i>  @lang('menus.backend.sidebar.dashboard')
                </a>
            </li>
			@else
			<li class="nav-item">
                <a class="nav-link"
                   href="{{ url('user/maintenance') }}">
                   <i class="fa fa-dashboard"></i>  @lang('menus.backend.sidebar.dashboard')
                </a>
            </li>
			@endif
			<?php } ?>
			@elseif($logged_in_user->is_admin == 1 )

            @elseif($dgcount>0 )
                    
                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ url('user/dashboard') }}">
                           <i class="fa fa-dashboard"></i>  @lang('menus.backend.sidebar.dashboard')
                        </a>
                    </li>
            @else
			<li class="nav-title hdPanel">
                General User
            </li>
			<li class="nav-item">
                <a class="nav-link"
                   href="{{ url('user/maintenance') }}">
                   <i class="fa fa-dashboard"></i>  @lang('menus.backend.sidebar.dashboard')
                </a>
            </li>
			@endif
            @if ($logged_in_user->isAdmin() )
                <!--Admin Features-->
                <!--Master Management-->
            <li class="nav-item nav-dropdown {{-- active_class(Active::checkUriPattern('admin/auth*'), 'open') --}} <?php echo (request()->is('user/year/create') || request()->is('user/year/'.$request->segment(3).'/edit') || request()->is('user/track/create') || request()->is('user/track/'.$request->segment(3).'/edit') || request()->is('user/venue/create') || request()->is('user/venue/'.$request->segment(3).'/edit') || request()->is('user/ministry/create') || request()->is('user/ministry/'.$request->segment(3).'/edit') || request()->is('user/difficulty/create') || request()->is('user/difficulty/'.$request->segment(3).'/edit') || request()->is('user/signing/create') || request()->is('user/signing/'.$request->segment(3).'/edit') || request()->is('user/departments/create') || request()->is('user/departments/'.$request->segment(3).'/edit') || request()->is('user/designations/create') || request()->is('user/designations/'.$request->segment(3).'/edit') || request()->is('user/states/create') || request()->is('user/states/'.$request->segment(3).'/edit') || request()->is('user/cities/create') || request()->is('user/cities/'.$request->segment(3).'/edit') || request()->is('user/locations/create') || request()->is('user/locations/'.$request->segment(3).'/edit') || request()->is('user/institutes-industries/create') || request()->is('user/institutes-industries/'.$request->segment(3).'/edit') || request()->is('user/newsflash/create') || request()->is('user/newsflash/'.$request->segment(3).'/edit') || request()->is('user/banners/create') || request()->is('user/banners/'.$request->segment(3).'/edit') || request()->is('user/training_types/create') || request()->is('user/training_types/'.$request->segment(3).'/edit') || request()->is('user/categories/create') || request()->is('user/categories/'.$request->segment(3).'/edit') || request()->is('user/department_role/create') || request()->is('user/department_role/'.$request->segment(3).'/edit') || request()->is('user/organization_departments/create') || request()->is('user/organization_departments/'.$request->segment(3).'/edit') || request()->is('user/subject/create') || request()->is('user/subject/'.$request->segment(3).'/edit')) ? 'open' : '' ?>">
                    <a class="nav-link nav-dropdown-toggle {{ active_class(Active::checkUriPattern('admin/auth*')) }}"href="#"><i class="nav-icon icon-user"></i>@lang('menus.backend.sidebar.master')
                        @if ($pending_approval > 0)
                            <span class="badge badge-danger">{{ $pending_approval }}</span>
                        @endif
                    </a>
                    <ul class="nav-dropdown-items sub-menu" >
                        @if ($logged_in_user->isAdmin())
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'ministry' ? 'active' : '' }}"
                                href="{{ route('admin.ministry.index') }}">
                               <i class="fa fa-building"></i>
                                @lang('menus.backend.sidebar.ministry.title')
                            </a>
                        </li>
						@if ($logged_in_user->isAdmin())
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'departments' ? 'active' : '' }}"
                                href="{{ route('admin.departments.index') }}">
                               <i class="fa fa-bank"></i>
                                @lang('menus.backend.sidebar.departments.title')
                            </a>
                        </li>
						@endif
						<li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'difficulty' ? 'active' : '' }}"
                                href="{{ route('admin.difficulty.index') }}">
                               <i class="fa fa-building"></i>
                                Difficulty Levels
                            </a>
                        </li>
						@endif
						@can('category_access')
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'categories' ? 'active' : '' }}"
                               href="{{ route('admin.categories.index') }}">
                                <i class="nav-icon icon-folder-alt"></i>
                               @lang('menus.backend.sidebar.categories.title')
                            </a>
                        </li>
                        @endcan
						<li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'designations' ? 'active' : '' }}"
                               href="{{ route('admin.designations.index') }}">
                              <i class="fa fa-id-badge"></i>
                               @lang('menus.backend.sidebar.designations.title')
                            </a>
                        </li> 
						<li class="nav-item">
							<a class="nav-link {{ active_class(Active::checkUriPattern('admin/auth/role*')) }}"
							href="{{ route('admin.department_role.index') }}">
								<i class="nav-icon icon-key"></i>
								@lang('menus.backend.sidebar.department_role.title')
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link {{ active_class(Active::checkUriPattern('admin/auth/role*')) }}"
							href="{{ route('admin.organization_departments.index') }}">
								<i class="nav-icon icon-key"></i>
								@lang('menus.backend.sidebar.organization_departments.title')
							</a>
						</li>
						<li class="nav-item">
							<a class="nav-link {{ active_class(Active::checkUriPattern('admin/auth/role*')) }}"
							   href="{{ route('admin.subject.index') }}">
								<i class="nav-icon icon-key"></i>
							   @lang('menus.backend.sidebar.subject.title')
							</a>
						</li>
						<li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/auth/role*')) }}"
                                href="{{ route('admin.training_types.index') }}">
                                <i class="nav-icon icon-key"></i>
                                Training Type
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'states' ? 'active' : '' }}"
                               href="{{ route('admin.states.index') }}">
                            <i class="fa fa-fort-awesome"></i>
                                @lang('menus.backend.sidebar.states.title')
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'cities' ? 'active' : '' }}"
                               href="{{ route('admin.cities.index') }}">
                               <i class="fa fa-institution"></i>
                                @lang('menus.backend.sidebar.cities.title')
                            </a>
                        </li>
						<li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'year' ? 'active' : '' }}"
                                href="{{ route('admin.year.index') }}">
                                <i class="fa fa-calendar"></i>
                               @lang('menus.backend.sidebar.year.title')
                            </a>
                        </li>
                           <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'track' ? 'active' : '' }}"
                               href="{{ route('admin.track.index') }}">
                               <i class="fa fa-road"></i>
                                @lang('menus.backend.sidebar.track.title')
                            </a>
                        </li>
						<li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'locations' ? 'active' : '' }}"
                               href="{{ route('admin.locations.index') }}">
                               <i class="fa fa-map-pin"></i>
                               @lang('menus.backend.sidebar.locations.title')
                            </a>
                        </li>
                         <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'venue' ? 'active' : '' }}"
                               href="{{ route('admin.venue.index') }}">
                             <i class="fa fa-map-marker"></i>
                                @lang('menus.backend.sidebar.venue.title')
                            </a>
                        </li>
						<li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'institutes-industries' ? 'active' : '' }}"
                               href="{{ route('admin.institutes-industries.index') }}">
                                <i class="fa fa-industry"></i>
                                @lang('menus.backend.sidebar.institute-industry.title')
                            </a>
                        </li>
                         <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'section' ? 'active' : '' }}"
                               href="{{ route('admin.signing.index') }}">
                                <i class="fa fa-edit"></i>
                                @lang('menus.backend.sidebar.signing.title')
                            </a>
                        </li>
						                        
						@if ($logged_in_user->isAdmin())
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'newsflash' ? 'active' : '' }}"
                               href="{{ route('admin.newsflash.index') }}">
                               <i class="fa fa-film"></i>
                          @lang('menus.backend.sidebar.news.title')
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'banners' ? 'active' : '' }}"
                               href="{{ route('admin.banners.index') }}">
                              <i class="fa fa-file-photo-o"></i>
                            @lang('menus.backend.sidebar.banner.title')
                            </a>
                        </li>
                        @endif                    
                    </ul>
            </li>
            <!--Access-->
            <li class="nav-item nav-dropdown {{-- active_class(Active::checkUriPattern('admin/auth*'), 'open') --}}<?php echo (request()->is('user/auth/user/create') || request()->is('user/auth/user/'.$request->segment(4)) || request()->is('user/faculty/create') || request()->is('user/faculty/'.$request->segment(3).'/edit')) ? 'open' : '' ?>">
                    <a class="nav-link nav-dropdown-toggle {{ active_class(Active::checkUriPattern('admin/auth*')) }}"
                       href="#">
                        <i class="nav-icon icon-user"></i> @lang('menus.backend.access.title')

                        @if ($pending_approval > 0)
                            <span class="badge badge-danger">{{ $pending_approval }}</span>
                        @endif
                    </a>
                    <ul class="nav-dropdown-items sub-menu">
                        <li class="nav-item">
                            <a class="nav-link {{-- active_class(Active::checkUriPattern('admin/auth/user*')) --}} <?php echo (request()->is('user/auth/user/create') || request()->is('user/auth/user/'.$request->segment(4))) ? 'active' : '' ?>"
                               href="{{ route('admin.auth.user.index') }}">
                               <i class="fa fa-street-view"></i>
                                @lang('labels.backend.access.users.management')

                                @if ($pending_approval > 0)

                                    <span class="badge badge-danger">{{ $pending_approval }}</span>
                                @endif
                            </a>
                        </li>
                        @if ($logged_in_user->isAdmin() || $logged_in_user->is_admin == 1)
                        @endif
                        <li class="nav-item">
                            <a class="nav-link {{-- active_class(Active::checkUriPattern('admin/auth/role*')) --}} <?php echo (request()->is('user/faculty/create') || request()->is('user/faculty/'.$request->segment(3).'/edit')) ? 'active' : '' ?>"
                               href="{{ route('admin.faculty.index') }}">
                               <i class="fa fa-address-card"></i>
                                External Faculty
                            </a>
                        </li>
                    </ul>
                </li>
            @endif
            
            @if($logged_in_user->is_admin == 1 )
            <li class="nav-title hdPanel">
                Track Admin Features 
            </li>
            <li class="nav-item nav-dropdown {{-- active_class(Active::checkUriPattern('admin/auth*'), 'open') --}} <?php echo request()->is('user/signing/create') || request()->is('user/signing/'.$request->segment(3).'/edit') ? 'open' : '' ?>">
                    <a class="nav-link nav-dropdown-toggle {{ active_class(Active::checkUriPattern('admin/auth*')) }}"href="#"><i class="nav-icon icon-user"></i>@lang('menus.backend.sidebar.master')
                        @if ($pending_approval > 0)
                            <span class="badge badge-danger">{{ $pending_approval }}</span>
                        @endif
                    </a>
                    <ul class="nav-dropdown-items sub-menu" >
                        @if($officeLocation == 0)
                        <li class="nav-item ">
                                <a class="nav-link {{ $request->segment(2) == 'courses' ? 'active' : '' }}"
                                   href="{{ url('user/live') }}">
                                   <i class="fa fa-users"></i>
                                    Live users
                                </a>
                        </li>
 			<li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'courses' ? 'active' : '' }}"
                               href='{{url("user/loginUserAny")}}'>
                               <i class="fa fa-sign-in" aria-hidden="true"></i>Candidate Login
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'categories' ? 'active' : '' }}"
                               href="{{ route('admin.categories.index') }}">
                                <i class="nav-icon icon-folder-alt"></i>
                               @lang('menus.backend.sidebar.categories.title')
                            </a>
                        </li>

                        @endif
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'section' ? 'active' : '' }}"
                               href="{{ route('admin.signing.index') }}">
                                <i class="fa fa-edit"></i>
                                @lang('menus.backend.sidebar.signing.title')
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'venue' ? 'active' : '' }}"
                               href="{{ route('admin.venue.index') }}">
                             <i class="fa fa-map-marker"></i>
                                @lang('menus.backend.sidebar.venue.title')
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'institutes-industries' ? 'active' : '' }}"
                               href="{{ route('admin.institutes-industries.index') }}">
                                <i class="fa fa-industry"></i>
                                @lang('menus.backend.sidebar.institute-industry.title')
                            </a>
                        </li>
                        <!-- <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/auth/role*')) }}"
                                href="{{ route('admin.subject.index') }}">
                                <i class="nav-icon icon-key"></i>
                                    @lang('menus.backend.sidebar.subject.title')
                            </a>
                        </li> -->
                        <li class="nav-item">
                            <a class="nav-link {{-- active_class(Active::checkUriPattern('admin/auth/role*')) --}} <?php echo (request()->is('user/faculty/create') || request()->is('user/faculty/'.$request->segment(3).'/edit')) ? 'active' : '' ?>"
                               href="{{ route('admin.faculty.index') }}">
                               <i class="fa fa-address-card"></i>
                                External Faculty
                            </a>
                        </li>
                        
					</ul>
            </li>
            @endif
           <!--  -->
            @if ($logged_in_user->isAdmin() || ($logged_in_user->is_admin == 1 && $officeLocation == 0 ))
            <!-- Courses Management -->
			<li class="nav-item nav-dropdown {{ active_class(Active::checkUriPattern(['user/courses*','user/lessons*','user/tests*','user/questions*']), 'open') }}">
                    <a class="nav-link nav-dropdown-toggle {{ active_class(Active::checkUriPattern('admin/*')) }}"
                       href="#">
                       <i class="nav-icon icon-layers"></i>
                         @lang('menus.backend.sidebar.courses.management')

                    </a>

                    <ul class="nav-dropdown-items sub-menu">
                       <!--  -->
                        @if ($logged_in_user->isAdmin() || ($logged_in_user->is_admin == 1 && $officeLocation == 0 ))
                            @can('course_access')
                            <li class="nav-item ">
                                <a class="nav-link {{ $request->segment(2) == 'courses' ? 'active' : '' }}"
                                   href="{{ route('admin.courses.index') }}">
                                   <i class="fa fa-users"></i>
                                    @lang('menus.backend.sidebar.courses.title')
                                </a>
                            </li>
                        @endcan
                        @can('course_access')
						    <li class="nav-item ">
							  <a class="nav-link {{ $request->segment(2) == 'course_allotment' ? 'active' : '' }}"
								 href="{{ route('admin.course_allotment.index') }}">
								  <i class="nav-icon icon-layers"></i> @lang('menus.backend.sidebar.course-allotment.title')
							  </a>
						    </li>
					    @endcan
              
					    <li class="nav-item ">
		                    <a class="nav-link"
		                       href="{{ route('admin.trainings.elarningstatus') }}">
		                        <i class="nav-icon icon-badge"></i> E-learning Course Status
		                    </a>
		                </li>
						<li class="nav-item ">
		                    <a class="nav-link"
		                       href="{{ route('admin.trainings.elarninguser') }}">
		                        <i class="nav-icon icon-badge"></i> E-learning Course User List
		                    </a>
		                </li>
						<li class="nav-item ">
		                    <a class="nav-link"
		                       href="{{ route('admin.certificates.uploadCertificateView') }}">
                               <i class="fa fa-address-card"></i> Upload Felicitation Certificates
		                    </a>
		                </li>
						
						 <li class="nav-item ">
						 
                             <a class="nav-link {{ $request->segment(1) == 'certificates' ? 'active' : '' }}"
                                href="{{ route('admin.resetAttemptsView') }}">
                                 <i class="fa fa-refresh"></i> Reset User Lesson Progress
                             </a>
                         </li>
						
                    @endif
					</ul>
                </li>
            @endif

            @if ($logged_in_user->isAdmin() || ($logged_in_user->is_admin == 1 && $officeLocation == 0 ))
              <li class="nav-item nav-dropdown">
                    <a class="nav-link nav-dropdown-toggle {{ $request->segment(1) == 'recomdextresource' ? 'active' : '' }}"
                       href="#">
                        <i class="icon fa fa-book fa-fw"></i> Training Reports
                    </a>
                    <ul class="nav-dropdown-items sub-menu">
                        <!-- Learning Path -->
                        <li class="nav-item ">
                          <a class="nav-link {{ $request->segment(1) == 'current-training' ? 'active' : '' }}"
                              href="{{ route('admin.current-training') }}">
                              <i class="icon fa fa-graduation-cap fa-fw"></i> Current Training
                          </a>
                        </li>
                        <li class="nav-item ">
                          <a class="nav-link {{ $request->segment(1) == 'pervious-training' ? 'active' : '' }}"
                              href="{{ route('admin.pervious-training') }}">
                              <i class="icon fa fa-graduation-cap fa-fw"></i> Previous Training
                          </a>
                        </li>

                        <li class="nav-item ">
                          <a class="nav-link {{ $request->segment(1) == 'state-training' ? 'active' : '' }}"
                              href="{{ route('admin.state-training') }}">
                              <i class="icon fa fa-graduation-cap fa-fw"></i> State Wise Report
                          </a>
                        </li>
                        
                        
                    </ul>
                </li>
            @endif
			@if ($logged_in_user->is_admin == 1)
				<li class="nav-item nav-dropdown {{ active_class(Active::checkUriPattern('admin/*'), 'open') }}">
                    <a class="nav-link nav-dropdown-toggle {{ active_class(Active::checkUriPattern('admin/settings*')) }}"
                       href="#">
                        <i class="nav-icon icon-badge"></i>  @lang('menus.backend.sidebar.crt.title')
                    </a>
                    <ul class="nav-dropdown-items sub-menu">
                        <li class="nav-item ">
                          <a class="nav-link {{ $request->segment(1) == 'courses' ? 'active' : '' }}"
                             href="{{ route('admin.crt.index') }}">
                              <i class="nav-icon icon-badge"></i> @lang('menus.backend.sidebar.crt.cerate')
                          </a>
                        </li>
                        <!-- $logged_in_user->is_admin == 1 && $officeLocation == 0  -->
                         @if ($logged_in_user->isAdmin() || $logged_in_user->is_admin == 1)
                        <?php 

                          $admin = DB::table('user_details')
                          ->join('locations', 'user_details.office_id', '=', 'locations.id')
                          ->where('locations.parent_office_id', '0')
                          ->where('user_details.user_id',$logged_in_user->id)
                          ->count();
                  //    if($admin>0){
			//if($logged_in_user->id=='200'){
                      ?>
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'section' ? 'active' : '' }}"
                               href="{{ route('admin.trainings.training_list') }}">
                              <i class="fa fa-street-view"></i>
                               @lang('menus.backend.sidebar.crt.nominate')
                            </a>
                        </li>
                       <!-- <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'students' ? 'active' : '' }}"
                               href="{{ route('admin.trainings.nomination_status') }}">
                               <i class="fa fa-street-view"></i>
                                @lang('menus.backend.sidebar.nomination.title')
                            </a>
                        </li>-->
                        <?php //}
//}?>
                        @endif
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'section' ? 'active' : '' }}"
                               href="{{ route('admin.officeorder.create') }}">
                              <i class="fa fa-street-view"></i>
                               @lang('menus.backend.sidebar.officeorder.create')
                            </a>
                        </li>
                        <!-- <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'curd' ? 'active' : '' }}"
                               href="{{ route('admin.officeorderdocument.index') }}">
                              <i class="fa fa-street-view"></i>
                               @lang('menus.backend.sidebar.officeorder.document1')
                            </a>
                        </li> -->
                        <!-- Attendence -->
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'courses' ? 'active' : '' }}"
                               href="{{ route('admin.trainings.attendance') }}">
                                <i class="nav-icon icon-badge"></i> @lang('menus.backend.sidebar.attendance.title')
                            </a>
                        </li>
                    </ul>
                </li> 
                <li class="nav-item nav-dropdown {{ active_class(Active::checkUriPattern('admin/*'), 'open') }}">
                    <a class="nav-link nav-dropdown-toggle {{ active_class(Active::checkUriPattern('admin/settings*')) }}"
                       href="#">
                        <i class="nav-icon icon-settings"></i> Reports
                    </a>
                    <ul class="nav-dropdown-items sub-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/usermanual')) }}"
                               href="{{ route('admin.trainings.view-feedback') }}"> <i class="fa fa-info-circle"></i>
                                Training Feedback List

                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                               href="{{ route('admin.trainings.view-attendance') }}"> <i class="fa fa-info-circle"></i>
                                @lang('menus.backend.sidebar.settings.training-attends')

                            </a>
                        </li>
			
			<?php
                        $mystate=DB::table('user_tracks')->where('user_id',$id)->value('state_id');

                        ?>
                        <li class="nav-item ">
                          <a class="nav-link {{ $request->segment(1) == 'pan-training' ? 'active' : '' }}"
                              href="{{ url('/user/pan-training/') }}/{{$mystate}}">
                              <i class="icon fa fa-graduation-cap fa-fw"></i> Training Participation
                          </a>
                        </li>
			<li class="nav-item ">
                          <a class="nav-link {{ $request->segment(1) == 'statewisedesignation' ? 'active' : '' }}"
                              href="{{ url('/user/statewisedesignation/') }}">
                              <i class="icon fa fa-graduation-cap fa-fw"></i> State Designation Training Participation 
                          </a>
                        </li>

			@if($officeLocation==0 && $logged_in_user->is_admin==1)

                        <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                               href="{{ route('admin.trainings.trainCourse') }}"> <i class="fa fa-info-circle"></i>
                                Induction Training Course Report

                            </a>
                        </li>

                          <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                               href="{{ route('admin.trainings.mdp-send-report') }}"> <i class="fa fa-info-circle"></i>
                                Mailer for course progress HoG(State)
                            </a>
                        </li>

                     <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                               href="{{ route('admin.trainings.mdp-send-hod-report') }}"> <i class="fa fa-info-circle"></i>
                               Mailer for course progress HoD(HQ)
                            </a>
                        </li>
						 <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                               href="{{ route('admin.Inactive-state-emp-send-report') }}"> <i class="fa fa-info-circle"></i>
                               Mailer for Inactive Officers HoG(State)
                            </a>
                        </li>
						 <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                               href="{{ route('admin.inactive-emp-hq-hod-report') }}"> <i class="fa fa-info-circle"></i>
                               Mailer for Inactive Officers HoD(HQ)
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                               href="{{ route('admin.trainings.statewise-summery') }}"> <i class="fa fa-info-circle"></i>
                               Statewise Summary
                            </a>
                        </li>
						 <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                               href="{{ route('admin.state-designation-wise') }}"> <i class="fa fa-info-circle"></i>
                               State Summary (Designation Wise)
                            </a>
                        </li>
						 <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                               href="{{ route('admin.state-rangewise-details') }}"> <i class="fa fa-info-circle"></i>
                               State Summary (range wise)
                            </a>
                        </li>
						<li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                               href="{{ route('admin.trainings.top-ten-performer') }}"> <i class="fa fa-info-circle"></i>
                               Top Ten Performers
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                               href="{{ route('admin.desig-stA-stB') }}"> <i class="fa fa-info-circle"></i>
                               Rangewise Statistics ST-A and ST-B
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                               href="{{ route('admin.desig-sosb-scb') }}"> <i class="fa fa-info-circle"></i>
                               Rangewise Statistics SO-SB and Sc-B
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                               href="{{ route('admin.desig-scientist-C-and-scientist-D') }}"> <i class="fa fa-info-circle"></i>
                               Rangewise Statistics Sc-D and Sc-D
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                               href="{{ route('admin.desig-scientist-E-and-scientist-F') }}"> <i class="fa fa-info-circle"></i>
                               Rangewise Statistics Sc-E and Sc-F
                            </a>
                        </li>
					@endif
                    
                    </ul>
                </li>       
            @endif
            @if($logged_in_user->is_admin == 1)
			<!--Admin Features-->
            <li class="nav-title hdPanel">
                General User
            </li>	
            <!-- Office Order -->
            <?php $dgcount = DB::table('user_details')
							->join('designations', 'designations.id', '=', 'user_details.designation_id')
							->where('user_details.user_id', $id)->where('designations.parent_designation_id', '0')
							->count(); ?>
			<?php if($dgcount>0){ ?>
			<li class="nav-item">
                <a class="nav-link"
                   href="{{ url('user/dashboard') }}">
                   <i class="fa fa-dashboard"></i>  @lang('menus.backend.sidebar.dashboard')
                </a>
            </li>
			<?php }else{ ?>
			@if ($logged_in_user->is_admin == 1 ) 
            <li class="nav-item">
                <a class="nav-link"
                   href="{{ url('user/maintenance') }}">
                   <i class="fa fa-dashboard"></i>  @lang('menus.backend.sidebar.dashboard')
                </a>
            </li>
			@elseif($logged_in_user->isAdmin())
				<li class="nav-item">
                <a class="nav-link"
                   href="{{ url('user/superadmin-dashboard') }}">
                   <i class="fa fa-dashboard"></i>  @lang('menus.backend.sidebar.dashboard')
                </a>
            </li>
			@else
			<li class="nav-item">
                <a class="nav-link"
                   href="{{ url('user/maintenance') }}">
                   <i class="fa fa-dashboard"></i>  @lang('menus.backend.sidebar.dashboard')
                </a>
            </li>
			@endif
			<?php } ?>
            @endif
            @if ($logged_in_user->isAdmin())
				<li class="nav-item ">
                    <a class="nav-link"
                       href="#">
                        <i class="fa fa-flag"></i> Reports (coming soon)
                    </a>
                </li>
				<li class="nav-item ">
                    <a class="nav-link"
                       href="#">
                        <i class="fa fa-quora"></i> Queries (coming soon)
                    </a>
                </li>
			@else
			@endif
			<li class="divider"></li>
                @if ($logged_in_user->isAdmin())
			     <!-- Settings -->
                <li class="nav-item nav-dropdown {{ active_class(Active::checkUriPattern('admin/*'), 'open') }}">
                    <a class="nav-link nav-dropdown-toggle {{ active_class(Active::checkUriPattern('admin/settings*')) }}"
                       href="#">
                        <i class="nav-icon icon-settings"></i> @lang('menus.backend.sidebar.settings.title')
                    </a>
                    <ul class="nav-dropdown-items sub-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/settings')) }}"
                               href="{{ route('admin.general-settings') }}"> <i class="fa fa-info-circle"></i>
                                @lang('menus.backend.sidebar.settings.general')

                            </a>
                        </li>
                        <li class="nav-item">
							<a class="nav-link {{ active_class(Active::checkUriPattern('admin/log-viewer/logs*')) }}"
                               href="{{ route('admin.default-settings') }}">   <i class="fa fa-history"></i>
                                @lang('menus.backend.sidebar.settings.default-landing')
                            </a>
                        </li>
					</ul>
                </li>
                @endif
            @if ($logged_in_user->isAdmin() || $logged_in_user->hasAnyPermission(['blog_access','page_access','reason_access']))
            @else
                @can('blog_access')
                    <li class="nav-item ">
                        <a class="nav-link {{ $request->segment(2) == 'blogs' ? 'active' : '' }}"
                           href="{{ route('admin.blogs.index') }}">
                            <i class="nav-icon icon-note"></i>
                            @lang('menus.backend.sidebar.blogs.title')
                        </a>
                    </li>
                @endcan
                @can('reason_access')
                    <li class="nav-item">
                        <a class="nav-link {{ $request->segment(2) == 'reasons' ? 'active' : '' }}"
                           href="{{ route('admin.reasons.index') }}">
                            <i class="nav-icon icon-layers"></i>
                            @lang('menus.backend.sidebar.reasons.title')
                        </a>
                    </li>
                @endcan
            @endif
            <?php $id = Auth::user()->id; 
			         $users = DB::table('user_details')
                      ->join('department_role', 'department_role.id', '=', 'user_details.organisationaldept_role')
			                ->where('user_details.user_id',$id)
                      ->select('department_role.parent_id')
                      ->get();
			      ?>
			
            @if ($logged_in_user->hasRole('student'))
               <li class="nav-item nav-dropdown">
                    <a class="nav-link nav-dropdown-toggle {{ $request->segment(1) == 'recomdextresource' ? 'active' : '' }}"
                       href="#">
                        <i class="icon fa fa-desktop fa-fw"></i> @lang('menus.backend.sidebar.elearningcourses.title')
                    </a>
                    <ul class="nav-dropdown-items sub-menu">
                        <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/mycourse')) }}"
                               href="{{ route('admin.mycourse.index') }}">
                                <i class="icon fa fa-book fa-fw "></i> @lang('menus.backend.sidebar.mycourse.title')
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/mycourse')) }}"
                               href="{{ route('admin.learnings.selfenroll') }}">
                                <i class="icon fa fa-graduation-cap fa-fw"></i> @lang('menus.backend.sidebar.selfenroll.title')
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'courses' ? 'active' : '' }}"
                            href="{{ route('admin.learnings.index') }}">
                            <i class="icon fa fa-book fa-fw "></i> @lang('menus.backend.sidebar.e_learnings.title')
                            </a>
                        </li>
                        <!-- Learning Path -->
                        <li class="nav-item ">
                          <a class="nav-link {{ $request->segment(1) == 'certificates' ? 'active' : '' }}"
                              href="{{ route('admin.learning-path') }}">
                              <i class="icon fa fa-graduation-cap fa-fw"></i> Learning Path
                          </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'peercompstatus' ? 'active' : '' }}"
                               href="{{ route('admin.peercompstatus.index') }}">
                                <i class="icon fa fa-check-square fa-fw"></i>@lang('menus.backend.sidebar.peercompstatus.title')
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'certificates' ? 'active' : '' }}"
                               href="{{ route('admin.certificates.index') }}">
                                <i class="nav-icon icon-badge"></i> @lang('menus.backend.sidebar.certificates.title')
                            </a>
                        </li>
						 @if ($uptoscientistf > 0 )
                         
                         <li class="nav-item ">
						 
                             <a class="nav-link {{ $request->segment(1) == 'certificates' ? 'active' : '' }}"
                                href="{{ route('admin.employeeperformance') }}">
                                 <i class="fa fa-bar-chart"></i> View Performance
                             </a>
                         </li>
                         @endif 
						 <li class="nav-item ">
						 
                             <a class="nav-link {{ $request->segment(1) == 'certificates' ? 'active' : '' }}"
                                href="{{ route('admin.resetAttemptsViewGeneralUser') }}">
                                 <i class="fa fa-refresh"></i> Reset Lesson Progress
                             </a>
                         </li>
						 
                        {{--@if ($certificate_count > 0 )
                         
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'certificates' ? 'active' : '' }}"
                               href="{{ route('admin.certificates.top_performer') }}">
                                <i class="nav-icon icon-badge"></i> Best Performer Certificate
                            </a>
                        </li>
                        @endif 

                         @if ($tech_quiz_participant_count > 0 )
                         
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'certificates' ? 'active' : '' }}"
                               href="{{ route('admin.certificates.tech_quiz_participant') }}">
                                <i class="nav-icon icon-badge"></i> Tech Quiz Participation Certificate
                            </a>
                        </li>
                        @endif 


                         @if ($tech_quiz_winner_count > 0 )
                         
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'certificates' ? 'active' : '' }}"
                               href="{{ route('admin.certificates.tech_quiz_winner') }}">
                                <i class="nav-icon icon-badge"></i> Tech Quiz Winner Certificate
                            </a>
                        </li>
                        @endif--}}
                         
                        <?php /*$id = Auth::user()->id; 
                        $users = DB::table('user_details')
                        ->join('department_role', 'department_role.id', '=', 'user_details.organisationaldept_role')
                        ->where('user_details.user_id',$id)
                        ->select('department_role.parent_id')
                        ->limit('1')->get();*/
                        ?>
                        <!-- @foreach($users as $row)
                        @if($row->parent_id=="0")
                        @else -->
                        
                        <!-- @endif
                        @endforeach -->
                    </ul>
                </li>
                
                @if ($logged_in_user->isAdmin())
                @else
                <li class="nav-item nav-dropdown">
                    <a class="nav-link nav-dropdown-toggle {{ $request->segment(1) == 'recomdextresource' ? 'active' : '' }}" href="#">
                        <i class="icon fa fa-desktop fa-fw"></i> @lang('menus.backend.sidebar.recomdextresource.title')
                    </a>
                    <ul class="nav-dropdown-items sub-menu">
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(0) == 'resourcelist' ? 'active' : '' }}"
                               href="{{ route('admin.resources.index') }}">
                                <i class="icon fa fa-file-o fa-fw"></i> @lang('menus.backend.sidebar.resourcelist.title')
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'resource' ? 'active' : '' }}"
                               href="{{ route('admin.resources.submitsuggestion') }}">
                                <i class="icon fa fa-file-o fa-fw"></i> @lang('menus.backend.sidebar.submitsuggestion.title')
                            </a>
                        </li>
                        <?php
                        	$repcount = DB::table('user_details')
                        				->where('reportingmanager_id', $logged_in_user->emp_code)->count();

                         	$id = Auth::user()->id; 
                            $users = DB::table('user_details')
                            		->join('emp_user_function', 'emp_user_function.empcode', '=', 'user_details.organisationaldept_role')
                            		->join('department_role', 'department_role.role_name', '=', 'emp_user_function.function_as')
                            		->where('user_details.user_id',$id)
                            		->select('department_role.parent_id')
                            		->limit('1')->get();
                        ?>
                        @if($repcount>0 || $logged_in_user->is_admin == 1)
                            @foreach($users as $row)
                            @if($row->parent_id=="0")
                            
                            @else
                                <li class="nav-item ">
                                    <a class="nav-link {{ $request->segment(1) == 'resource' ? 'active' : '' }}"
                                       href="{{ route('admin.resources.pendingapproval') }}">
                                        <i class="icon fa fa-file-o fa-fw"></i> Pending Approval</a>
                                </li>
                            @endif
                            @endforeach
                        @endif       
                    </ul>
                </li>
                @endif
                @foreach($users as $row)
                @if($row->parent_id=="0")
                @else
                <li class="nav-item nav-dropdown">
                    <a class="nav-link nav-dropdown-toggle {{ $request->segment(1) == 'crts' ? 'active' : '' }}"
                       href="#">
                        <i class="nav-icon icon-badge"></i>@lang('menus.backend.sidebar.mytraining.title')
                    </a>
                    <ul class="nav-dropdown-items sub-menu">
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'sales' ? 'active' : '' }}"
                               href="{{ route('admin.trainings.index') }}">
                                @lang('menus.backend.sidebar.upcomming.title')
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'students' ? 'active' : '' }}"
                               href="{{ route('admin.trainings.attended') }}">
                               @lang('menus.backend.sidebar.attended.title')
                            </a>
                        </li>
						            <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'students' ? 'active' : '' }}"
                               href="{{ route('admin.trainings.training_status') }}">
                               @lang('menus.backend.sidebar.request.title')
                           </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'students' ? 'active' : '' }}"
                               href="{{ route('admin.trainings.feedback') }}">
                               @lang('menus.backend.sidebar.feedback.title')
                            </a>
                        </li>
                    </ul>
                </li>
                <?php
                $repcount = DB::table('user_details')->where('reportingmanager_id', $logged_in_user->emp_code)->count();
 // @if($repcount>0) changed 23/06/2021//shweta
                ?>
              
                @if($repcount>0|| auth()->user()->is_admin==1)

                <li class="nav-item nav-dropdown">
                    <a class="nav-link nav-dropdown-toggle {{ $request->segment(1) == 'crts' ? 'active' : '' }}"
                       href="#">
                        <i class="nav-icon icon-badge"></i> @lang('menus.backend.sidebar.subordinate.title')

                    </a>
                    <ul class="nav-dropdown-items sub-menu">
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'sales' ? 'active' : '' }}"
                               href="{{ route('admin.trainings.request_approvel') }}">
                                @lang('menus.backend.sidebar.approval.title')
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'students' ? 'active' : '' }}"
                               href="{{ route('admin.trainings.training_attended') }}">
                               @lang('menus.backend.sidebar.attended.title')
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'students' ? 'active' : '' }}"
                               href="{{ route('admin.trainings.nomination_status') }}">
                                @lang('menus.backend.sidebar.nomination.title')
                            </a>
                        </li>
                        <!-- <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'students' ? 'active' : '' }}"
                               href="{{ route('admin.trainings.rejected_training') }}">
                               @lang('menus.backend.sidebar.rejected.title')
                            </a>
                        </li> -->
                    </ul>
                </li>
                @endif


                @if($siocount>0)
                <li class="nav-item ">
                          <a class="nav-link {{ $request->segment(1) == 'students' ? 'open' : '' }}"
                              href="{{ route('admin.stateadmin.index') }}">
                              <i class="nav-icon icon-user"></i>  Training Coordinators
                          </a>
                        </li>
                @endif

                @if($officeLocation==0 && $logged_in_user->is_admin==1)
                <li class="nav-item ">
                          <a class="nav-link {{ $request->segment(1) == 'students' ? 'open' : '' }}"
                              href="{{ route('admin.stateadmin.index') }}">
                              <i class="nav-icon icon-user"></i> Training Coordinators
                          </a>
                        </li>
                @endif
                <li class="nav-item nav-dropdown">
                    <a class="nav-link nav-dropdown-toggle {{ $request->segment(1) == 'recomdextresource'  ? 'active' : '' }}"
                       href="#">
                        <i class="icon fa fa-book fa-fw"></i> Knowledge Cafe
                    </a>
                    <ul class="nav-dropdown-items sub-menu">
                        <!-- Learning Path -->
                        <li class="nav-item ">
                          <a class="nav-link {{ $request->segment(1) == 'archived-training' ? 'open' : '' }}"
                              href="{{ route('admin.archived-training') }}">
                              <i class="icon fa fa-graduation-cap fa-fw"></i> Archived Trainings Material 
                          </a>
                        </li>
                        <li class="nav-item ">
                          <a class="nav-link {{ $request->segment(1) == 'study-material' ? 'open' : '' }}"
                              href="{{ route('admin.study-material') }}">
                              <i class="icon fa fa-graduation-cap fa-fw"></i> Archived Study Material
                          </a>
                        </li>

                        
                    </ul>
                </li>
            @endif
        @endforeach
    @endif
            @if ($logged_in_user->hasRole('teacher'))
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'reviews' ? 'active' : '' }}"
                       href="{{ route('admin.reviews.index') }}">
                        <i class="nav-icon icon-speech"></i> @lang('menus.backend.sidebar.reviews.title')
                    </a>
                </li>
            @endif
            <li class="divider"></li>
            <li class="nav-title hdPanel">
                @lang('menus.backend.sidebar.settings.support')
            </li>
            <li class="nav-item">
                <a class="nav-link {{ active_class(Active::checkUriPattern('admin/faq')) }}"
                    href="{{ route('admin.faq') }}"> <i class="fa fa-info-circle"></i>
                    FAQs
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                    href="{{ route('admin.contactus') }}"> <i class="fa fa-info-circle"></i>
                    @lang('menus.backend.sidebar.settings.contact')

                </a>
            </li>
            @if ($logged_in_user->isAdmin())            
				<li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                        href="{{ route('admin.feedback') }}"> <i class="fa fa-info-circle"></i>
                            Feedback
                    </a>
                </li>
            @endif    
        </ul>
    </nav>
</div><!--end sidebar-->
