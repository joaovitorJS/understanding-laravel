@extends('layout')

@section('content')
    <div class="flex items-center justify-center md:col-span-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg">
            <h1 class="mb-6 text-3xl font-bold">Entre em Contato</h1>
            <p class="mb-8 text-gray-600">
                Tem alguma dúvida, sugestão ou problema? Envie uma mensagem e entraremos em contato o mais breve possível.
            </p>

            @session('success')
                <p class="mb-4 rounded bg-green-600 p-2 text-center text-white">{{ $value }}</p>
            @endsession

            <form
                class="max-w-lg space-y-6"
                action="{{ route('contact.store') }}"
                method="POST"
            >
                @csrf
                <div>
                    <label class="mb-1 block text-sm font-medium">Your Name</label>
                    @error('name')
                        <p class="italic text-red-600">{{ $message }}</p>
                    @enderror
                    <input
                        class="w-full rounded-lg border p-3 focus:ring-2 focus:ring-indigo-500"
                        type="text"
                        value="{{ old('name') }}"
                        name="name"
                        placeholder="Your name"
                    >
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">E-mail</label>
                    @error('email')
                        <p class="italic text-red-600">{{ $message }}</p>
                    @enderror
                    <input
                        class="w-full rounded-lg border p-3 focus:ring-2 focus:ring-indigo-500"
                        type="text"
                        value="{{ old('email') }}"
                        name="email"
                        placeholder="your@email.com"
                    >
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium">Message</label>
                    @error('message')
                        <p class="italic text-red-600">{{ $message }}</p>
                    @enderror
                    <textarea
                        class="w-full rounded-lg border p-3 focus:ring-2 focus:ring-indigo-500"
                        rows="5"
                        name="message"
                        placeholder="Escreva sua mensagem aqui..."
                    >{{ old('message') }}</textarea>
                </div>

                <button class="cursor-pointer rounded-lg bg-indigo-600 px-6 py-3 font-semibold text-white hover:bg-indigo-700" type="submit">
                    Enviar mensagem
                </button>
            </form>
        </div>
    </div>
@endsection
