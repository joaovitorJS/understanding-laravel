@props(['canAccess', 'course'])

@foreach ($course->lessons as $key => $lesson)
    @if ($canAccess || $lesson->free)
        <li class="flex items-center justify-between">
            <a class="flex items-center gap-2 hover:text-indigo-600" href="{{ route('lesson.show', [$course, $lesson]) }}">
                <span class="text-sm">{{ $key + 1 }}.</span> {{ $lesson->title }}
            </a>
            <span>{{ $lesson->duration }}</span>
        </li>
    @else
        <li class="flex items-center justify-between">
            <a class="flex items-center gap-2 hover:text-indigo-600" href="#">
                <span class="text-sm">🔒{{ $key + 1 }}.</span> {{ $lesson->title }}
            </a>
            <span>{{ $lesson->duration }}</span>
        </li>
    @endif
@endforeach
