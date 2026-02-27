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
        <form class="w-full max-w-11/12 md:max-w-7xl mx-auto pt-20 min-h-screen flex flex-col" action={{ route('customerOrderStore', $menu->id) }} method="POST">
            @csrf
            <input type="hidden" name="merchant_id" value="{{ $menu->merchant_id }}">
            <img src="{{ asset('images/menus/' . $menu->image) }}" alt="" class="w-40 h-40">
            <h1>{{ $menu->name }}</h1>
            <p>{{ $menu->description }}</p>
            <p>{{ $menu->price }}</p>
            <div>
                <label for="quantity">Jumlah</label>
                <input type="number" name="quantity" id="quantity" step="1" min="1" class="border">
            </div>
            <button type="submit">Pesan</button>
        </form>
</x-main-layout>
