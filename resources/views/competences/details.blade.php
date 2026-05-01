<x-app-layout>
    <div class="pt-24 pb-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row gap-20 items-center mb-24 pb-16 border-b border-charcoal/5">
                <!-- Visuel de gauche -->
                <div class="md:w-1/3 w-full">
                    <div class="aspect-square bg-premium/10 border border-charcoal/5 p-4 flex items-center justify-center shadow-sm rounded-[40px] overflow-hidden group isolate" style="border-radius: 40px;">
                        @if($competence->image)
                            <img src="{{ asset('storage/' . $competence->image) }}" alt="{{ $competence->libelle }}" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-700 rounded-[40px]" style="border-radius: 40px;">
                        @else
                            <span class="font-playfair text-[10vw] text-charcoal/10 italic select-none">{{ substr($competence->libelle, 0, 1) }}</span>
                        @endif
                    </div>
                </div>

                <!-- Titre & Niveau -->
                <div class="md:w-2/3">
                    <p class="font-outfit text-xs uppercase tracking-[0.5em] text-gray-400 mb-6 italic">Spécialisation</p>
                    <h1 class="font-playfair text-5xl md:text-7xl text-charcoal mb-8">{{ $competence->libelle }}</h1>
                    @if($competence->niveau)
                        <div class="inline-block border border-charcoal/20 px-6 py-2 rounded-full">
                            <span class="font-outfit text-xs uppercase tracking-widest text-charcoal font-bold">{{ $competence->niveau }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Contenu -->
            <div class="max-w-3xl">
                <p class="font-outfit text-xs uppercase tracking-[0.3em] text-gray-400 mb-8">Détails Techniques</p>
                <div class="font-outfit text-xl text-gray-500 leading-relaxed mb-16">
                    {!! nl2br(e($competence->description ?: 'Cette compétence représente l\'un de nos piliers techniques, cultivé avec rigueur et passion pour l\'excellence numérique.')) !!}
                </div>

                <div class="flex items-center gap-8 pt-12 border-t border-gray-100">
                    <a href="{{ route('competences.index') }}" class="font-outfit text-[10px] font-bold uppercase tracking-[0.3em] text-charcoal border-b border-charcoal pb-1 transition-all hover:tracking-[0.5em]">
                        RETOUR À LA LISTE
                    </a>

                    @can('est-admin')
                        <div class="flex items-center gap-6 ml-auto">
                            <a href="{{ route('competences.modifier', $competence) }}" class="font-outfit text-[10px] font-bold uppercase text-amber-600">Editer</a>
                            <form action="{{ route('competences.supprimer', $competence) }}" method="POST" onsubmit="return confirm('Retirer ce talent ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-outfit text-[10px] font-bold uppercase text-rose-600">Supprimer</button>
                            </form>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
