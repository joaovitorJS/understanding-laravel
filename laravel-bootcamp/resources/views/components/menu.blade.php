<div class="mx-auto flex max-w-6xl items-center justify-between p-4">
    <h1 class="text-2xl font-bold text-indigo-600"><a href="{{ route('home.index') }}">Laravel Bootcamp</a></h1>
    <nav class="flex items-center space-x-6">
        <a class="hover:text-indigo-600" href="{{ route('home.index') }}">Home</a>
        <a class="hover:text-indigo-600" href="{{ route('courses.index') }}">Courses</a>
        <a class="hover:text-indigo-600" href="{{ route('contact.index') }}">Contact</a>
        <x-auth />
    </nav>
</div>
