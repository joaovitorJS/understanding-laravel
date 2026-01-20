@extends('layout')

@section('content')
    @foreach ($courses as $course)
        <div class="rounded-2xl bg-white p-4 shadow transition hover:shadow-lg">
            <img
                class="mb-4 rounded-xl"
                src="{{ $course->image }}"
                alt="{{ $course->slug }}"
            >
            <h2 class="mb-2 text-lg font-semibold">{{ $course->title }}</h2>
            <p class="mb-4 text-sm text-gray-600">
                {{ Str::limit($course->description, 60) }}
            </p>
            <div class="flex items-center justify-between">
                <span class="font-bold text-indigo-600">{{ Number::currency($course->price, 'BRL') }}</span>
                <a class="rounded-lg bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700" href="{{ route('course.show', $course->slug) }}">
                    Ver mais
                </a>
            </div>
        </div>
    @endforeach
@endsection
