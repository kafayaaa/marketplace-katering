<x-auth-layout>
    <h2 class="text-2xl font-bold">Merchant Register</h2>
    <form action={{ route('merchantRegistration') }} method="POST" class="space-y-5">
        @csrf
        <div class="flex flex-col gap-2">
            <label for="name">Nama</label>
            <input type="text" name="name" id="name" class="p-2 rounded border border-zinc-300">
             @error('name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        <div class="flex flex-col gap-2">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="p-2 rounded border border-zinc-300">
             @error('email')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        <div class="flex flex-col gap-2">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" class="p-2 rounded border border-zinc-300">
            @error('password')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>
        <button type="submit" class="w-full mt-4 py-2 bg-amber-800 text-zinc-50 rounded">Register</button>
    </form>
    <p>Sudah punya akun? <a href="/merchant-login" class="text-amber-800">Login</a></p>
</x-auth-layout>
