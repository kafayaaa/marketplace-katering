<x-auth-layout>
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
    <h2 class="text-2xl font-bold">Customer Register</h2>
    <form action={{ route('customerRegistration') }} method="POST" class="space-y-5">
        @csrf
        <div class="flex flex-col gap-2">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" class="p-2 rounded border border-zinc-300">
             @error('username')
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
    <p>Sudah punya akun? <a href="/customer-login" class="text-amber-800">Login</a></p>
</x-auth-layout>
