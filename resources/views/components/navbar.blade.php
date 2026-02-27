<nav class="absolute top-0 w-full py-5 bg-zinc-50 shadow">
    <div class="w-full max-w-11/12 md:max-w-7xl mx-auto flex justify-between">

        <div class="">
            <h3 class="text-xl font-bold">Marketplace Katering</h3>
        </div>
        <div class="space-x-3 flex gap-5">
            @auth('customer')
                <a href="/customer-orders">Orders</a>
                <a href="/customer-profile">Profile</a>
                <form action="{{ route('customerLogout') }}" method="POST">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                @guest('merchant')
                    <a href="/merchant-login" class="px-4 py-2 bg-amber-800 text-zinc-50">Login Merchant</a>
                    <a href="/customer-login" class="px-4 py-2 bg-amber-800 text-zinc-50">Login Customer</a>
                @else
                    <a href="/merchant/dashboard">Merchant Dashboard</a>
                @endguest
            @endauth
        </div>
    </div>
</nav>
