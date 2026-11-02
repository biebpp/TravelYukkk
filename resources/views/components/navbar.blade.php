<div class="p-8 pr-12 text-xl w-full flex items-center">
    <a href="/">
        <img src="{{ asset('images/WLogo_nocut.svg') }}" alt="Logo" class="h-12 w-auto">
    </a>
    <div class="w-full flex gap-8 justify-center">
        <a href="/"
            class="cursor-pointer hover:text-ocean-2 transition {{ request()->routeIs('index') ? 'text-summer-2 font-bold' : '' }}">Home</a>
        <a href="{{ route('packages') }}"
            class="cursor-pointer hover:text-ocean-2 transition {{ request()->routeIs('packages') ? 'text-summer-2 font-bold' : '' }}">Packages</a>
        <a href="{{ route('tours') }}"
            class="cursor-pointer hover:text-ocean-2 transition {{ request()->routeIs('tours*') ? 'text-summer-2 font-bold' : '' }}">Tours</a>
        <a href="#" class="cursor-pointer hover:text-ocean-2 transition">Contact</a>
    </div>
    <div class="flex justify-end">
        @auth
            <a href="{{ route('dashboard') }}" class="">
                Dashboard
            </a>
        @else
            <div class="flex flex-row gap-4">
                <a href="{{ route('login') }}" class="">
                    Login
                </a>
                <a href="{{ route('register') }}" class="">
                    Register
                </a>
            </div>
        @endauth
    </div>
</div>