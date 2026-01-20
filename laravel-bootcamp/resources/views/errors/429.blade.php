@extends('layout')

@section('content')
    <div class="rounded-2xl bg-white p-8 text-center shadow md:col-span-4">

        <h1 class="text-9xl font-extrabold text-indigo-600">429</h1>

        <p class="mt-4 text-2xl font-semibold text-gray-700">
            Muitas Solicitações
        </p>

        <p class="mt-2 text-gray-500">
            Aguarde 1 minuto para tentar novamente
        </p>

        <a class="mt-8 inline-block rounded-xl bg-indigo-600 px-8 py-3 text-white shadow transition hover:bg-indigo-700" href="{{ route('home.index') }}">
            Voltar para a Home
        </a>

    </div>
@endsection
