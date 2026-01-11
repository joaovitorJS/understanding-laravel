@props(['action', 'course', 'id'])

@if ($action)
    <a href="{{ route('lesson.show', [$course, $action]) }}" @class([
        'rounded-lg px-4 py-2 transition',
        'hover:bg-gray-300 text-gray-800 bg-gray-200' => $id === 'previous',
        'hover:bg-blue-700 text-white bg-blue-600' => $id === 'next',
    ])>
        @if ($id === 'previous')
            <span>&larr;</span>
        @endif
        Aula: {{ Str::limit($action->title, 15) }}
        @if ($id === 'next')
            <span>&rarr;</span>
        @endif
    </a>
@else
    <span></span>
@endif
