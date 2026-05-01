<x-app-layout>
    <div class="pt-16 pb-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row justify-between items-end gap-8 mb-20 border-b border-charcoal/10 pb-12">
                <div>
                    <p class="font-outfit text-xs uppercase tracking-[0.5em] text-gray-400 mb-4 italic">Savoir-faire</p>
                    <h1 class="font-playfair text-5xl text-charcoal">Nos Compétences</h1>
                </div>
                @can('est-admin')
                    <a href="{{ route('competences.ajouter') }}" class="font-outfit text-xs font-bold uppercase tracking-widest bg-charcoal text-premium px-8 py-4 rounded-full hover:scale-105 transition-transform duration-300">
                        + Ajouter un Talent
                    </a>
                @endcan
            </div>

            @if(session('success'))
                <div class="mb-12 p-6 bg-green-50 text-green-800 font-outfit text-sm uppercase tracking-widest border-l-4 border-green-500">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-16">
                @forelse($competences as $competence)
                    <div class="group relative">
                        <div class="aspect-[4/5] overflow-hidden rounded-[40px] transition-all duration-700 bg-gray-100 mb-6 isolate border border-charcoal/5" style="border-radius: 40px;">
                            @if($competence->image)
                                <img src="{{ asset('storage/' . $competence->image) }}" alt="{{ $competence->libelle }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000 rounded-[40px]" style="border-radius: 40px;">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gray-200">
                                    <span class="font-playfair text-6xl text-gray-300 italic">{{ substr($competence->libelle, 0, 1) }}</span>
                                </div>
                            @endif
                            
                            <a href="{{ route('competences.afficher', $competence) }}" class="absolute inset-0 z-10"></a>
                        </div>
                        
                        <div class="flex justify-between items-end mb-4">
                            <h3 class="font-playfair text-2xl text-charcoal">
                                <a href="{{ route('competences.afficher', $competence) }}">{{ $competence->libelle }}</a>
                            </h3>
                            @if($competence->niveau)
                                <span class="font-outfit text-[10px] uppercase tracking-widest text-gray-400 border border-gray-200 px-3 py-1 rounded-full">
                                    {{ $competence->niveau }}
                                </span>
                            @endif
                        </div>
                        
                        <p class="font-outfit text-sm text-gray-500 leading-relaxed mb-6 line-clamp-2">
                            {{ $competence->description ?: 'L\'excellence dans chaque détail technique.' }}
                        </p>

                        @can('est-admin')
                            <div class="flex items-center gap-6 pt-4 border-t border-gray-100">
                                <a href="{{ route('competences.modifier', $competence) }}" class="font-outfit text-[10px] font-bold uppercase tracking-[0.2em] text-charcoal hover:text-indigo-600 transition-colors">Modifier</a>
                                <form action="{{ route('competences.supprimer', $competence) }}" method="POST" onsubmit="return confirm('Supprimer ce talent ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-outfit text-[10px] font-bold uppercase tracking-[0.2em] text-rose-600 hover:text-rose-800 transition-colors">Supprimer</button>
                                </form>
                            </div>
                        @endcan
                    </div>
                @empty
                    <div class="col-span-full py-20 border-2 border-dashed border-gray-200 text-center">
                        <p class="font-playfair text-2xl text-gray-300 italic">Le talent est en cours d'acquisition...</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
