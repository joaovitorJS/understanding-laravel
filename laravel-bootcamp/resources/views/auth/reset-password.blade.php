@extends('layout')

@section('content')
    <div class="flex items-center justify-center md:col-span-3">
        <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg">
            <h1 class="mb-6 text-center text-3xl font-bold">Alterar sua senha</h1>

            @if ($errors->has('error'))
                <div class="mb-3 rounded bg-red-600 p-2 text-center text-white">{{ $errors->first('error') }}</div>
            @endif

            <form
                class="space-y-5"
                method="POST"
                action="{{ route('forgot-password.update') }}"
            >
                @csrf
                @method('PUT')
                <input
                    type="hidden"
                    name="token"
                    value="{{ $token }}"
                >
                <div>
                    <label class="mb-1 block text-sm font-medium" for="email">E-mail</label>
                    <input
                        class="w-full rounded-lg border p-3 focus:ring-2 focus:ring-indigo-500"
                        id="email"
                        name="email"
                        type="text"
                        value="{{ old('email') }}"
                        autofocus
                        placeholder="seu@email.com"
                    >
                    @error('email')
                        <p class="mt-1 text-sm italic text-red-500">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Senha -->
                <div class="mb-1">
                    <label class="mb-1 block text-sm font-medium" for="password">Senha</label>
                    <input
                        class="w-full rounded-lg border p-3 focus:ring-2 focus:ring-indigo-500"
                        id="password"
                        name="password"
                        type="password"
                        placeholder="••••••••"
                    >
                    @error('password')
                        <p class="mt-1 text-sm italic text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-1">
                    <label class="mb-1 block text-sm font-medium" for="password">Confirme a Senha</label>
                    <input
                        class="w-full rounded-lg border p-3 focus:ring-2 focus:ring-indigo-500"
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        placeholder="••••••••"
                    >
                    @error('password_confirmation')
                        <p class="mt-1 text-sm italic text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Botão -->
                <button class="mt-1 w-full cursor-pointer rounded-lg bg-indigo-600 py-3 font-semibold text-white transition-colors hover:bg-indigo-700"
                    type="submit"
                >
                    Resetar senha
                </button>
            </form>

        </div>
    </div>
@endsection
