@auth
    <div class="relative" x-data="{
        open: false
    }">
        <button class="flex cursor-pointer items-center space-x-2 focus:outline-none" @click="open = !open">
            {{-- Avatar --}}
            <x-avatar />

            {{-- Nome --}}
            <span class="text-sm font-medium text-gray-700">
                {{ auth()->user()->full_name }}
            </span>

            {{-- Ícone seta --}}
            <svg
                class="h-4 w-4 text-gray-500"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 20 20"
                fill="currentColor"
            >
                <path
                    fill-rule="evenodd"
                    d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.25a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z"
                    clip-rule="evenodd"
                />
            </svg>
        </button>

        {{-- Dropdown --}}
        <div
            class="absolute right-0 z-50 mt-2 flex w-48 flex-col rounded-lg border border-gray-200 bg-white py-2 shadow-lg"
            x-show="open"
            x-transition
            @click.away="open = false"
            x-cloak
        >
            <a class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" href="{{ route('profile.edit') }}">
                Perfil
            </a>
            <form
                class="flex flex-1"
                action="{{ route('login.destroy') }}"
                method="post"
            >
                @csrf
                @method('DELETE')
                <button
                    class="flex flex-1 px-4 py-2 text-sm text-red-700 hover:bg-gray-100"
                    href="{{ route('login.destroy') }}"
                    type="submtt"
                >
                    Logout
                </button>
            </form>
        </div>
    </div>
@else
    <a class="hover:text-indigo-600" href="{{ route('login.index') }}">Login</a>
@endauth
