<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="/">
                        <span class="text-xl font-black text-orange-600">TUNISIAN EATS 🇹🇳</span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    @auth
        @if(Auth::user()->is_admin)
            <x-nav-link :href="route('admin.products')" :active="request()->routeIs('admin.products')" class="text-blue-600">
                {{ __('Gestion Produits') }}
            </x-nav-link>

            <x-nav-link :href="route('admin.orders')" :active="request()->routeIs('admin.orders')" class="text-green-600">
                {{ __('Voir Commandes') }}
            </x-nav-link>
        @else
            <x-nav-link :href="route('catalogue')" :active="request()->routeIs('catalogue')">
                {{ __('Notre Menu') }}
            </x-nav-link>
            <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.index')">
                {{ __('Mes commandes') }}
            </x-nav-link>
        @endif
    @else
        <x-nav-link :href="route('catalogue')" :active="request()->routeIs('catalogue')">
            {{ __('Notre Menu') }}
        </x-nav-link>
    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ml-6 space-x-6">
                
                <a href="{{ route('cart.index') }}" class="relative p-2 text-gray-500 hover:text-orange-600 transition">
                    <span class="text-2xl">🛒</span>
                    @if(session('cart') && count(session('cart')) > 0)
                        <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full border-2 border-white">
                            {{ count(session('cart')) }}
                        </span>
                    @endif
                </a>

                @auth
                    <div class="flex items-center space-x-6">
        <span class="text-sm font-medium text-gray-500">
            Connecté en tant que : <span class="text-orange-600 font-bold">{{ Auth::user()->name }}</span>
        </span>

        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-bold flex items-center">
                 Déconnexion
            </button>
        </form>
    </div>
                @else
                    <div class="space-x-4">
                        <a href="{{ route('login') }}" class="text-sm font-bold text-gray-500 hover:text-orange-600">Connexion</a>
                        <a href="{{ route('register') }}" class="bg-orange-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-orange-700 transition">S'inscrire</a>
                    </div>
                @endauth
            </div>

            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>