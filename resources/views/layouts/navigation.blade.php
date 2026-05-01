<nav x-data="{ open: false }" class="fixed top-0 left-0 w-full z-50 bg-white border-b border-charcoal/5 shadow-sm transition-all duration-300">
    <!-- Main Content Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('accueil') }}" class="font-playfair text-charcoal font-black text-2xl tracking-tighter hover:opacity-80 transition-opacity">
                    K&B<span class="text-[10px] opacity-40 ml-1 font-outfit uppercase tracking-[0.3em]">Portfolio</span>
                </a>
            </div>

            <!-- Liens de Navigation (Centre) -->
            <div class="hidden md:flex flex-grow justify-center">
                <div class="flex items-center space-x-12">
                    <x-nav-link :href="route('accueil')" :active="request()->routeIs('accueil')" class="text-charcoal/60 hover:text-charcoal font-bold uppercase text-[10px] tracking-[0.3em] transition-all h-20 flex items-center">
                        {{ __('Accueil') }}
                    </x-nav-link>

                    <x-nav-link :href="route('apropos')" :active="request()->routeIs('apropos')" class="text-charcoal/60 hover:text-charcoal font-bold uppercase text-[10px] tracking-[0.3em] transition-all h-20 flex items-center">
                        {{ __('À Propos') }}
                    </x-nav-link>

                    <x-nav-link :href="route('projets.index')" :active="request()->routeIs('projets.*')" class="text-charcoal/60 hover:text-charcoal font-bold uppercase text-[10px] tracking-[0.3em] transition-all h-20 flex items-center">
                        {{ __('Projets') }}
                    </x-nav-link>

                    <x-nav-link :href="route('competences.index')" :active="request()->routeIs('competences.*')" class="text-charcoal/60 hover:text-charcoal font-bold uppercase text-[10px] tracking-[0.3em] transition-all h-20 flex items-center">
                        {{ __('Compétences') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Actions Admin / Login (Droite) -->
            <div class="hidden md:flex items-center justify-end gap-8">
                @auth
                    @can('est-admin')
                        <div class="flex items-center gap-6 mr-4">
                            <a href="{{ route('projets.ajouter') }}" class="text-[9px] font-black uppercase tracking-[0.2em] text-charcoal/50 hover:text-charcoal transition-colors border-b border-transparent hover:border-charcoal pb-1">
                                + Projet
                            </a>
                            <a href="{{ route('competences.ajouter') }}" class="text-[9px] font-black uppercase tracking-[0.2em] text-charcoal/50 hover:text-charcoal transition-colors border-b border-transparent hover:border-charcoal pb-1">
                                + Compétence
                            </a>
                        </div>
                    @endcan

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-4 py-2 border border-charcoal/5 text-[10px] font-bold uppercase tracking-widest rounded-full text-charcoal bg-premium hover:bg-white transition-all shadow-sm">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ms-2">
                                    <svg class="fill-current h-3 w-3 opacity-40" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')" class="text-[10px] font-bold uppercase tracking-widest">
                                {{ __('Profil') }}
                            </x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-[10px] font-bold uppercase tracking-widest">
                                    {{ __('Déconnexion') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-[10px] text-charcoal font-black uppercase tracking-widest hover:opacity-70 transition-opacity">Connexion</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="text-[10px] bg-charcoal text-white px-6 py-3 rounded-full font-black uppercase tracking-widest hover:scale-105 transition-transform shadow-md">S'inscrire</a>
                    @endif
                @endauth
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="-me-2 flex items-center md:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-full text-charcoal hover:bg-premium focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden bg-white border-t border-charcoal/5">
        <div class="px-4 pt-2 pb-6 space-y-2">
            <x-responsive-nav-link :href="route('accueil')" :active="request()->routeIs('accueil')">
                {{ __('Accueil') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('apropos')" :active="request()->routeIs('apropos')">
                {{ __('À Propos') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('projets.index')" :active="request()->routeIs('projets.*')">
                {{ __('Projets') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('competences.index')" :active="request()->routeIs('competences.*')">
                {{ __('Compétences') }}
            </x-responsive-nav-link>
            
            @auth
                <div class="pt-4 mt-4 border-t border-charcoal/5 font-black text-charcoal text-[10px] uppercase tracking-widest px-4 flex flex-col gap-2">
                    <div class="flex justify-between items-center mb-2">
                        <span>{{ Auth::user()->name }}</span>
                        @can('est-admin')
                            <span class="bg-indigo-600 text-[8px] text-white px-2 py-1 rounded-full">ADMIN</span>
                        @endcan
                    </div>
                </div>

                @can('est-admin')
                    <div class="px-4 py-2 space-y-2">
                        <x-responsive-nav-link :href="route('projets.ajouter')" :active="request()->routeIs('projets.ajouter')" class="text-indigo-600 font-black">
                            + Ajouter un Projet
                        </x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('competences.ajouter')" :active="request()->routeIs('competences.ajouter')" class="text-indigo-600 font-black">
                            + Ajouter une Compétence
                        </x-responsive-nav-link>
                    </div>
                @endcan

                <x-responsive-nav-link :href="route('profile.edit')" class="mt-2">
                    {{ __('Profil') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-rose-600">
                        {{ __('Déconnexion') }}
                    </x-responsive-nav-link>
                </form>
            @endauth
        </div>
    </div>
</nav>
