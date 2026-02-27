<x-merchant-layout>
    <div class="w-full">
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
        <div class="w-full flex justify-between items-center">
            <h2 class="text-3xl font-bold">Profile</h2>
            <a href="/merchant-profile-edit">Edit</a>
        </div>
        <div class="mt-5">
            <p>Nama: {{ $merchant->name }}</p>
            <p>Email: {{ $merchant->email }}</p>
            <p>Alamat: {{ $merchant->address }}</p>
            <p>No Telepon: {{ $merchant->phone_number }}</p>
            <p>Bio: {{ $merchant->bio }}</p>
            <p>Logo: {{ $merchant->image }}</p>
        </div>
    </div>
</x-merchant-layout>
