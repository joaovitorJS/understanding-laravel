@extends('layout')

@section('content')
    <div class="flex flex-col items-center gap-12 md:col-span-4">

        <div class="w-full max-w-xl space-y-8 rounded-2xl bg-white p-8 shadow-lg">

            <!-- Título -->
            <div class="space-y-2 text-center">
                <h2 class="text-4xl font-extrabold tracking-tight text-gray-800">
                    Profile: {{ auth()->user()->fullName }}
                </h2>
                <p class="text-sm text-gray-500">
                    Atualize suas informações públicas
                </p>
                <div class="mx-auto h-1 w-16 rounded-full bg-indigo-600"></div>
            </div>

            <!-- Mensagem de sucesso (exemplo visual) -->
            @session('success-profile')
                <div class="rounded-lg bg-green-600 p-3 text-center text-sm text-white">
                    {{ $value }}
                </div>
            @endsession

            <!-- Formulário -->
            <form
                class="space-y-6"
                method="post"
                action="{{ route($isUpdate ? 'profile.update' : 'profile.store', $isUpdate ? $profile->id : []) }}"
            >

                @csrf
                @if ($isUpdate)
                    @method('PUT')
                @endif
                <!-- Linkedin -->
                <div>
                    <label class="mb-1 block text-sm font-semibold text-gray-700">
                        LinkedIn
                    </label>

                    <!-- Mensagem de erro (exemplo visual) -->
                    @error('linkedin')
                        <p class="mb-1 text-sm italic text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                    <input
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        type="text"
                        name="linkedin"
                        placeholder="https://linkedin.com/in/seu-perfil"
                        value="{{ old('linkedin') ?? $profile?->linkedin }}"
                    >
                </div>

                <!-- Bio -->
                <div>
                    <label class="mb-1 block text-sm font-semibold text-gray-700">
                        Bio
                    </label>

                    <!-- Mensagem de erro (exemplo visual) -->
                    @error('bio')
                        <p class="mb-1 text-sm italic text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                    <textarea
                        class="w-full resize-none rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        rows="6"
                        name="bio"
                        placeholder="Conte um pouco sobre você..."
                    >{{ old('bio') ?? $profile?->bio }}</textarea>
                </div>

                <!-- Botão -->
                <div class="pt-4">
                    <button
                        class="w-full cursor-pointer rounded-lg bg-indigo-600 py-3 font-semibold text-white shadow-md transition-all duration-200 hover:bg-indigo-700"
                        type="submit"
                    >
                        {{ $isUpdate ? 'Update Profile' : 'Save Profile' }}
                    </button>
                </div>

            </form>

        </div>

        <a id="form-avatar" href=""></a>
        <div class="w-full max-w-xl space-y-8 rounded-2xl bg-white p-8 shadow-lg">
            @if ($isUpdate)
                @session('success-avatar')
                    <div class="rounded-lg bg-green-600 p-3 text-center text-sm text-white">
                        {{ $value }}
                    </div>
                @endsession
                <form
                    class="space-y-6"
                    action="{{ route('profile.avatar', $profile->id) . '#form-avatar' }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf
                    @method('PUT')

                    <!-- Título -->
                    <div class="space-y-2 text-center">
                        <h2 class="text-3xl font-extrabold tracking-tight text-gray-800">
                            Foto de Perfil
                        </h2>

                        <p class="text-sm text-gray-500">
                            Atualize sua imagem pública
                        </p>

                        <div class="mx-auto h-1 w-16 rounded-full bg-indigo-600"></div>
                    </div>

                    {{-- Erro --}}
                    @error('avatar')
                        <p class="text-center text-sm italic text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                    <!-- Upload -->
                    <div class="flex flex-col items-center gap-4">
                        <!-- Input -->
                        <label class="cursor-pointer">
                            <span class="inline-block rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow transition hover:bg-indigo-700">
                                Escolher imagem
                            </span>

                            <input
                                class="hidden"
                                type="file"
                                name="avatar"
                                accept="image/*"
                            >
                        </label>

                        <p class="text-xs text-gray-400">
                            PNG, JPG ou WEBP (máx. 2MB)
                        </p>
                    </div>

                    <!-- Botão -->
                    <div class="pt-4">
                        <button
                            class="w-full cursor-pointer rounded-lg bg-indigo-600 py-3 font-semibold text-white shadow-md transition-all duration-200 hover:bg-indigo-700"
                            type="submit"
                        >
                            Atualizar Foto
                        </button>
                    </div>

                </form>
            @else
                <div class="rounded border-gray-500 bg-gray-300 p-2 text-center">
                    📷 Por favor atualize seu perfil para adicionar uma foto.
                </div>
            @endif
        </div>

    </div>
@endsection
