<x-app-layout>
    <div class="pb-32">
        <!-- Header Immersif -->
        <div class="px-4 mt-8">
            <div class="relative h-[60vh] overflow-hidden bg-charcoal rounded-[48px] shadow-2xl" style="border-radius: 48px;">
            @if($projet->image)
                <img src="{{ asset('storage/' . $projet->image) }}" alt="{{ $projet->libelle }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center opacity-20">
                    <span class="font-playfair text-[20vw] text-premium italic">{{ substr($projet->libelle, 0, 1) }}</span>
                </div>
            @endif
            
            <div class="absolute inset-0 flex items-center justify-center text-center px-4">
                <div class="max-w-4xl">
                    <p class="font-outfit text-xs uppercase tracking-[0.5em] text-premium/60 mb-8 italic">Étude de Cas</p>
                    <h1 class="font-playfair text-5xl md:text-8xl text-premium leading-tight">{{ $projet->libelle }}</h1>
                </div>
            </div>
            
            <a href="{{ route('projets.index') }}" class="absolute bottom-12 left-1/2 -translate-x-1/2 font-outfit text-[10px] text-premium uppercase tracking-[0.4em] border-b border-premium/30 pb-2 hover:border-premium transition-colors">
                RETOUR AUX PROJETS
            </a>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-24">
            <div class="flex flex-col lg:flex-row gap-24 items-start">
                
                <!-- Description Principal -->
                <div class="lg:w-2/3">
                    <p class="font-outfit text-xs uppercase tracking-[0.3em] text-gray-400 mb-8">Concept & Vision</p>
                    <div class="font-outfit text-xl text-gray-500 leading-relaxed space-y-8">
                        {!! nl2br(e($projet->description ?: 'Ce projet incarne notre recherche constante d\'équilibre entre innovation technique et élégance visuelle.')) !!}
                    </div>
                </div>

                <!-- Sidebar Info -->
                <div class="lg:w-1/3 w-full bg-white p-12 border border-gray-100 flex flex-col gap-12">
                    <div>
                        <p class="font-outfit text-[10px] uppercase tracking-widest text-gray-400 mb-4 italic">Statut du Projet</p>
                        <p class="font-playfair text-2xl text-charcoal italic">Excellence Déployée</p>
                    </div>

                    @if($projet->lien)
                        <div>
                            <p class="font-outfit text-[10px] uppercase tracking-widest text-gray-400 mb-6 italic">Lien Direct</p>
                            <a href="{{ $projet->lien }}" target="_blank" class="font-outfit text-xs font-bold bg-charcoal text-premium px-8 py-4 rounded-full inline-block hover:scale-105 transition-transform duration-300 uppercase tracking-widest">
                                EXPLORER LE SITE
                            </a>
                        </div>
                    @endif

                    @can('est-admin')
                        <div class="pt-12 border-t border-gray-100 flex flex-col gap-4">
                            <a href="{{ route('projets.modifier', $projet) }}" class="font-outfit text-[10px] font-bold uppercase tracking-widest text-amber-600 hover:text-amber-800">Mettre à jour</a>
                            <form action="{{ route('projets.supprimer', $projet) }}" method="POST" onsubmit="return confirm('Archiver ce projet ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-outfit text-[10px] font-bold uppercase tracking-widest text-rose-600 hover:text-rose-800">Retirer du portfolio</button>
                            </form>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
