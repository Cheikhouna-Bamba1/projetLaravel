<x-app-layout>
    <div class="bg-premium min-h-screen pt-24 pb-12 px-4">
        <div class="max-w-3xl mx-auto">
            <!-- Header simple -->
            <div class="mb-8 ml-2">
                <h2 class="font-playfair text-3xl font-black text-charcoal mb-1">
                    Nouveau Projet
                </h2>
                <p class="text-[10px] font-bold uppercase tracking-widest text-charcoal/40">Ajoutez une réalisation à votre galerie</p>
            </div>

            <!-- Formulaire Standard -->
            <div class="bg-white rounded-3xl shadow-lg border border-charcoal/5 overflow-hidden">
                <div class="p-8">
                    <form method="POST" action="{{ route('projets.enregistrer') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <!-- Libellé -->
                        <div>
                            <x-input-label for="libelle" value="Nom du projet" />
                            <x-text-input id="libelle" class="block mt-2 w-full" type="text" name="libelle" :value="old('libelle')" required autofocus placeholder="Ex: My Web App" />
                            <x-input-error :messages="$errors->get('libelle')" class="mt-2" />
                        </div>

                        <!-- Lien -->
                        <div>
                            <x-input-label for="lien" value="Lien URL (optionnel)" />
                            <x-text-input id="lien" class="block mt-2 w-full" type="url" name="lien" :value="old('lien')" placeholder="https://..." />
                            <x-input-error :messages="$errors->get('lien')" class="mt-2" />
                        </div>

                        <!-- Image -->
                        <div>
                            <x-input-label for="image" value="Image de couverture" />
                            <input id="image" class="block mt-2 w-full text-xs text-charcoal/50 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-charcoal file:text-white hover:file:opacity-80 transition-all cursor-pointer bg-premium/10 rounded-xl p-2" type="file" name="image" accept="image/*" />
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div>
                            <x-input-label for="description" value="Description" />
                            <x-textarea id="description" name="description" class="block mt-2 w-full" placeholder="Détails du projet...">{{ old('description') }}</x-textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-between pt-6 border-t border-charcoal/5">
                            <a href="{{ route('projets.index') }}" class="text-[10px] font-bold uppercase tracking-widest text-charcoal/40 hover:text-charcoal transition-colors">
                                Annuler
                            </a>
                            <x-primary-button>
                                Enregistrer le projet
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
