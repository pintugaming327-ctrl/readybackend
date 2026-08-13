@inject('request', 'Illuminate\Http\Request')
<div class="sidebar">
    @php
    $userDeptRole = auth()->user()->userDetails->organisationaldept_role;

    $department = DB::table('departments')
    ->where('id', auth()->user()->userDetails->department_id)
    ->first();
    $logo = $department->logo;
    @endphp
    <div class="sidebar-brand">
        @php

        $siocount = DB::table('user_details')
        ->join('locations', 'locations.id', '=', 'user_details.office_id')
        ->where('user_details.user_id', auth()->user()->id)
        ->where('user_details.hog_id', auth()->user()->id)
        ->where('user_details.hod_id', auth()->user()->id)
        ->where('locations.parent_office_id', '!=', '0')
        ->orderBy('user_details.id', 'desc')
        ->count();

        $uptoscientistf = in_array($logged_in_user->userDetails->designation_id,[1, 2, 3, 4, 5, 6, 7, 8]);
        @endphp

        <a class="navbar-brand" href="{{ url('user/maintenance') }}">
            @if (isset($logo))
            <img class="navbar-brand-full" src="{{ asset('assets/images/' . $logo) }}" alt="Square Logo">
            @else
            <img class="navbar-brand-full" src="{{ asset('storage/logos/' . config('logo_popup')) }}" alt="Square Logo">
            @endif
            <img class="navbar-brand-minimized" src="{{ asset('storage/logos/' . config('logo_popup')) }}"
                alt="Square Logo">
        </a>
    </div>
    <nav class="sidebar-nav sidebar-offcanvas">
        <ul class="nav">
            <?php
            $officeLocation = 1;
            $officeLocation = auth()->user()->userDetails->location->parent_office_id;
            ?>
            @if ($logged_in_user->isAdmin())
            <li class="nav-title hdPanel">
                Super Admin Features
            </li>



            @if (app()->environment('local') && config('telescope.enabled'))
            @can('viewTelescope')
            <li class="nav-item ">
                <a class="nav-link" href="{{ route('telescope') }}">
                    <i class="fa fa-server"></i>
                    @lang('menus.backend.sidebar.controlpanel')
                </a>
            </li>
            @endcan
            @endif
            <li class="nav-item ">
                <a class="nav-link" href="{{ route('admin.maintainance.index') }}">
                    <i class="fa fa-wrench"></i>
                    @lang('menus.backend.sidebar.maintainance.title')
                </a>
            </li>
            <li class="nav-item ">
                <a class="nav-link" href="{{ route('admin.troubleshoot') }}">
                    <i class="fa fa-wrench"></i>
                    @lang('labels.backend.general_settings.troubleshoot')
                </a>
            </li>
            <li class="nav-item ">
                <a class="nav-link" target="__blank" href="{{ route('horizon.index') }}">
                    <i class="fa fa-server"></i>
                    Queue Manager
                </a>
            </li>
            <li class="nav-item ">
                <a class="nav-link" target="__blank" href="{{ url('/'.config('websockets.path')) }}">
                    <i class="fa fa-server"></i>
                    Websockets Dashboard
                </a>
            </li>
            <li class="nav-item ">
                <a class="nav-link" href="{{ route('admin.auth.role.index') }}">
                    <i class="fa fa-clipboard" aria-hidden="true"></i>
                    Role/Permissions Master
                </a>
            </li>
            <li class="nav-item nav-dropdown">
                <a class="nav-link nav-dropdown-toggle {{ $request->segment(1) == 'recomdextresource' ? 'active' : '' }}"
                    href="#">
                    <i class="fas fa-sync"></i> Synchronization
                </a>
                <ul class="nav-dropdown-items sub-menu">
                    <!-- Digital Data -->
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ route('admin.digitaldata.index') }}">
                            <i class="fas fa-diagnoses"></i>
                            @lang('menus.backend.sidebar.digitaldata.title')
                        </a>
                    </li>

                    <!-- Webinar Data -->
                    <li class="nav-item ">
                        <a class="nav-link" href="{{ route('admin.webinardata.index') }}">
                            <i class="fab fa-steam"></i>
                            Synchronize Data
                        </a>
                    </li>


                </ul>
            </li>
            @endif
            @if ($logged_in_user->isAdmin())
            <!--Admin Features-->
            <!--Master Management-->
            <li class="nav-item nav-dropdown {{-- active_class(Active::checkUriPattern('admin/auth*'), 'open') --}} <?php echo request()->is('user/year/create') ||
                                                                                                                        request()->is('user/year/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/track/create') ||
                                                                                                                        request()->is('user/track/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/venue/create') ||
                                                                                                                        request()->is('user/venue/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/ministry/create') ||
                                                                                                                        request()->is('user/ministry/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/crttier/create') ||
                                                                                                                        request()->is('user/crttier/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/crtbatch/create') ||
                                                                                                                        request()->is('user/crtbatch/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/difficulty/create') ||
                                                                                                                        request()->is('user/difficulty/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/signing/create') ||
                                                                                                                        request()->is('user/signing/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/departments/create') ||
                                                                                                                        request()->is('user/departments/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/designations/create') ||
                                                                                                                        request()->is('user/designations/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/states/create') ||
                                                                                                                        request()->is('user/states/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/cities/create') ||
                                                                                                                        request()->is('user/cities/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/locations/create') ||
                                                                                                                        request()->is('user/locations/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/institutes-industries/create') ||
                                                                                                                        request()->is('user/institutes-industries/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/newsflash/create') ||
                                                                                                                        request()->is('user/newsflash/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/banners/create') ||
                                                                                                                        request()->is('user/banners/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/training_types/create') ||
                                                                                                                        request()->is('user/training_types/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/categories/create') ||
                                                                                                                        request()->is('user/categories/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/department_role/create') ||
                                                                                                                        request()->is('user/department_role/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/organization_departments/create') ||
                                                                                                                        request()->is('user/organization_departments/' . $request->segment(3) . '/edit') ||
                                                                                                                        request()->is('user/subject/create') ||
                                                                                                                        request()->is('user/subject/' . $request->segment(3) . '/edit')
                                                                                                                        ? 'open'
                                                                                                                        : ''; ?>">
                <a class="nav-link nav-dropdown-toggle" href="#"><i
                        class="nav-icon icon-user"></i>@lang('menus.backend.sidebar.master')
                    @if ($pending_approval > 0)
                    <span class="badge badge-danger">{{ $pending_approval }}</span>
                    @endif
                </a>
                <ul class="nav-dropdown-items sub-menu">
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
                        <a class="nav-link {{ $request->segment(2) == 'crtbatch' ? 'active' : '' }}"
                            href="{{ route('admin.crtbatch.index') }}">
                            <i class="fa fa-building"></i>
                            @lang('menus.backend.sidebar.crtbatch.title')
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link {{ $request->segment(2) == 'crttier' ? 'active' : '' }}"
                            href="{{ route('admin.crttier.index') }}">
                            <i class="fa fa-building"></i>
                            @lang('menus.backend.sidebar.crttier.title')
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link {{ $request->segment(2) == 'trainingcompetencylevel' ? 'active' : '' }}"
                            href="{{ route('admin.trainingcompetencylevel.index') }}">
                            <i class="fa fa-building"></i>
                            @lang('menus.backend.sidebar.trainingcompetencylevel.title')
                        </a>
                    </li>

                    <li class="nav-item ">
                        <a class="nav-link {{ $request->segment(2) == 'mandatoryCourseExpireDate' ? 'active' : '' }}"
                            href="{{ route('admin.mandatoryCourseExpireDate.index') }}">
                            <i class="fa fa-building"></i>
                            @lang('menus.backend.sidebar.mandatoryCourseExpireDate.title')
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link {{ $request->segment(2) == 'fileUploadMaxSize' ? 'active' : '' }}"
                            href="{{ route('admin.fileUploadMaxSize.index') }}">
                            <i class="fas fa-file-upload"></i>
                            @lang('menus.backend.sidebar.fileUploadMaxSize.title')
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link {{ $request->segment(2) == 'marquee' ? 'active' : '' }}"
                            href="{{ route('admin.marquee.index') }}">
                            <i class="fas fa-bookmark"></i>
                            @lang('menus.backend.sidebar.marqueetext.title')
                        </a>
                    </li>
                     <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'updateBanner' ? 'active' : '' }}"
                                href="{{ route('admin.updateBanner.index') }}">
                                <i class="fas fa-file-upload"></i>
                                Update Banner
                            </a>
                        </li>
                    <li class="nav-item ">
                        <a class="nav-link {{ $request->segment(2) == 'courseraupgrad' ? 'active' : '' }}"
                            href="{{ route('admin.courseraupgrad.index') }}">
                            <i class="fas fa-file-upload"></i>
                            @lang('menus.backend.sidebar.courseraupgrad.title')
                        </a>
                    </li>
                     <li class="nav-item ">
                        <a class="nav-link {{ $request->segment(2) == 'features' ? 'active' : '' }}"
                            href="{{ route('admin.features.index') }}">
                            <i class="fas fa-file-upload"></i>
                            @lang('menus.backend.sidebar.features.title')
                        </a>
                    </li>

                    <!-- <li class="nav-item ">
                                <a class="nav-link {{ $request->segment(2) == 'newsflash' ? 'active' : '' }}"
                                    href="{{ route('admin.newsflash.index') }}">
                                    <i class="fa fa-film"></i>
                                    @lang('menus.backend.sidebar.news.title')
                                </a>
                            </li> -->
                    <!-- <li class="nav-item ">
                                <a class="nav-link {{ $request->segment(2) == 'banners' ? 'active' : '' }}"
                                    href="{{ route('admin.banners.index') }}">
                                    <i class="fa fa-file-photo-o"></i>
                                    @lang('menus.backend.sidebar.banner.title')
                                </a>
                            </li> -->
                    @endif
                </ul>
            </li>
            <!--Access-->
            <li class="nav-item nav-dropdown {{active_class(Active::checkUriPattern('user/auth/user/*'), 'open')}}">
                <a class="nav-link nav-dropdown-toggle {{ active_class(Active::checkUriPattern('user/auth/user/*')) }}"
                    href="#">
                    <i class="nav-icon icon-user"></i> @lang('menus.backend.access.title')

                    @if ($pending_approval > 0)
                    <span class="badge badge-danger">{{ $pending_approval }}</span>
                    @endif
                </a>
                <ul class="nav-dropdown-items sub-menu">
                    <li class="nav-item">
                        <a class="nav-link {{active_class(Active::checkUriPattern('user/auth/user/*'))}}"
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
                        <a class="nav-link {{active_class(Active::checkUriPattern('user/faculty/*')) }}"
                            href="{{ route('admin.faculty.index') }}">
                            <i class="fa fa-address-card"></i>
                            External Faculty
                        </a>
                    </li>
                </ul>
            </li>
            @endif
            
            @can('user-is-track-admin')
            <li class="nav-title hdPanel">
                Track Admin Features
            </li>
            @if ($logged_in_user->isAdmin() || ($logged_in_user->is_admin == 1 && $officeLocation == 0))

            @if($logged_in_user->isAdmin() || $logged_in_user->can('user-is-hq-admin'))
            <li class="nav-item">
                <a class="nav-link" href="{{ url('user/superadmin-dashboard') }}">
                    <i class="fa fa-dashboard"></i> @lang('menus.backend.sidebar.dashboard')
                </a>
            </li>
            @endif

            <li class="nav-item nav-dropdown {{ active_class(Active::checkUriPattern('user/signing/*'), 'open') }}">
                <a class="nav-link nav-dropdown-toggle {{ active_class(Active::checkUriPattern('admin/auth*')) }}" href="#"><i
                        class="nav-icon icon-user"></i>@lang('menus.backend.sidebar.nichqadmin')
                    @if ($pending_approval > 0)
                    <span class="badge badge-danger">{{ $pending_approval }}</span>
                    @endif
                </a>
                <ul class="nav-dropdown-items sub-menu">
                    @can('user-is-hq-admin')
                    <li class="nav-item ">
                        <a class="nav-link {{ $request->segment(2) == 'courses' ? 'active' : '' }}"
                            href="{{ url('user/live') }}">
                            <i class="fa fa-users"></i>
                            Live users
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link {{ $request->segment(2) == 'courses' ? 'active' : '' }}"
                            href="{{ url('user/loginUserAny') }}">
                            <i class="fa fa-sign-in" aria-hidden="true"></i>User Login
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link {{ $request->segment(1) == 'students' ? 'open' : '' }}"
                            href="{{ route('admin.stateadmin.index') }}">
                            <i class="nav-icon icon-user"></i> Training Coordinators
                        </a>
                    </li>
                    {{--<li class="nav-item ">
                                <a class="nav-link {{ $request->segment(2) == 'categories' ? 'active' : '' }}"
                    href="{{ route('admin.categories.index') }}">
                    <i class="nav-icon icon-folder-alt"></i>
                    @lang('menus.backend.sidebar.categories.title')
                    </a>
            </li>--}}
            @endcan
        </ul>
        </li>
         @endif
        {{-- Traning Master --}}
        <li class="nav-item nav-dropdown {{ active_class(Active::checkUriPattern('user/signing/*'), 'open') }}">
            <a class="nav-link nav-dropdown-toggle {{ active_class(Active::checkUriPattern('admin/auth*')) }}" href="#"><i
                    class="nav-icon icon-user"></i>@lang('menus.backend.sidebar.trainingmaster')

            </a>
            <ul class="nav-dropdown-items sub-menu">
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
                <li class="nav-item">
                    <a class="nav-link {{active_class(Active::checkUriPattern('user/faculty/*')) }}"
                        href="{{ route('admin.faculty.index') }}">
                        <i class="fa fa-address-card"></i>
                        External Faculty
                    </a>
                </li>

                <li
                    class="nav-item ">
                    <a class="nav-link {{ $request->segment(2) == 'trainingcopy' ? 'active' : '' }}"
                        href="{{ route('admin.trainingcopy.index') }}">
                        <i class="fa fa-map-marker"></i>
                        @lang('menus.backend.sidebar.training_copy.title')
                    </a>
                </li>

                @can('user-is-hq-admin')
                {{-- Start Master Add Temp Menu --}}

                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(2) == 'logistics' ? 'active' : '' }}"
                        href="{{ route('admin.logistics.index') }}">
                        <i class="fa fa-map-marker"></i>
                        @lang('menus.backend.sidebar.logistics.title')
                    </a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(2) == 'budgethead' ? 'active' : '' }}"
                        href="{{ route('admin.budgethead.index') }}">
                        <i class="fa fa-map-marker"></i>
                        @lang('menus.backend.sidebar.budgethead.title')
                    </a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(2) == 'training_withdraw_reason' ? 'active' : '' }}"
                        href="{{ route('admin.masterTrainingWithdrawReason.index') }}">
                        <i class="fas fa-chalkboard-teacher"></i>
                        @lang('menus.backend.sidebar.master_training_withdraw_reason.title')
                    </a>
                </li>

                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(2) == 'training_withdraw_mode' ? 'active' : '' }}"
                        href="{{ route('admin.masterTrainingWithdrawMode.index') }}">
                        <i class="fas fa-chalkboard-teacher"></i>
                        @lang('menus.backend.sidebar.master_training_withdraw_mode.title')
                    </a>
                </li>

                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(2) == 'training_withdraw_type' ? 'active' : '' }}"
                        href="{{ route('admin.masterTrainingWithdrawType.index') }}">
                        <i class="fas fa-chalkboard-teacher"></i>
                        @lang('menus.backend.sidebar.master_training_withdraw_type.title')
                    </a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(2) == 'feedback' ? 'active' : '' }}"
                        href="{{ route('admin.masterFeedback.index') }}">
                        <i class="fa fa-commenting"></i>
                        @lang('menus.backend.sidebar.master_feedback.title')
                    </a>
                </li>

                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(2) == 'master_feedback_types' ? 'active' : '' }}"
                        href="{{ route('admin.masterFeedbackTypes.index') }}">
                        <i class="fa fa-commenting"></i>
                        @lang('menus.backend.sidebar.master_feedback_types.title')
                    </a>
                </li>

                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(2) == 'masterFeedbackSubTypes' ? 'active' : '' }}"
                        href="{{ route('admin.masterFeedbackSubTypes.index') }}">
                        <i class="fa fa-commenting"></i>
                        @lang('menus.backend.sidebar.master_feedback_sub_types.title')
                    </a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(2) == 'mode_of_training' ? 'active' : '' }}"
                        href="{{ route('admin.masterMode_of_training.index') }}">
                        <i class="fas fa-chalkboard-teacher"></i>
                        @lang('menus.backend.sidebar.master_mode_of_training.title')
                    </a>
                </li>

                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(2) == 'masterofficeordermail' ? 'active' : '' }}"
                        href="{{ route('admin.masterofficeordermail.index') }}">
                        <i class="fa fa-map-marker"></i>
                        @lang('menus.backend.sidebar.masterofficeordermail.title')
                    </a>
                </li>

                @endcan

            </ul>
        </li>
        @endcan
        <!--  -->
        @if($logged_in_user->isAdmin() || $logged_in_user->can('user-is-hq-admin'))
        <!-- ELearning Management -->
        <li
            class="nav-item nav-dropdown {{ active_class(Active::checkUriPattern(['user/courses*', 'user/lessons*', 'user/tests*', 'user/questions*']), 'open') }}">
            <a class="nav-link nav-dropdown-toggle {{ active_class(Active::checkUriPattern('admin/*')) }}"
                href="javascript:void(0);">
                <i class="nav-icon icon-layers"></i>
                @lang('menus.backend.sidebar.courses.management')

            </a>
            <ul class="nav-dropdown-items sub-menu">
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
                    <a class="nav-link" href="{{ route('admin.trainings.elarningstatus') }}">
                        <i class="nav-icon icon-badge"></i> Renewal/Reset Courses
                    </a>
                </li>
                {{--<li class="nav-item ">
                            <a class="nav-link" href="{{ route('admin.trainings.elarninguser') }}">
                <i class="nav-icon icon-badge"></i> eLearning Course User List
                </a>
        </li>--}}
        <li class="nav-item ">
            <a class="nav-link" href="{{ route('admin.certificates.uploadCertificateView') }}">
                <i class="fa fa-address-card"></i> Upload Felicitation Certificates
            </a>
        </li>

        <li class="nav-item ">

            <a class="nav-link {{ $request->segment(1) == 'certificates' ? 'active' : '' }}"
                href="{{ route('admin.resetAttemptsView') }}">
                <i class="fa fa-refresh"></i> Reset User Lesson Progress
            </a>
        </li>
        <li class="nav-item ">

            <a class="nav-link {{ $request->segment(1) == 'certificates' ? 'active' : '' }}"
                href="{{ route('admin.course.course-user-enroll') }}">
                <i class="fa fa-refresh"></i> Manual Enrollment eLearning Courses
            </a>
        </li>
        </ul>
        </li>
        @endif


        @if ($logged_in_user->isAdmin() || $logged_in_user->can('user-is-track-admin'))
        <li class="nav-item nav-dropdown {{ active_class(Active::checkUriPattern('admin/*'), 'open') }}">
            <a class="nav-link nav-dropdown-toggle {{ active_class(Active::checkUriPattern('admin/settings*')) }}"
                href="javascript:void(0);">
                <i class="nav-icon icon-badge"></i> @lang('menus.backend.sidebar.crt.title')
            </a>
            <ul class="nav-dropdown-items sub-menu">
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'courses' ? 'active' : '' }}"
                        href="{{ route('admin.crt.index') }}">
                        <i class="nav-icon icon-badge"></i> @lang('menus.backend.sidebar.crt.cerate')
                    </a>
                </li>
                @if($logged_in_user->isAdmin() || $logged_in_user->can('user-is-hq-admin'))
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'financialamount' ? 'active' : '' }}"
                        href="{{ route('admin.financialamount.index') }}">
                        <i class="fa fa-money" aria-hidden="true"></i> @lang('menus.backend.sidebar.crt.financialamount')
                    </a>
                </li>
                @endif
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(2) == 'section' ? 'active' : '' }}"
                        href="{{ route('admin.trainings.training_list') }}">
                        <i class="fa fa-street-view"></i>
                        @lang('menus.backend.sidebar.crt.nominate')
                    </a>
                </li>
                 <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(2) == 'rashtriyatraininglist' ? 'active' : '' }}"
                                href="{{ route('admin.trainings.rashtriyatraininglist') }}">
                                <i class="fa fa-street-view"></i>
                               Nomination Approval Rashtriya Karmayogi
                            </a>
                        </li>
                @if($logged_in_user->can('user-is-hq-admin'))
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(2) == 'section' ? 'active' : '' }}"
                        href="{{ route('admin.workorder.index') }}">
                        <i class="fas fa-clipboard-list"></i>
                        @lang('menus.backend.sidebar.workorder.create')
                    </a>
                </li>
                @endif
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(2) == 'section' ? 'active' : '' }}"
                        href="{{ route('admin.officeorder.index') }}">
                        <i class="fas fa-file-signature"></i>
                        @lang('menus.backend.sidebar.officeorder.create')
                    </a>
                </li>
                <!-- Attendence -->
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'courses' ? 'active' : '' }}"
                        href="{{ route('admin.trainings.attendance') }}">
                        <i class="nav-icon icon-badge"></i> @lang('menus.backend.sidebar.attendance.title')
                    </a>
                </li>
                @if ($logged_in_user->isAdmin() || Auth::user()->emp_code == '7283')
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'section' ? 'active' : '' }}"
                        href="{{ route('admin.bill-sanction-record') }}">
                        <i class="fa fa-money"></i> Bill & Sanction Order
                    </a>
                </li>
                @endif
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'courses' ? 'active' : '' }}"
                        href="{{ route('admin.trainings.marks-upload') }}">
                        <i class="nav-icon icon-badge"></i> Training/Event Test Marks
                    </a>
                </li>

                 @if($logged_in_user->isAdmin() || $logged_in_user->can('user-is-hq-admin'))
                       <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'probation-marks-upload' ? 'active' : '' }}"
                                href="{{ route('admin.probation.probation-marks-upload') }}">
                                <i class="fa fa-cloud-download"></i> Probation Test Score
                            </a>
                        </li>                   

                        @endif   

                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'study_material' ? 'active' : '' }}"
                        href="{{ route('admin.study_material.index') }}">
                        <i class="fa fa-refresh"></i> Study Material
                    </a>
                </li>



            </ul>
        </li>


        {{-- Training &  E-learning Reports --}}
        @if ($logged_in_user->is_admin ==1 && $logged_in_user->can('user-is-track-admin'))
        <li class="nav-item nav-dropdown">
            <a class="nav-link nav-dropdown-toggle {{ $request->segment(1) == 'recomdextresource' ? 'active' : '' }}"
                href="javascript:void(0);">
                <i class="icon fa fa-book fa-fw"></i> Training/Event Reports
            </a>
            <ul class="nav-dropdown-items sub-menu">
                <!-- Learning Path -->
                <!-- <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'current-training' ? 'active' : '' }}"
                                href="{{ route('admin.current-training') }}">
                                <i class="icon fa fa-graduation-cap fa-fw"></i> Current Training
                            </a>
                        </li> -->
                <!-- <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'pervious-training' ? 'active' : '' }}"
                                href="{{ route('admin.pervious-training') }}">
                                <i class="icon fa fa-graduation-cap fa-fw"></i> Previous Training
                            </a>
                        </li> -->

                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'state-training' ? 'active' : '' }}"
                        href="{{ route('admin.state-training') }}">
                        <i class="icon fa fa-graduation-cap fa-fw"></i> State wise Officials Report
                    </a>
                </li>

                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'training_report.check-trainings' ? 'active' : '' }}"
                        href="{{ route('admin.training_report.check-trainings') }}">
                        <i class="icon fa fa-graduation-cap fa-fw"></i> @lang('menus.backend.sidebar.training-participation')
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/attendees-search')) }}"
                        href="{{ route('admin.attendees-search') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.training-attended')
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/attendees-state-users-list')) }}"
                        href="{{ route('admin.attendees-state-users-list') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.training-attended-state')
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/nomination-attendees-state-users-list')) }}"
                        href="{{ route('admin.nomination-attendees-state-users-list') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.training-nomination-attended-state')
                    </a>
                </li>
                @if ($logged_in_user->isAdmin() || $logged_in_user->can('user-is-hq-admin'))
                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/attendees-hog-users-list')) }}"
                        href="{{ route('admin.attendees-hog-users-list') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.training-attended-hog')
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/trainingh-date-search')) }}"
                        href="{{ route('admin.trainingh-date-search') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.training-participant')
                    </a>
                </li>

                @endif

                <li class="nav-item">
                    <a class="nav-link {{ $request->segment(2) == 'not-attendees-search' ? 'active' : '' }}"
                        href="{{ route('admin.not-attendees-search') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.settings.training-not-attended')
                    </a>
                </li>
        @if ($logged_in_user->can('user-is-hq-admin'))
                <li class="nav-item">
                    <a class="nav-link {{ $request->segment(2) == 'summary-of-participation' ? 'active' : '' }}"
                        href="{{ route('admin.summary-of-participation') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.settings.summary-of-participation')
                    </a>
                </li>
                
                {{-- <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/estimated_expenditure_training')) }}"
                        href="{{ route('admin.training.report.estimated_expenditure') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.estimated_expenditure')
                    </a>
                </li>--}}
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'training_report.training-details-yearwise' ? 'active' : '' }}"
                        href="{{ route('admin.training_report.training-details-yearwise') }}">
                        <i class="icon fa fa-graduation-cap fa-fw"></i> @lang('menus.backend.sidebar.training-completion')
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $request->segment(2) == 'expenditure-financial-year-search' ? 'active' : '' }}"
                        href="{{ route('admin.expenditure-financial-year-search') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        Expenditure Statement for Financial Year
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $request->segment(2) == 'trainings-conducted-financial-year' ? 'active' : '' }}"
                        href="{{ route('admin.trainings-conducted-financial-year') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        Trainings conducted Financial Year wise
                    </a>
                </li>
                <!-- <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/summary-of-designation-wise-participation-search')) }}"
                                href="{{ route('admin.summary-of-designation-wise-participation-search') }}">
                                <i class="icon fa fa-graduation-cap fa-fw"></i>                            
                            Designation Wise Participation Summary
                            </a>
                        </li> -->

                <li class="nav-item">
                    <a class="nav-link {{ $request->segment(2) == 'other-trainings-nomination' ? 'active' : '' }}"
                        href="{{ route('admin.other-trainings-nomination') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        NeGD Trainings Nomination
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/attendees-search')) }}"
                        href="{{ route('admin.training.report.get.domain_name') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.training-attended-domain-wise')
                    </a>
                </li>
                   <li class="nav-item">
                        <a class="nav-link {{ active_class(Active::checkUriPattern('admin/feedback/')) }}"
                            href="{{ route('admin.training.feedback.report') }}"> <i class="icon fa fa-comments-o"></i>
                            @lang('menus.backend.sidebar.training-feedback-report')
                        </a>
                    </li>
                @endif

            </ul>
        </li>
        {{-- E-learning Reports --}}
        <li class="nav-item nav-dropdown">
            <a class="nav-link nav-dropdown-toggle {{ $request->segment(1) == 'recomdextresource' ? 'active' : '' }}"
                href="javascript:void(0);">
                <i class="icon fa fa-book fa-fw"></i> @lang('menus.backend.sidebar.eleraning_report')
            </a>
            <ul class="nav-dropdown-items sub-menu">

                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/attendees-search-tdp-mdp')) }}"
                        href="{{ route('admin.attendees-search-tdp-mdp') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.training-tdpmdp')
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ $request->segment(1) == 'courses-status' ? 'active' : '' }}"
                        href="{{ route('admin.courses-status') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.courses-status')
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/state-wise-e-learning-course-completion-status-search')) }}"
                        href="{{ route('admin.state-wise-e-learning-course-completion-status-search') }}">
                        <i class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.training-state-via-e-learning-status')
                    </a>
                </li>
                @if ($logged_in_user->isAdmin() || $logged_in_user->can('user-is-hq-admin'))
                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/e-learning-statistics')) }}"
                        href="{{ route('admin.e-learning-statistics') }}">
                        <i class="icon fa fa-graduation-cap fa-fw"></i>
                        E-learning Statistics
                    </a>
                </li>
                @endif
                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/igot-certificates-report')) }}"
                        href="{{ route('admin.igot-certificates-report') }}">
                        <i class="icon fa fa-graduation-cap fa-fw"></i>
                        iGOT Certificates Report
                    </a>
                </li>
            </ul>
        </li>

        

        <li class="nav-item nav-dropdown {{ active_class(Active::checkUriPattern('admin/*'), 'open') }}">
            <a class="nav-link nav-dropdown-toggle {{ active_class(Active::checkUriPattern('admin/settings*')) }}"
                href="#">
                <i class="nav-icon icon-settings"></i> External Resource
            </a>
            <ul class="nav-dropdown-items sub-menu">
                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/usermanual')) }}"
                        href="{{ route('admin.resources.adminpendingapproval') }}"> <i
                            class="fa fa-info-circle"></i>
                        Pending Approval

                    </a>
                </li>
            </ul>
        </li>
        @if($logged_in_user->can('user-is-hq-admin'))
                  <li class="nav-item nav-dropdown {{ active_class(Active::checkUriPattern('admin/*'), 'open') }}">
                <a class="nav-link nav-dropdown-toggle {{ active_class(Active::checkUriPattern('admin/get-all*')) }}"
                    href="#">
                    <i class="nav-icon icon-settings"></i> Online Courses Requests
                </a>
                <ul class="nav-dropdown-items sub-menu">
                    <li class="nav-item">
                        <a class="nav-link {{ active_class(Active::checkUriPattern('admin/get-all')) }}"
                            href="{{ route('admin.reimburse.getall') }}"> <i
                                class="fa fa-info-circle"></i>
                            All Requests  

                        </a>
                    </li>
                      <li class="nav-item">
                        <a class="nav-link {{ active_class(Active::checkUriPattern('admin/get-all')) }}"
                            href="{{ route('admin.onlinecourse.report.coursewise') }}"> <i
                                class="fa fa-info-circle"></i>
                            Course Wise Report  

                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ active_class(Active::checkUriPattern('admin/courseapproved')) }}"
                            href="{{ route('admin.onlinecourse.report.courseapproved') }}"> <i
                                class="fa fa-info-circle"></i>
                            Reimbursement Requests to be Approved  

                        </a>
                    </li>

                     <li class="nav-item">
                        <a class="nav-link {{ active_class(Active::checkUriPattern('admin/reimbursement-approved-requests')) }}"
                            href="{{ route('admin.onlinecourse.reimbursement-approved-requests') }}"> <i
                                class="fa fa-info-circle"></i>
                            Reimbursement Approved Requests 

                        </a>
                    </li>
                </ul>
            </li>
            @endif
        <li class="nav-item nav-dropdown {{ active_class(Active::checkUriPattern('admin/*'), 'open') }}">
            <a class="nav-link nav-dropdown-toggle {{ active_class(Active::checkUriPattern('admin/settings*')) }}"
                href="#">
                <i class="nav-icon icon-settings"></i> Reports
            </a>
            <ul class="nav-dropdown-items sub-menu">
                <!-- <li class="nav-item">
                            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/usermanual')) }}"
                                href="{{ route('admin.trainings.view-feedback') }}"> <i
                                    class="fa fa-info-circle"></i>
                                Training Feedback List

                            </a>
                        </li> -->
                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                        href="{{ route('admin.trainings.view-attendance') }}"> <i
                            class="fa fa-info-circle"></i>
                        @lang('menus.backend.sidebar.settings.training-attends')

                    </a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'pan-training' ? 'active' : '' }}"
                        href="{{route('admin.pan-training')}}">
                        <i class="icon fa fa-graduation-cap fa-fw"></i> Training Participation
                    </a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'statewisedesignation' ? 'active' : '' }}"
                        href="{{ url('/user/statewisedesignation') }}">
                        <i class="icon fa fa-graduation-cap fa-fw"></i> State Designation Training
                        Participation
                    </a>
                </li>
                @if ($logged_in_user->isAdmin() || $logged_in_user->can('user-is-hq-admin'))
                <!-- <li class="nav-item">
                                <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                                    href="{{ route('admin.trainings.trainCourse') }}"> <i
                                        class="fa fa-info-circle"></i>
                                    Induction Training Course Report

                                </a>
                            </li> -->
                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                        href="{{ route('admin.trainings.feedbacksreport-search') }}"> <i
                            class="fa fa-info-circle"></i>
                       Mailer for Training Feedback

                    </a>
                </li>


                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                        href="{{ route('admin.trainings.mdp-send-reports.2025') }}"> <i
                            class="fa fa-info-circle"></i>
                        Mailer for course progress HoG(State)
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                        href="{{ route('admin.trainings.mdp-send-hod-reports.2025') }}"> <i
                            class="fa fa-info-circle"></i>
                        Mailer for course progress HoD(HQ)
                    </a>
                </li>
                <!-- <li class="nav-item">
                                <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                                    href="{{ route('admin.Inactive-state-emp-send-report') }}"> <i
                                        class="fa fa-info-circle"></i>
                                    Mailer for Inactive Officers HoG(State)
                                </a>
                            </li> -->
                <!-- <li class="nav-item">
                                <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                                    href="{{ route('admin.inactive-emp-hq-hod-report') }}"> <i
                                        class="fa fa-info-circle"></i>
                                    Mailer for Inactive Officers HoD(HQ)
                                </a>
                            </li> -->

                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                        href="{{ route('admin.trainings.statewise-summery') }}"> <i
                            class="fa fa-info-circle"></i>
                        Statewise Summary
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                        href="{{ route('admin.state-designation-wise') }}"> <i
                            class="fa fa-info-circle"></i>
                        State Summary (Designation Wise)
                    </a>
                </li>
                <!-- <li class="nav-item">
                                <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                                    href="{{ route('admin.state-rangewise-details') }}"> <i
                                        class="fa fa-info-circle"></i>
                                    State Summary (range wise)
                                </a>
                            </li> -->
                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                        href="{{ route('admin.trainings.top-ten-performer') }}"> <i
                            class="fa fa-info-circle"></i>
                        Top Ten Performers
                    </a>
                </li>
                @if ($logged_in_user->isAdmin() || $logged_in_user->can('user-is-hq-admin'))
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'technical' ? 'active' : '' }}"
                        href="{{ route('admin.technical.index') }}">
                        <i class="fa fa-info-circle"></i> Report Professional Details
                    </a>
                </li>
                @endif
                <!-- <li class="nav-item">
                                <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                                    href="{{ route('admin.desig-stA-stB') }}"> <i class="fa fa-info-circle"></i>
                                    Rangewise Statistics ST-A and ST-B
                                </a>
                            </li> -->

                <!-- <li class="nav-item">
                                <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                                    href="{{ route('admin.desig-sosb-scb') }}"> <i class="fa fa-info-circle"></i>
                                    Rangewise Statistics SO-SB and Sc-B
                                </a>
                            </li> -->

                <!-- <li class="nav-item">
                                <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                                    href="{{ route('admin.desig-scientist-C-and-scientist-D') }}"> <i
                                        class="fa fa-info-circle"></i>
                                    Rangewise Statistics Sc-D and Sc-D
                                </a>
                            </li> -->
                <!-- <li class="nav-item">
                                <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                                    href="{{ route('admin.desig-scientist-E-and-scientist-F') }}"> <i
                                        class="fa fa-info-circle"></i>
                                    Rangewise Statistics Sc-E and Sc-F
                                </a>
                            </li> -->
                <!-- <li class="nav-item">
                                <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                                    href="{{ route('admin.webinar-email-hog-hq') }}"> <i
                                        class="fa fa-info-circle"></i>
                                    Webinar-mail to HoGs
                                </a>
                            </li> -->
                <!-- <li class="nav-item">
                                <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                                    href="{{ route('admin.webinar-email-sio') }}"> <i class="fa fa-info-circle"></i>
                                    Webinar-mail to SIOs
                                </a>
                            </li> -->
                @endif
            </ul>
        </li>
        @endif
        @endif

        @if($logged_in_user->hasRole('training_section'))
        <li class="nav-title hdPanel">
            Section Features
        </li>
        <li class="nav-item ">
            <a class="nav-link {{ $request->segment(2) == 'section' ? 'active' : '' }}"
                href="{{ route('admin.signing.index') }}">
                <i class="fas fa-edit"></i>
                @lang('menus.backend.sidebar.signing.title')
            </a>
        </li>
        <li class="nav-item ">
            <a class="nav-link {{ $request->segment(2) == 'venue' ? 'active' : '' }}"
                href="{{ route('admin.venue.index') }}">
                <i class="fas fa-map-marker"></i>
                @lang('menus.backend.sidebar.venue.title')
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $request->segment(2) == 'institutes-industries' ? 'active' : '' }}"
                href="{{ route('admin.institutes-industries.index') }}">
                <i class="fas fa-industry"></i>
                @lang('menus.backend.sidebar.institute-industry.title')
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo (request()->is('user/faculty/create') || request()->is('user/faculty/' . $request->segment(3) . '/edit')) ? 'active' : '' ?>"
                href="{{ route('admin.faculty.index') }}">
                <i class="fas fa-address-card"></i>
                External Faculty
            </a>
        </li>
        <li class="nav-item ">
            <a class="nav-link {{ $request->segment(2) == 'logistics' ? 'active' : '' }}"
                href="{{ route('admin.logistics.index') }}">
                <i class="fas fa-map-marker"></i>
                @lang('menus.backend.sidebar.logistics.title')
            </a>
        </li>
        <li class="nav-item ">
            <a class="nav-link {{ $request->segment(2) == 'budgethead' ? 'active' : '' }}"
                href="{{ route('admin.budgethead.index') }}">
                <i class="fas fa-map-marker"></i>
                @lang('menus.backend.sidebar.budgethead.title')
            </a>
        </li>
        <li
            class="nav-item ">
            <a class="nav-link {{ $request->segment(2) == 'trainingcopy' ? 'active' : '' }}"
                href="{{ route('admin.trainingcopy.index') }}">
                <i class="fas fa-map-marker"></i>
                @lang('menus.backend.sidebar.training_copy.title')
            </a>
        </li>
        <li class="nav-item ">
            <a class="nav-link {{ $request->segment(2) == 'section' ? 'active' : '' }}"
                href="{{ route('admin.trainings.training_list') }}">
                <i class="fas fa-street-view"></i>
                @lang('menus.backend.sidebar.crt.nominate')
            </a>
        </li>
        <li class="nav-item ">
            <a class="nav-link {{ $request->segment(2) == 'section' ? 'active' : '' }}"
                href="{{ route('admin.workorder.index') }}">
                <i class="fa fa-street-view"></i>
                @lang('menus.backend.sidebar.workorder.create')
            </a>
        </li>
        <li class="nav-item ">
            <a class="nav-link {{ $request->segment(2) == 'section' ? 'active' : '' }}"
                href="{{ route('admin.officeorder.index') }}">
                <i class="fa fa-street-view"></i>
                @lang('menus.backend.sidebar.officeorder.create')
            </a>
        </li>

        <li class="nav-item ">
            <a class="nav-link {{ $request->segment(1) == 'courses' ? 'active' : '' }}"
                href="{{ route('admin.trainings.attendance') }}">
                <i class="nav-icon icon-badge"></i> @lang('menus.backend.sidebar.attendance.title')
            </a>
        </li>
        <li class="nav-item ">
            <a class="nav-link {{ $request->segment(1) == 'section' ? 'active' : '' }}"
                href="{{ route('admin.bill-sanction-record') }}">
                <i class="fa fa-money"></i> Bill & Sanction Order
            </a>
        </li>
        <li class="nav-item ">
            <a class="nav-link {{ $request->segment(1) == 'financialamount' ? 'active' : '' }}"
                href="{{ route('admin.financialamount.index') }}">
                <i class="fa fa-money" aria-hidden="true"></i> @lang('menus.backend.sidebar.crt.financialamount')
            </a>
        </li>

        <li class="nav-item nav-dropdown">
            <a class="nav-link nav-dropdown-toggle {{ $request->segment(1) == 'recomdextresource' ? 'active' : '' }}"
                href="javascript:void(0);">
                <i class="icon fa fa-book fa-fw"></i> Training/Event Reports
            </a>
            <ul class="nav-dropdown-items sub-menu">


                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/attendees-search')) }}"
                        href="{{ route('admin.attendees-search') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.training-attended')
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $request->segment(2) == 'summary-of-participation' ? 'active' : '' }}"
                        href="{{ route('admin.summary-of-participation') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.settings.summary-of-participation')
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $request->segment(2) == 'trainingh-date-search' ? 'active' : '' }}"
                        href="{{ route('admin.trainingh-date-search') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        Training/Event Organised/ Proposed
                    </a>
                </li>
                @if($logged_in_user->isAdmin() || $logged_in_user->can('user-is-hq-admin'))
                <li class="nav-item">
                    <a class="nav-link {{ $request->segment(2) == 'expenditure-financial-year-search' ? 'active' : '' }}"
                        href="{{ route('admin.expenditure-financial-year-search') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        Expenditure Statement for Financial Year
                    </a>
                </li>

                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'training_report.training-details-yearwise' ? 'active' : '' }}"
                        href="{{ route('admin.training_report.training-details-yearwise') }}">
                        <i class="icon fa fa-graduation-cap fa-fw"></i> @lang('menus.backend.sidebar.training-completion')
                    </a>
                </li>

                @endif

            </ul>
        </li>

        @endif


        <li class="nav-title hdPanel">
            General User
        </li>
        <li class="nav-item">
            <!-- <a class="nav-link" href="{{ url('user/maintenance') }}"> -->
            <a class="nav-link" href="{{ route('admin.mycourse.index') }}">
                <i class="fa fa-dashboard"></i> @lang('menus.backend.sidebar.dashboard')
            </a>
        </li>
        <li class="divider"></li>
        @if ($logged_in_user->isAdmin() || $logged_in_user->hasRole('student'))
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
                @if (Auth::user()->emp_code != '0110')
                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/mycourse')) }}"
                        href="{{ route('admin.learnings.selfenroll') }}">
                        <i class="icon fa fa-graduation-cap fa-fw"></i> @lang('menus.backend.sidebar.selfenroll.title')
                    </a>
                </li>
                @if ($logged_in_user->email != 'guest_igot@nic.in')
                @if (!in_array($logged_in_user->userDetails->designation_id,[9]))
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'courses' ? 'active' : '' }}"
                        href="{{ route('admin.learnings.index') }}">
                        <i class="icon fa fa-book fa-fw "></i> @lang('menus.backend.sidebar.e_learnings.title')
                    </a>
                </li>
                @endif
                <li class="nav-item">
                                <a class="nav-link {{ $request->segment(1) == 'igotmandatory' ? 'active' : '' }}"
                                    href="{{ route('admin.learnings.igotmandatory') }}">
                                    <i class="icon fa fa-graduation-cap fa-fw"></i> Courses for Comprehensive Assesment on iGOT Karmayogi    </a>
                            </li>
                @if (Auth::user()->emp_code == '3582')
                <!-- Aspire Journey -->
                <!-- <li class="nav-item ">
                                <a class="nav-link {{ $request->segment(1) == 'certificates' ? 'active' : '' }}"
                                    href="{{ route('admin.learnings.aspire-journey') }}">
                                    <i class="icon fa fa-graduation-cap fa-fw"></i> Aspire Journey
                                </a>
                            </li> -->
                @endif

                <!-- Learning Path -->
                <!-- <li class="nav-item ">
                                <a class="nav-link {{ $request->segment(1) == 'certificates' ? 'active' : '' }}"
                                    href="{{ route('admin.learning-path') }}">
                                    <i class="icon fa fa-graduation-cap fa-fw"></i> Learning Path
                                </a>
                            </li> -->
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
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(4) == 'userCert' ? 'active' : '' }}"
                        href="{{ route('admin.certificates.uploadUserCertificateView') }}">
                        <i class="fa fa-address-card"></i> Upload Certificates
                    </a>
                </li>
                @endif
                @endif
                @php
                $employeeperformances = in_array($logged_in_user->userDetails->designation_id,[1,2,3,4,5,6,7,8,9,10,12,15,16,17,18,19,20,22,23,25,26,31,33,36,37,39,40,41,42]);
                @endphp
                @if (Auth::user()->emp_code != '0110' && $employeeperformances && $logged_in_user->email != 'guest_igot@nic.in')
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'certificates' ? 'active' : '' }}"
                        href="{{ route('admin.employeeperformances.2025') }}">
                        <i class="fa fa-bar-chart"></i> View Performance
                    </a>
                </li>
                @endif
                @if (Auth::user()->emp_code != '0110')
                <li class="nav-item ">

                    <a class="nav-link {{ $request->segment(1) == 'certificates' ? 'active' : '' }}"
                        href="{{ route('admin.resetAttemptsViewGeneralUser') }}">
                        <i class="fa fa-refresh"></i> Reset Lesson Progress
                    </a>
                </li>
                @endif

                {{--<li class="nav-item ">
                                <a class="nav-link {{ $request->segment(4) == 'userCert' ? 'active' : '' }}"
                href="{{ route('admin.igotcertificates.uploadUserigotCertificate') }}">
                <i class="fa fa-address-card"></i> Upload iGOT Certificates
                </a>
        </li>--}}
        </ul>
        </li>
        {{--<li class="nav-item">
            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/igotcertificates')) }}"
                href="{{ route('admin.igotcertificates.uploadUserigotCertificate') }}"> <i class="nav-icon icon-badge"></i>
                Upload iGOT Course Certificates

            </a>
        </li>--}}
        @if ($logged_in_user->email != 'guest_igot@nic.in')
        @if (Auth::user()->emp_code != '0110')
        <li class="nav-item nav-dropdown">
            <a class="nav-link nav-dropdown-toggle {{ $request->segment(1) == 'recomdextresource' ? 'active' : '' }}"
                href="#">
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


                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'resource' ? 'active' : '' }}"
                        href="{{ route('admin.resources.tracksuggestionview') }}">
                        <i class="icon fa fa-file-o fa-fw"></i>@lang('menus.backend.sidebar.tracksubmitsuggestions.title')
                    </a>
                </li>

                <?php
                $repcount = DB::table('user_details')
                    ->where('reportingmanager_id', $logged_in_user->emp_code)
                    ->count();

                ?>
                @if ($repcount > 0 || ($logged_in_user->can('user-is-track-admin') && !auth()->user()->userDetails->parent_id == '0'))
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'resource' ? 'active' : '' }}"
                        href="{{ route('admin.resources.pendingapproval') }}">
                        <i class="icon fa fa-file-o fa-fw"></i> Pending Approval</a>
                </li>
                @endif
            </ul>
        </li>
        @endif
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
        @if ($repcount > 0 || $logged_in_user->can('user-is-track-admin'))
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
            </ul>
        </li>
        @endif
        @endif
        @if ($siocount > 0)
        <li class="nav-item ">
            <a class="nav-link {{ $request->segment(1) == 'students' ? 'open' : '' }}"
                href="{{ route('admin.stateadmin.index') }}">
                <i class="nav-icon icon-user"></i> Training Coordinators
            </a>
        </li>
        @endif
        {{-- @if ($logged_in_user->isAdmin() || $logged_in_user->can('user-is-hq-admin'))
                        <li class="nav-item ">
                            <a class="nav-link {{ $request->segment(1) == 'students' ? 'open' : '' }}"
        href="{{ route('admin.stateadmin.index') }}">
        <i class="nav-icon icon-user"></i> Training Coordinators
        </a>
        </li>
        @endif --}}

        @if ($logged_in_user->can('is-user-can-sio') && $logged_in_user->cannot('user-is-track-admin'))

        <li class="nav-item nav-dropdown">
            <a class="nav-link nav-dropdown-toggle {{ $request->segment(1) == 'recomdextresource' ? 'active' : '' }}"
                href="javascript:void(0);">
                <i class="icon fa fa-book fa-fw"></i> Training/Event Reports
            </a>
            <ul class="nav-dropdown-items sub-menu">
                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/attendees-state-users-list')) }}"
                        href="{{ route('admin.attendees-state-users-list') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.training-attended-state')
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/nomination-attendees-state-users-list')) }}"
                        href="{{ route('admin.nomination-attendees-state-users-list') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.training-nomination-attended-state')
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $request->segment(2) == 'not-attendees-search' ? 'active' : '' }}"
                        href="{{ route('admin.not-attendees-search') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.settings.training-not-attended')
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ $request->segment(2) == 'not-attendees-search' ? 'active' : '' }}"
                        href="{{ route('admin.trainings.nomination-status-visibility') }}"> <i
                            class="icon fa fa-graduation-cap fa-fw"></i>
                        Ongoing Nomination Status Training/Event
                    </a>
                </li>
            </ul>
        </li>

        <li class="nav-item nav-dropdown">
            <a class="nav-link nav-dropdown-toggle {{ $request->segment(1) == 'recomdextresource' ? 'active' : '' }}"
                href="javascript:void(0);">
                <i class="icon fa fa-book fa-fw"></i> @lang('menus.backend.sidebar.eleraning_report')
            </a>
            <ul class="nav-dropdown-items sub-menu">
                <li class="nav-item">
                    <a class="nav-link {{ active_class(Active::checkUriPattern('admin/state-wise-e-learning-course-completion-status-search')) }}"
                        href="{{ route('admin.state-wise-e-learning-course-completion-status-search') }}">
                        <i class="icon fa fa-graduation-cap fa-fw"></i>
                        @lang('menus.backend.sidebar.training-state-via-e-learning-status')
                    </a>
                </li>
            </ul>
        </li>
        @endif
        @if ($logged_in_user->email != 'guest_igot@nic.in')
         <li class="nav-item ">
                <a class="nav-link {{ $request->segment(1) == 'request_for_online_courses' ? 'active' : '' }}"
                    href="{{ route('admin.reimburse.generate') }}">
                    <i class="nav-icon icon-speech"></i> Request for Online Courses
                </a>
            </li>
        <li class="nav-item nav-dropdown">
            <a class="nav-link nav-dropdown-toggle {{ $request->segment(1) == 'recomdextresource' ? 'active' : '' }}"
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
                    <a class="nav-link {{ $request->segment(1) == 'archived-study-material' ? 'open' : '' }}"
                        href="{{ route('admin.study_material.archived-study-material') }}">
                        <i class="icon fa fa-graduation-cap fa-fw"></i> Archived Study Material
                    </a>
                </li>

            </ul>
        </li>
        @endif
        @endif
        @php
        $data = DB::table('technicalexpertise')->where('user_id', Auth::user()->id)->exists();
        @endphp
        @if ($logged_in_user->email != 'guest_igot@nic.in')
        @if(!$data)
        @php
        $professiodesignation = in_array(auth()->user()->userDetails->designation_id,[1, 2, 3, 4, 5, 6, 7, 8,9]);
        @endphp
        @if ($professiodesignation == 1)
        <li class="nav-item nav-dropdown">
            <a class="nav-link nav-dropdown-toggle {{ $request->segment(1) == 'technical' ? 'active' : '' }}"
                href="#">
                <i class="icon fa fa-desktop fa-fw"></i> Professional Details
            </a>

            <ul class="nav-dropdown-items sub-menu">
                <li class="nav-item ">
                    <a class="nav-link {{ $request->segment(1) == 'technical' ? 'active' : '' }}"
                        href="{{ route('admin.technical.submitexpertise') }}">
                        <i class="icon fa fa-file-o fa-fw"></i> Update Professional Details
                    </a>
                </li>
            </ul>

        </li>
        @endif
        @endif
        @endif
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
                        href="{{ route('admin.default-settings') }}"> <i class="fa fa-history"></i>
                        @lang('menus.backend.sidebar.settings.default-landing')
                    </a>
                </li>
            </ul>
        </li>
        {{-- <li class="nav-item ">
                    <a class="nav-link" href="#">
                        <i class="fa fa-flag"></i> Reports (coming soon)
                    </a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link" href="#">
                        <i class="fa fa-quora"></i> Queries (coming soon)
                    </a>
                </li> --}}
        @endif
        @if ($logged_in_user->isAdmin() || $logged_in_user->hasRole('teacher'))
        <li class="nav-item ">
            <a class="nav-link {{ $request->segment(1) == 'reviews' ? 'active' : '' }}"
                href="{{ route('admin.reviews.index') }}">
                <i class="nav-icon icon-speech"></i> @lang('menus.backend.sidebar.reviews.title')
            </a>
        </li>
        @endif
        @if ($logged_in_user->isAdmin() || $logged_in_user->can('user-is-track-admin'))
        <li class="nav-title hdPanel">
            Reource Person Directory
        </li>
        <li class="nav-item ">
            <a class="nav-link " href="{{ route('admin.faculty.newFaculty') }}"
                title="Add View Resource person">
                <i class="fa fa-address-card"></i> Add/View Resource person
            </a>
        </li>
        @endif
        <li class="divider"></li>
        <li class="nav-title hdPanel">
            @lang('menus.backend.sidebar.settings.support')
        </li>
        @if (Auth::user()->emp_code != '0110')
        <li class="nav-item">
            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/faq')) }}"
                href="{{ route('admin.faq') }}"> <i class="fa fa-info-circle"></i>
                FAQs
            </a>
        </li>
        @endif

        <li class="nav-item">
            <a class="nav-link {{ active_class(Active::checkUriPattern('admin/contactus')) }}"
                href="{{ route('admin.contactus') }}"> <i class="fa fa-info-circle"></i>
                @lang('menus.backend.sidebar.settings.contact')

            </a>
        </li>
        </ul>
    </nav>
</div>
<!--end sidebar-->