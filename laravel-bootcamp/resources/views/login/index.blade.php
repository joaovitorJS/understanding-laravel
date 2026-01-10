@extends('layout')

@section('content')
    <div class="flex items-center justify-center md:col-span-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg">
            @guest

                <h1 class="mb-6 text-center text-3xl font-bold">Entrar na sua conta</h1>

                @if ($errors->has('error'))
                    <div class="mb-2 rounded bg-red-600 p-2 text-center text-sm italic text-white">
                        {{ $errors->first('error') }}
                    </div>
                @endif

                <form
                    class="space-y-5"
                    method="POST"
                    action="{{ route('login.store') }}"
                >
                    @csrf

                    <!-- E-mail -->
                    <div class="mb-2">
                        <label
                            class="mb-1 block text-sm font-medium"
                            for="email"
                            value="{{ old('email') }}"
                        >
                            E-mail
                        </label>
                        <input
                            class="w-full rounded-lg border p-3 focus:ring-2 focus:ring-indigo-500"
                            id="email"
                            name="email"
                            type="email"
                            autofocus
                            placeholder="seu@email.com"
                        >

                        @error('email')
                            <span class="text-center italic text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Senha -->
                    <div class="mb-2">
                        <label class="mb-1 block text-sm font-medium" for="password">Senha</label>
                        <input
                            class="w-full rounded-lg border p-3 focus:ring-2 focus:ring-indigo-500"
                            id="password"
                            name="password"
                            type="password"
                            placeholder="••••••••"
                        >
                        @error('password')
                            <span class="text-center italic text-red-600">{{ $message }}</span>
                        @enderror
                    </div>
                    >

                    <!-- Lembrar login -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center space-x-2">
                            <input
                                class="rounded text-indigo-600"
                                type="checkbox"
                                name="remember"
                            >
                            <span class="text-sm text-gray-600">Lembrar-me</span>
                        </label>
                        <a class="text-sm text-indigo-600 hover:underline" href="{{ route('forgot-password.index') }}">
                            Esqueci minha senha
                        </a>
                    </div>

                    <!-- Botão -->
                    <button class="mt-1 w-full cursor-pointer rounded-lg bg-indigo-600 py-3 font-semibold text-white transition-colors hover:bg-indigo-700"
                        type="submit"
                    >
                        Entrar
                    </button>
                </form>

                <!-- Cadastro -->
                <p class="mt-6 text-center text-sm text-gray-600">
                    Ainda não tem conta?
                    <a class="font-medium text-indigo-600 hover:underline" href="{{ route('user.create') }}">
                        Cadastre-se
                    </a>
                </p>
            @else
                <div class="rounded bg-green-600 p-2 text-center text-sm text-white">
                    Você está logado!
                </div>
            @endguest
        </div>
    </div>
@endsection
