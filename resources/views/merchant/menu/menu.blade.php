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
        <div class="w-full flex justify-between items-center mb-5">
            <h2 class="text-3xl font-bold">Menu</h2>
            <a href="/merchant-menu-create" class="py-2 px-4 bg-amber-500 rounded-full text-white text-xl">+</a>
        </div>
       <table>
            <tr>
                <th>No.</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
            @foreach ($menus as $menu)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $menu->name }}</td>
                    <td>{{ $menu->description }}</td>
                    <td>{{ $menu->price }}</td>
                    <td>
                        <img src="{{ asset('images/menus/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-20">
                    </td>
                    <td>
                        <a href="merchant-menu-edit/{{ $menu->id }}">Edit</a>
                        <form action="{{ route('merchantMenuDelete', $menu->id) }}" method="POST">
                            @csrf
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
       </table>
    </div>
</x-merchant-layout>
