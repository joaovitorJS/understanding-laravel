@if (auth()->user()->profile?->avatar)
    <img
        class="h-8 w-8 rounded-full border border-gray-300 object-cover"
        src="{{ Storage::url(auth()->user()->profile->avatar) }}"
        alt="{{ auth()->user()->first_name }}"
    />
@else
    <div class="{{ auth()->user()->avatar_color }} flex h-10 w-10 items-center justify-center rounded-full font-semibold text-white">
        {{ auth()->user()->initials }}
    </div>
@endif
