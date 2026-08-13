<?php
use Carbon\Carbon;
?>
<div class="table-responsive">
    <table class="table table-striped table-hover table-bordered">
        <tr>

            <!-- @lang('labels.frontend.user.profile.avatar') -->
            <th>Photograph</th>
            <td><img src="{{ $logged_in_user->getPicture() }}" height="100px" class="user-profile-image" /></td>
        </tr>
        <tr>
            <th>@lang('labels.frontend.user.profile.name')</th>
            <td>{{ $logged_in_user->name }}</td>
        </tr>
        <tr>
            <th>Emp. Code</th>
            <td>{{ $logged_in_user->emp_code }}</td>
        </tr>
        <tr>
            <th>@lang('labels.frontend.user.profile.email')</th>
            <td>{{ $logged_in_user->email }}</td>
        </tr>
        @if (!auth()->user()->isAdmin())
            <tr>
                <?php $value = Session::get('desi'); ?>
                <th>Designation</th>
                <td>{{ $value }}</td>
            </tr>

            <?php $value4 = Session::get('rname'); ?>
            <?php $id = Auth::user()->id;
            $users_role = DB::table('user_details')
                ->join('emp_user_function', 'emp_user_function.empcode', '=', 'user_details.organisationaldept_role')
                ->where('user_details.user_id', $id)
                ->select('emp_user_function.function_as', 'emp_user_function.div_name')
                ->get();
            $locations = DB::table('user_details')
                ->join('locations', 'locations.id', '=', 'user_details.office_id')
                ->join('states', 'states.id', '=', 'locations.state_id')
                ->where('user_details.user_id', $id)
                ->select('states.state', 'states.id')
                ->first();
                
            $stateAdmins = DB::table('users')
                ->join('user_tracks', 'users.id', '=', 'user_tracks.user_id')
                ->join('tracks','user_tracks.track_id','tracks.id')
                ->join('digital_user_details', 'digital_user_details.empcode', '=', 'users.emp_code')
                ->join('emp_user_function','emp_user_function.empcode','users.emp_code')
                ->select('users.first_name', 'users.last_name', 'users.email', 'digital_user_details.mobile', 'digital_user_details.ip_number', 'digital_user_details.designation','tracks.name','tracks.full_name')
                ->where('users.is_admin', '1')
                ->whereNotIn('users.id',function($query){
                    $query->from('user_tracks')
                        ->join('users','users.id','user_tracks.user_id')
                        ->join('emp_user_function','emp_user_function.empcode','users.emp_code')
                        ->select('users.id')
                        ->where('user_tracks.state_id',44)
                        ->whereIn('emp_user_function.function_as_id',[4,5]);
                })
                ->where('tracks.published',1)
                ->where('user_tracks.state_id', $locations->id)
                ->distinct()
                ->get();
            ?>
            <tr>
                <?php $value3 = Session::get('oname'); ?>
                <th>Office Address</th>
                <td>{{ $value3 }}</td>
            </tr>
            <tr>
                <th>Office Location</th>
                <td>{{ $locations->state }}</td>
            </tr>
            <tr>
                <th>Functional Role(s)</th>
                <td>
                    <table>
                        <tr>
                            <th>Functional Role</th>
                            <th>Division</th>
                        </tr>
                        @foreach ($users_role as $role)
                            <tr>
                                <td>{{ $role->function_as }}</td>
                                <td>{{ $role->div_name }}</td>
                            </tr>
                        @endforeach
                    </table>
                </td>
            </tr>
            <tr>
                <?php $value2 = Session::get('reporting'); ?>
                <th>Reporting Officer</th>
                <td>{{ $value2 }}</td>
            </tr>

            <?php if(isset($stateAdmins)){?>
            <tr>
                <th>State Training Coordinator</th>
                <td>
                    <table>
                        <tr>
                            <th>Name</th>
                            <th> Designation </th>
                            <th> Track </th>
                            <th>Email</th>
                            <th> Phone </th>
                            <th>IP</th>
                        </tr>
                        @foreach ($stateAdmins as $stateAdmin)
                            <tr>
                                <td>{{ $stateAdmin->first_name . ' ' . $stateAdmin->last_name }}</td>
                                <td> {{ $stateAdmin->designation }} </td>
                                <td> {{ $stateAdmin->full_name }} </td>
                                <td>{{ $stateAdmin->email }}</td>
                                <td> {{ $stateAdmin->mobile }} </td>
                                <td> {{ $stateAdmin->ip_number }} </td>
                            </tr>   
                        @endforeach
                    </table>
                </td>

            </tr>
            <?php }?>

        @endif
        <!-- <tr>
            <th>@lang('labels.frontend.user.profile.created_at')</th>
            <td>{{ timezone()->convertToLocal($logged_in_user->created_at) }} ({{ $logged_in_user->created_at->diffForHumans() }})</td>
        </tr>
        <tr>
            <th>@lang('labels.frontend.user.profile.last_updated')</th>
            <td>{{ timezone()->convertToLocal($logged_in_user->updated_at) }} ({{ $logged_in_user->updated_at->diffForHumans() }})</td>
        </tr> -->
        @if (config('registration_fields') != null)
            @php
                $fields = json_decode(config('registration_fields'));
            @endphp
            @foreach ($fields as $item)
                <tr>
                    <th>{{ __('labels.backend.general_settings.user_registration_settings.fields.' . $item->name) }}</th>
                    <td>{{ $logged_in_user[$item->name] }}</td>
                </tr>
            @endforeach
        @endif
    </table>
</div>
