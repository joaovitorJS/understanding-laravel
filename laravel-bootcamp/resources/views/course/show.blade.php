@extends('layout')

@section('content')
    <div class="grid w-full gap-8 md:col-span-4 md:grid-cols-4">
        <!-- Coluna de aulas -->
        <aside class="order-2 md:order-1 md:col-span-2">
            <div class="rounded-2xl bg-white p-6 shadow">
                <h3 class="mb-4 text-lg font-semibold">Aulas do Curso</h3>
                <ul class="space-y-3 text-gray-700">
                    @foreach ($course->lessons as $key => $lesson)
                        <li class="flex items-center justify-between">
                            <a class="flex items-center gap-2 hover:text-indigo-600" href="{{ route('lesson.show', [$course, $lesson]) }}">
                                <span class="text-sm">{{ $key + 1 }}.</span> {{ $lesson->title }}
                            </a>
                            <span>{{ $lesson->duration }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>

        <!-- Card principal do curso -->
        <div class="order-1 md:order-2 md:col-span-2">
            <div class="overflow-hidden rounded-2xl bg-white shadow">
                <img
                    class="h-60 w-full object-cover"
                    src="{{ url($course->image) }}"
                    alt="{{ $course->title }}"
                >
                <div class="p-8">
                    <h1 class="mb-3 text-3xl font-bold text-gray-900">{{ $course->title }}</h1>
                    <p class="mb-6 leading-relaxed text-gray-700">
                        {{ $course->description }}
                    </p>

                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Acesso vitalício</p>
                            <p class="mt-1 text-3xl font-semibold text-green-600">{{ Number::currency($course->price, 'BRL') }}</p>
                        </div>
                        <a class="rounded-xl bg-indigo-600 px-6 py-3 font-semibold text-white transition hover:bg-indigo-700" href="{{ route('checkout.index') }}">
                            Comprar Curso
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
