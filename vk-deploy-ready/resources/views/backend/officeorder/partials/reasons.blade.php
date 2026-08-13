<input type="hidden" name="user_id[]" value="{{$user->user_id}}">
<select class="form-control select2 withdrawn_reason mt-2" name="withdrawn_reason[{{$user->user_id}}][]" required>
<option value="">Please Select</option>
@forelse($withdraw_reason as $reason)
<option value="{{$reason->id}}">{{$reason->name}}</option>
@empty
<option>No Data</option>
@endforelse
</select>