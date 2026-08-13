<footer class="app-footer">
        <div class="d-block w-100 text-center"><strong>@lang('labels.general.copyright') &copy; {{ date('Y') }} </strong> @lang('strings.backend.general.all_rights_reserved') </div>

</footer>
<script>
  $(document).ready(function(){
    Echo.private('presence').listen('SendMaintainanceNotification', (e) => {
      swal('Warning',e.message,'warning');
    });

     // Start jQuery Version Hidden 
     Object.defineProperty(jQuery.fn, 'jquery', {
          value: '',
          writable: false,
          enumerable: false
        });
        // End jQuery Version Hidden
  });
</script>


  