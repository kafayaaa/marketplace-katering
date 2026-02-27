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
            <h2 class="text-3xl font-bold">Edit Menu</h2>
        </div>
       <form class="space-y-3" action={{ route('merchantMenuUpdate', $menu->id) }} method="POST" enctype="multipart/form-data">
        @csrf
        <div>
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" class="p-2 border" value="{{ $menu->name }}">
        </div>
        <div>
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" class="p-2 border">
                {{ $menu->description }}
            </textarea>
        </div>
        <div>
            <label for="price">Harga</label>
            <input type="number" id="price" name="price" class="p-2 border" value="{{ $menu->price }}">
        </div>
        <div>
            <label for="image">Gambar</label>
            <input type="file" id="image" name="image" class="p-2 border" value="{{ $menu->image }}">
        </div>
        <button type="submit">Ubah</button>
       </form>
    </div>
</x-merchant-layout>
