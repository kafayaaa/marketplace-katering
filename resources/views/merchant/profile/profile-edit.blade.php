<x-merchant-layout>
    <div class="w-full">
        @if ($errors->any())
            <div class="absolute top-10 bg-red-100 text-red-700 p-3 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="w-full flex justify-between items-center">
            <h2 class="text-3xl font-bold">Profile Edit</h2>
        </div>
        <form class="mt-5 flex flex-col gap-3" action="{{ route('merchantProfileUpdate') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div>
                <label for="name">Nama:</label>
                <input type="text" name="name" value="{{ $merchant->name }}">
            </div>
            <div>
                <label for="email">Email:</label>
                <input type="email" name="email" value="{{ $merchant->email }}">
            </div>
            <div>
                <label for="address">Alamat:</label>
                <input type="text" name="address" value="{{ $merchant->address }}">
            </div>
            <div>
                <label for="phone">No Telepon:</label>
                <input type="text" name="phone" value="{{ $merchant->phone }}">
            </div>
            <div>
                <label for="bio">Bio:</label>
                <textarea name="bio">
                    {{ $merchant->bio }}
                </textarea>
            </div>
            <div>
                <label for="image">Logo:</label>
                <input type="file" name="image" value="{{ $merchant->image }}">
            </div>
            <button type="submit" class="w-full mt-4 py-2 bg-amber-800 text-zinc-50 rounded">Simpan</button>
        </form>
    </div>
</x-merchant-layout>
