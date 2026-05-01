<x-app-layout>
    <div class="pt-16 pb-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row justify-between items-end gap-8 mb-20 border-b border-charcoal/10 pb-12">
                <div>
                    <p class="font-outfit text-xs uppercase tracking-[0.5em] text-gray-400 mb-4 italic">Réalisations</p>
                    <h1 class="font-playfair text-5xl text-charcoal">Nos Projets</h1>
                </div>
                @can('est-admin')
                    <a href="{{ route('projets.ajouter') }}" class="font-outfit text-xs font-bold uppercase tracking-widest bg-charcoal text-premium px-8 py-4 rounded-full hover:scale-105 transition-transform duration-300">
                        + Nouveau Projet
                    </a>
                @endcan
            </div>

            @if(session('success'))
                <div class="mb-12 p-6 bg-green-50 text-green-800 font-outfit text-sm uppercase tracking-widest border-l-4 border-green-500">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-20">
                @forelse($projets as $projet)
                    <div class="group relative flex flex-col">
                        <div class="aspect-video overflow-hidden rounded-[40px] bg-gray-100 mb-8 transition-all duration-700 isolate border border-charcoal/5" style="border-radius: 40px;">
                            @if($projet->image)
                                <img src="{{ asset('storage/' . $projet->image) }}" alt="{{ $projet->libelle }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000 rounded-[40px]" style="border-radius: 40px;">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gray-200">
                                     <svg class="w-16 h-16 text-gray-300 italic font-playfair" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                            @endif
                            <a href="{{ route('projets.afficher', $projet) }}" class="absolute inset-0 z-10"></a>
                        </div>
                        
                        <div class="flex-grow">
                            <h3 class="font-playfair text-3xl text-charcoal mb-4">
                                <a href="{{ route('projets.afficher', $projet) }}">{{ $projet->libelle }}</a>
                            </h3>
                            
                            <p class="font-outfit text-gray-500 leading-relaxed mb-8 line-clamp-2 uppercase text-[10px] tracking-[0.2em]">
                                {{ $projet->description ?: 'Une réalisation digitale ambitieuse alliant esthétique et performance.' }}
                            </p>

                            <div class="flex items-center justify-between mt-auto">
                                <a href="{{ route('projets.afficher', $projet) }}" class="font-outfit text-[10px] font-bold uppercase tracking-[0.3em] text-charcoal border-b border-charcoal pb-1 transition-all hover:tracking-[0.5em]">
                                    DÉCOUVRIR LE PROJET
                                </a>

                                @can('est-admin')
                                    <div class="flex items-center gap-4">
                                        <a href="{{ route('projets.modifier', $projet) }}" class="font-outfit text-[10px] uppercase font-bold text-amber-600">Editer</a>
                                        <form action="{{ route('projets.supprimer', $projet) }}" method="POST" onsubmit="return confirm('Supprimer ce projet ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-outfit text-[10px] uppercase font-bold text-rose-600">Supprimer</button>
                                        </form>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 border-2 border-dashed border-gray-200 text-center">
                        <p class="font-playfair text-2xl text-gray-300 italic">De nouveaux horizons digitaux à venir...</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
