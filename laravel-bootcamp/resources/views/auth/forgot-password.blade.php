@extends('layout')

@section('fullwidth')
    <div class="mx-auto mt-10 max-w-3xl rounded-xl bg-white p-6 shadow-lg">

        <h1 class="mb-6 text-center text-2xl font-bold text-indigo-600">
            Recuperar Senha
        </h1>

        <p class="mb-8 text-center text-gray-600">
            Informe seu e-mail para receber o link de redefinição da senha.
        </p>

        @session('sent')
            <div class="mb-3 rounded bg-green-600 p-2 text-center text-white">{{ $value }}</div>
        @endsession

        @if ($errors->has('error'))
            <div class="mb-3 rounded bg-red-600 p-2 text-center text-white">{{ $errors->first('error') }}</div>
        @endif

        <form
            class="space-y-6"
            action="{{ route('forgot-password.store') }}"
            method="POST"
        >
            @csrf

            <div>
                <label class="mb-1 block font-semibold" for="email">E-mail</label>
                <input
                    class="w-full rounded-lg border p-3 focus:ring focus:ring-indigo-300"
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="seuemail@exemplo.com"
                >
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button class="w-full cursor-pointer rounded-lg bg-indigo-600 p-3 font-semibold text-white transition hover:bg-indigo-700" type="submit">
                Enviar Link de Recuperação
            </button>
        </form>

    </div>
@endsection
