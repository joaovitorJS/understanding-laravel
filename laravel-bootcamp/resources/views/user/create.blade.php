@extends('layout')

@section('content')
    <div class="flex items-center justify-center md:col-span-4">
        <div class="w-full max-w-2xl space-y-8 rounded-2xl bg-white p-8 shadow">

            {{-- Formulário de Cadastro do Usuário --}}
            <form
                class="space-y-4"
                action="{{ route('user.store') }}"
                method="POST"
            >
                @csrf
                <h2 class="border-b pb-2 text-center text-2xl font-semibold text-gray-800">
                    Create new user
                </h2>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="first_name">First Name</label>
                        <input
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:ring focus:ring-blue-200"
                            id="first_name"
                            type="text"
                            name="first_name"
                            value="{{ old('first_name') }}"
                            placeholder="Your Name"
                        >
                        @error('first_name')
                            <span class="text-sm italic text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700" for="last_name">Last Name</label>
                        <input
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:ring focus:ring-blue-200"
                            id="last_name"
                            type="text"
                            name="last_name"
                            value="{{ old('last_name') }}"
                            placeholder="Your LastName"
                        >
                        @error('last_name')
                            <span class="text-sm italic text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700" for="email">Email</label>
                    <input
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:ring focus:ring-blue-200"
                        id="email"
                        type="text"
                        name="email"
                        placeholder="Your email"
                        value="{{ old('email') }}"
                    >
                    @error('email')
                        <span class="text-sm italic text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700" for="password">Password</label>
                    <input
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:ring focus:ring-blue-200"
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Your password"
                    >
                    @error('password')
                        <span class="text-sm italic text-red-500">{{ $message }}</span>
                    @enderror
                </div>

                <button class="w-full cursor-pointer rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700" type="submit">
                    Create
                </button>
            </form>
        </div>
    </div>
@endsection
