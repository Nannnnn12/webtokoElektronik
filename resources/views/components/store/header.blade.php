<header class="w-full bg-transparent shadow-md absolute top-0 left-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <a href="#" class="flex items-center space-x-2">
                <span class="text-2xl font-bold text-orange-800">NanStore</span>
            </a>

            <nav class="hidden md:flex space-x-8">
                <a href="/homepage" class="text-gray-700 dark:text-gray-200 hover:text-orange-500">Home</a>
                <a href="#" class="text-gray-700 dark:text-gray-200 hover:text-orange-500">About</a>
                <a href="#" class="text-gray-700 dark:text-gray-200 hover:text-orange-500">Services</a>
                <a href="#" class="text-gray-700 dark:text-gray-200 hover:text-orange-500">Contact</a>
            </nav>
            <div class="flex items-center gap-5">
                <a href="/cart" class="hidden md:block">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                </a>

                <div class="hidden md:flex">
                    @guest
                        {{-- Kalau user belum login --}}
                        <a href="/login"
                            class="px-4 py-2 rounded-2xl bg-orange-500 text-white font-medium hover:bg-orange-600 transition">
                            Sign In
                        </a>
                    @endguest

                    @auth
                        {{-- Kalau user sudah login --}}
                        <div class="flex items-center space-x-3">
                            <span class="font-medium text-gray-800 dark:text-gray-100">
                                {{ Auth::user()->name }}
                            </span>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="px-4 py-2 rounded-2xl bg-gray-200 text-gray-700 font-medium hover:bg-gray-300 transition">
                                    Logout
                                </button>
                            </form>
                        </div>
                    @endauth
                </div>

            </div>

            <div class="md:hidden flex items-center gap-5">
                <a href="/cart">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                </a>
                <button id="menu-btn" class="focus:outline-none">
                    <svg class="w-6 h-6 text-gray-700 dark:text-gray-200" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-menu" class="hidden md:hidden bg-white dark:bg-gray-900 shadow-md">
        <nav class="px-4 py-4 flex flex-col space-y-3">
            <a href="/homepage" class="text-gray-700 dark:text-gray-200 hover:text-orange-500">Home</a>
            <a href="#" class="text-gray-700 dark:text-gray-200 hover:text-orange-500">About</a>
            <a href="#" class="text-gray-700 dark:text-gray-200 hover:text-orange-500">Services</a>
            <a href="#" class="text-gray-700 dark:text-gray-200 hover:text-orange-500">Contact</a>

            <a href="#"
                class="px-4 py-2 rounded-2xl bg-orange-500 text-white font-medium hover:bg-orange-600 transition text-center">
                Get Started
            </a>
        </nav>
    </div>
</header>

<script>
    const menuBtn = document.getElementById("menu-btn");
    const mobileMenu = document.getElementById("mobile-menu");

    menuBtn.addEventListener("click", () => {
        mobileMenu.classList.toggle("hidden");
    });
</script>
