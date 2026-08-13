
<a data-method="delete" data-trans-button-cancel="Cancel"
   data-trans-button-confirm="Delete" data-trans-title="<?php (isset($title)) ? print_r("Are you sure you want to delete $title?") : print_r("Are you sure you want to delete?")?>"  
   text="{{ isset($title) ? $title . ' Are you sure?' : '' }}"
   <?php (isset($html)) ? print_r('data-trans-html="'.$html.'"') : print_r("")?>
   class="btn btn-xs btn-danger text-white mb-1" style="cursor:pointer;"
   onclick="$(this).find('form').submit();">
   <i class="fa fa-trash"
   data-toggle="tooltip"
   data-placement="top" title=""
   data-original-title="Delete"></i>
   <form action="{{$route}}"
   method="get" name="delete_item" style="display:none">
   @csrf
   {{method_field('DELETE')}}
</form>
</a>
