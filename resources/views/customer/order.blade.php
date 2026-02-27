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
        <div class="pt-20 grid grid-cols-4 w-full max-w-11/12 md:max-w-7xl mx-auto">
            @foreach ($orders as $order)
            <div>
                <img src="{{ asset('images/menus/' . $order->menu->image) }}" alt="" class="w-40 h-40">
                <h1>{{ $order->menu->name }}</h1>
                <p>Rp {{ $order->menu->price }}</p>
                <p>Jumlah: {{ $order->quantity }}</p>
                <p>Total: Rp {{ $order->menu->price * $order->quantity }}</p>
            </div>
            @endforeach
        </div>
</x-main-layout>
