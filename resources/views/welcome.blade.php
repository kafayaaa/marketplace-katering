<x-main-layout>
    @include('components.navbar')
     @if (session('success'))
        <div class="absolute top-10 left-1/2 -translate-x-1/2 p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="absolute top-10 left-1/2 -translate-x-1/2 p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200">
            {{ session('error') }}
        </div>
    @endif
    <header class="w-full max-w-11/12 md:max-w-7xl mx-auto h-screen flex items-center justify-center">
        <h1 class="text-5xl font-extrabold">Marketplace Katering</h1>
    </header>
    <section class="w-full max-w-11/12 md:max-w-7xl mx-auto h-screen space-y-5">
        <h2>Katering</h2>
        <div class="grid grid-cols-4 gap-5">
            @foreach ($menus as $menu)
                <a href="menu-detail/{{ $menu->id }}">
                    <img src="{{ asset('images/menus/' . $menu->image) }}" alt="" class="h-30 w-30">
                    <h3>{{ $menu->name }}</h3>
                    <p>{{ $menu->description }}</p>
                    <p>{{ $menu->price }}</p>
                </a>
            @endforeach
        </div>
    </section>
</x-main-layout>
