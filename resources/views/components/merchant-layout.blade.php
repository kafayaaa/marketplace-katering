<x-main-layout>
    <div class="w-full flex">
        <x-merchant-sidebar>
            <form action="{{ route('merchantLogout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </x-merchant-sidebar>
        <div class="w-full p-5">
            {{ $slot }}
        </div>
</x-main-layout>
