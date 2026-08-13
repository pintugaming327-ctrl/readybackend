<ul>
    @forelse($courses as $course)
        <li>
            {{ $loop->iteration }}. {{ $course->course_name }}-<strong>({{$course->platform}})</strong>
        </li>
    @empty
        <li>No courses</li>
    @endforelse
</ul>
