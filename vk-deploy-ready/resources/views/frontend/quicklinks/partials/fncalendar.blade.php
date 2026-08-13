@if($coursesVidyakosh->isNotEmpty() || $coursesiGot->isNotEmpty())
    <div class="course">
        @if($coursesVidyakosh->isNotEmpty())
            <h4 style="font-size: 16px;"><strong>Vidyakosh :-</strong></h4>
            <ul>
                
                @foreach ($coursesVidyakosh as $index => $val)
            
                       <li>{{ $index + 1 }}. <a href="{{ route('courses.show', $val->slug) }}" target="_balnk"> {{ $val->title }}</a></li>
                @endforeach
            </ul>            
        @endif
        @if($coursesiGot->isNotEmpty())
            <h4 style="font-size: 16px;"><strong>iGOT Karmayogi :-</strong></h4>
            <ul>
                @foreach ($coursesiGot as $index => $valigot)
                    <li>{{ $index + 1 }}. {{ $valigot->course_name }} <strong style="font-size: 13px;">By {{ $valigot->course_provider }}</strong></li>
                @endforeach
            </ul>
        @endif
    </div>
@endif
