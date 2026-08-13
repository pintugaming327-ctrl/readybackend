@if(!empty($speakerFeedback))
<table class=" table-bordered table-striped">  
    @forelse ($speakerFeedback as $feedback)
    <tr>
         
            <td class="text-center" >{{$loop->iteration}}</td>
            <td>{{$feedback->title}}</td>
               <td class="text-center" ><input type="radio" name="mark_{{$feedback->id}}" value="4"   class=""   {{(int)$feedback->mark == 4 ? 'checked' : ''}} disabled ></td>
               <td class="text-center"><input type="radio" name="mark_{{$feedback->id}}" value="3"  class=""  {{(int)$feedback->mark == 3 ? 'checked' : ''}} disabled ></td>
               <td class="text-center"><input type="radio" name="mark_{{$feedback->id}}" value="2"  class="" {{(int)$feedback->mark == 2 ? 'checked' : ''}}  disabled></td>
               <td class="text-center"><input type="radio" name="mark_{{$feedback->id}}" value="1"  class="" {{(int)$feedback->mark == 1 ? 'checked' : ''}}  disabled ></td>
              <tr>
            <td>
                {{-- <div class="d-flex pt-3 dynamicAddRemove" style="gap: 0.5rem"> --}}
                {{-- {{ $feedback->title}} - {{$feedback->mark}} --}}
                @empty
                    <td></td>
                {{-- </div> --}}
            </td>
        </tr>
    @endforelse
</table>
@endif

