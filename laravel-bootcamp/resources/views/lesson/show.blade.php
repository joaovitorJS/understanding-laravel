@extends('layout')

@section('fullwidth')
    <div class="w-full bg-black">
        <div class="mx-auto aspect-video max-w-screen-2xl">
            <iframe
                class="h-full w-full"
                src="https://www.youtube.com/embed/rqtZ0EmciJ8?si=AQgOSlbeJHR_fPUP"
                title="Aula"
                frameborder="0"
                allowfullscreen
            ></iframe>
        </div>
    </div>

    <!-- Navegação de aulas -->
    <div class="w-full border-b border-t bg-white">
        <div class="mx-auto flex max-w-screen-2xl items-center justify-between px-4 py-4">
            <x-navigate-between-lessons
                id="previous"
                :course="$course"
                :action="$previous"
            />
            <x-navigate-between-lessons
                id="next"
                :course="$course"
                :action="$next"
            />
        </div>
    </div>
@endsection

@section('content')
    <div class="space-y-6 md:col-span-3">
        <div class="rounded-2xl bg-white p-6 shadow">
            <h1 class="mb-2 text-2xl font-semibold">Aula: {{ $lesson->title }}</h1>
            <p class="text-gray-700">
                {{ $lesson->description }}
            </p>
        </div>

        <!-- Comentários -->
        <a id="comment" href=""></a>
        <div class="rounded-2xl bg-white p-6 shadow">
            <h2 class="mb-4 text-lg font-semibold">Comentários ({{ $lesson->comments->count() }})</h2>

            <!-- Formulário -->
            @if ($canComment)
                <x-modal-reply />
                @error('comment')
                    <div class="mb-3 rounded bg-red-600 p-2 text-center text-white">{{ $message }}</div>
                @enderror

                @session('success')
                    <div class="mb-3 rounded bg-green-600 p-2 text-center text-white">{{ $value }}</div>
                @endsession
                <form
                    class="mb-4"
                    method="POST"
                    action="{{ route('comment.store', $lesson) }}#comment"
                >
                    @csrf
                    <textarea
                        class="w-full rounded-lg border p-3"
                        name="comment"
                        rows="3"
                        placeholder="Deixe seu comentário..."
                    ></textarea>
                    <button class="mt-2 cursor-pointer rounded-lg bg-indigo-600 px-4 py-2 text-white" type="submit">
                        Enviar
                    </button>
                </form>
            @endif

            <!-- Lista de comentários -->
            @foreach ($lesson->comments as $comment)
                <div class="space-y-6">
                    <div class="border-b pb-4">
                        <p class="font-semibold">
                            {{ $comment->user->full_name }}
                            <small>{{ $comment->created_at->diffForHumans() }}</small>
                        </p>
                        <p class="mb-2 text-gray-600">{{ $comment->content }}</p>

                        {{-- Botão responder --}}
                        @if ($canComment)
                            <button
                                class="cursor-pointer text-sm text-indigo-600 hover:underline"
                                command="show-modal"
                                commandFor="dialog"
                                x-data="{}"
                                @click="$dispatch('modal-reply', {
                                    commentId: @js($comment->id),
                                    replyTo: @js($comment->user->full_name)
                                })"
                            >
                                Responder
                            </button>
                        @endif

                        {{-- Respostas --}}
                        @foreach ($comment->replies as $reply)
                            <div class="ml-6 mt-3 space-y-3 border-l border-gray-200 pl-4">
                                <div>
                                    <p class="text-sm font-semibold">
                                        {{ $reply->user->full_name }}
                                        <small>{{ $reply->created_at->diffForHumans() }}</small>
                                    </p>
                                    <p class="text-sm text-gray-600">{{ $reply->content }}</p>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Sidebar -->
    <aside>
        <div class="rounded-2xl bg-white p-6 shadow">
            <h3 class="mb-4 text-lg font-semibold">Aulas do Curso</h3>
            <x-course-lessons :course="$course" :current="$lesson" />
        </div>
    </aside>
@endsection
