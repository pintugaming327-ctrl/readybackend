{{$user->id}}
<select class="form-control select2 withdraw_mode mt-2" name="withdraw_mode[{{$user->user_id}}][]" required>
<option value="">Please Select</option>
@forelse($withdraw_mode as $mode)
<option value="{{$mode->id}}">{{$mode->name}}</option>
@empty
<option>No Data</option>
@endforelse
</select>
<select class="form-control select2 withdraw_type mt-2" name="withdraw_type[{{$user->user_id}}][]" required>
<option value="">Please Select</option>
@forelse($withdraw_type as $type)
<option value="{{$type->id}}">{{$type->name}}</option>
@empty
<option>No Data</option>
@endforelse
</select>
<input type="text"  class="request_email_date  form-control mt-2 withdraw-date"   placeholder="DD-MM-YYYY" value="" name="withdrawmode_date[{{$user->user_id}}][]" required >